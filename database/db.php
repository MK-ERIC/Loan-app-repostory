<?php
$host = "localhost";
$dbname = "loan_dashboard";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
	// id	full_name	annual_income	debt_to_income_ratio	credit_score	loan_amount	interest_rate	gender	marital_status	education_level	employment_status	loan_purpose	grade_subgrade	prediction	approval_probability	rejection_probability	created_at,my column in table predections


    // working
    // working with db