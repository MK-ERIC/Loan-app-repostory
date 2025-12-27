<?php
require_once "db_connection.php";

$stmt = $pdo->query("SELECT full_name, loan_amount, annual_income, credit_score, prediction, approval_probability, rejection_probability, created_at FROM predictions ORDER BY created_at DESC LIMIT 10");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(!$rows){
    echo "<p>No recent predictions found.</p>";
    exit;
}

echo '<table><tr>
<th>Full Name</th><th>Loan Amount</th><th>Annual Income</th><th>Credit Score</th>
<th>Prediction</th><th>Approval %</th><th>Rejection %</th><th>Created At</th>
</tr>';

foreach($rows as $row){
    echo "<tr>
    <td>".htmlspecialchars($row['full_name'])."</td>
    <td>".number_format($row['loan_amount'])." RWF</td>
    <td>".number_format($row['annual_income'])." RWF</td>
    <td>".$row['credit_score']."</td>
    <td>".$row['prediction']."</td>
    <td>".round($row['approval_probability']*100,2)."%</td>
    <td>".round($row['rejection_probability']*100,2)."%</td>
    <td>".$row['created_at']."</td>
    </tr>";
}
echo "</table>";
?>
