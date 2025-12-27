<?php
header("Content-Type: application/json");
require_once "db_connection.php";

if(!isset($_FILES["csv_file"])){
    echo json_encode(["error"=>"No CSV file uploaded"]);
    exit;
}

$file = $_FILES["csv_file"]["tmp_name"];
if(($handle=fopen($file,"r"))===false){
    echo json_encode(["error"=>"Unable to read CSV file"]);
    exit;
}

$headers = fgetcsv($handle);
$required = ["full_name","annual_income","debt_to_income_ratio","credit_score","loan_amount","interest_rate","gender","marital_status","education_level","employment_status","loan_purpose","grade_subgrade"];

// Validate headers
foreach($required as $col){
    if(!in_array($col,$headers)){
        echo json_encode(["error"=>"Missing column: $col"]);
        exit;
    }
}

$results=[];
while(($row=fgetcsv($handle))!==false){
    $data = array_combine($headers,$row);

    // Call Flask API
    $ch = curl_init("http://127.0.0.1:5000/predict");
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    curl_setopt($ch,CURLOPT_POST,true);
    curl_setopt($ch,CURLOPT_HTTPHEADER,["Content-Type: application/json"]);
    curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($data));
    $response = curl_exec($ch);
    curl_close($ch);

    if(!$response) continue;
    $res = json_decode($response,true);
    if(!$res || isset($res["error"])) continue;

    // Insert into DB
    try{
        $stmt = $pdo->prepare("INSERT INTO predictions 
            (full_name, annual_income, debt_to_income_ratio, credit_score, loan_amount, interest_rate, gender, marital_status, education_level, employment_status, loan_purpose, grade_subgrade, prediction, approval_probability, rejection_probability, created_at)
            VALUES (:full_name, :annual_income, :dti, :credit_score, :loan_amount, :interest_rate, :gender, :marital_status, :education_level, :employment_status, :loan_purpose, :grade_subgrade, :prediction, :approval, :rejection, NOW())");

        $stmt->execute([
            ":full_name"=>$data["full_name"],
            ":annual_income"=>$data["annual_income"],
            ":dti"=>$data["debt_to_income_ratio"],
            ":credit_score"=>$data["credit_score"],
            ":loan_amount"=>$data["loan_amount"],
            ":interest_rate"=>$data["interest_rate"],
            ":gender"=>$data["gender"],
            ":marital_status"=>$data["marital_status"],
            ":education_level"=>$data["education_level"],
            ":employment_status"=>$data["employment_status"],
            ":loan_purpose"=>$data["loan_purpose"],
            ":grade_subgrade"=>$data["grade_subgrade"],
            ":prediction"=>$res["prediction"],
            ":approval"=>$res["approval_probability"],
            ":rejection"=>$res["rejection_probability"]
        ]);
    }catch(PDOException $e){
        continue; // Skip failed insert
    }

    $results[]=[
        "full_name"=>$data["full_name"],
        "loan_amount"=>$data["loan_amount"],
        "annual_income"=>$data["annual_income"],
        "credit_score"=>$data["credit_score"],
        "Prediction"=>$res["prediction"],
        "Confidence"=>round($res["approval_probability"]*100,2),
        "Rejection"=>round($res["rejection_probability"]*100,2)
    ];
}

fclose($handle);
echo json_encode(["data"=>$results]);
?>
