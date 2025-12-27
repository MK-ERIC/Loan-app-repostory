<?php
session_start();
require_once "db_connection.php"; // Make sure this path is correct

// Include PhpSpreadsheet if you want Excel export
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Include FPDF for PDF export
require('fpdf/fpdf.php');

if(!$conn){
    die("Database connection error.");
}

if(isset($_POST['generate'])) {
    $format = $_POST['format'] ?? 'csv';
    $period = $_POST['period'] ?? 'daily';

    // Determine date filter
    if($period === 'daily'){
        $date_condition = "DATE(created_at) = CURDATE()";
    } elseif($period === 'weekly'){
        $date_condition = "YEARWEEK(created_at,1) = YEARWEEK(CURDATE(),1)";
    } elseif($period === 'monthly'){
        $date_condition = "MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
    } else {
        $date_condition = "1"; // no filter
    }

    // Fetch predictions
    $sql = "SELECT full_name, loan_amount, annual_income, credit_score, prediction, confidence, created_at FROM predictions WHERE $date_condition ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if($result->num_rows === 0){
        die("No records found for this period.");
    }

    $data = [];
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }

    // CSV export
    if($format === 'csv'){
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="loan_report.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, array_keys($data[0]));
        foreach($data as $row){
            fputcsv($output, $row);
        }
        fclose($output);
        exit();
    }

    // Excel export
    if($format === 'excel'){
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(array_keys($data[0]), NULL, 'A1');
        $sheet->fromArray($data, NULL, 'A2');

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="loan_report.xlsx"');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    // PDF export
    if($format === 'pdf'){
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial','B',12);

        // Header
        foreach(array_keys($data[0]) as $col){
            $pdf->Cell(30,10,$col,1);
        }
        $pdf->Ln();

        // Rows
        $pdf->SetFont('Arial','',10);
        foreach($data as $row){
            foreach($row as $cell){
                $pdf->Cell(30,10,$cell,1);
            }
            $pdf->Ln();
        }

        $pdf->Output('D','loan_report.pdf');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generate Loan Reports</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;background:#f4f6fb;padding:20px;}
.container{background:#fff;padding:25px;border-radius:12px;max-width:500px;margin:auto;box-shadow:0 5px 15px rgba(0,0,0,.1);}
h2{color:#0277bd;margin-bottom:20px;}
input, select, button{width:100%;padding:12px;margin-bottom:15px;border-radius:8px;border:1px solid #ccc;}
button{background:#0288d1;color:#fff;border:none;cursor:pointer;}
button:hover{background:#01579b;}
</style>
</head>
<body>
<div class="container">
<h2>Generate Loan Reports</h2>
<form method="POST">
    <label>Report Period:</label>
    <select name="period">
        <option value="daily">Daily</option>
        <option value="weekly">Weekly</option>
        <option value="monthly">Monthly</option>
    </select>

    <label>Report Format:</label>
    <select name="format">
        <option value="csv">CSV</option>
        <option value="excel">Excel</option>
        <option value="pdf">PDF</option>
    </select>

    <button type="submit" name="generate">Generate Report</button>
</form>
</div>
</body>
</html>
