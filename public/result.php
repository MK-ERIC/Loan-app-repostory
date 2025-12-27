<?php
header("Content-Type: application/json");
require_once "db_connection.php"; // Make sure this path is correct

// Validate required POST fields
$required = ["full_name","annual_income","debt_to_income_ratio","credit_score","loan_amount","interest_rate","gender","marital_status","education_level","employment_status","loan_purpose","grade_subgrade"];
foreach($required as $field){
    if(!isset($_POST[$field])){
        echo json_encode(["error"=>"Missing field: $field"]);
        exit;
    }
}

// Prepare data for Flask API
$data = [
    "full_name" => $_POST["full_name"],
    "annual_income" => $_POST["annual_income"],
    "debt_to_income_ratio" => $_POST["debt_to_income_ratio"],
    "credit_score" => $_POST["credit_score"],
    "loan_amount" => $_POST["loan_amount"],
    "interest_rate" => $_POST["interest_rate"],
    "gender" => $_POST["gender"],
    "marital_status" => $_POST["marital_status"],
    "education_level" => $_POST["education_level"],
    "employment_status" => $_POST["employment_status"],
    "loan_purpose" => $_POST["loan_purpose"],
    "grade_subgrade" => $_POST["grade_subgrade"]
];

// Call Flask ML API
$ch = curl_init("http://127.0.0.1:5000/predict");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
$response = curl_exec($ch);
if($response === false){
    echo json_encode(["error"=>"cURL Error: ".curl_error($ch)]);
    exit;
}
curl_close($ch);

$result = json_decode($response,true);
if(!$result || isset($result["error"])){
    echo json_encode(["error"=>$result["error"] ?? "Invalid response from ML API"]);
    exit;
}

// Store prediction in DB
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
        ":prediction"=>$result["prediction"],
        ":approval"=>$result["approval_probability"],
        ":rejection"=>$result["rejection_probability"]
    ]);
}catch(PDOException $e){
    echo json_encode(["error"=>"Database insert failed: ".$e->getMessage()]);
    exit;
}

// Return response
echo json_encode([
    "full_name"=>$data["full_name"],
    "loan_amount"=>$data["loan_amount"],
    "annual_income"=>$data["annual_income"],
    "credit_score"=>$data["credit_score"],
    "prediction"=>$result["prediction"],
    "confidence"=>$result["approval_probability"]*100
]);
?>
