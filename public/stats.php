<?php
require_once "db_connection.php";

// Fetch stats
$totalPredictions = $pdo->query("SELECT COUNT(*) FROM predictions")->fetchColumn();
$totalApproved = $pdo->query("SELECT COUNT(*) FROM predictions WHERE prediction='APPROVED'")->fetchColumn();
$approvalRate = $totalPredictions > 0 ? round(($totalApproved / $totalPredictions) * 100, 2) : 0;
$totalRejected = $totalPredictions - $totalApproved;
$rejectionRate = $totalPredictions > 0 ? round(($totalRejected / $totalPredictions) * 100, 2) : 0;

echo json_encode([
    "totalPredictions" => number_format($totalPredictions),
    "approvalRate" => $approvalRate,
    "rejectionRate" => $rejectionRate
]);
?>
