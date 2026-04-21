<?php 
require '../../config/database.php';

$case_id = $_POST['case_id'];
$status = $_POST['status'];

$stmt = $pdo->prepare("UPDATE blotter_cases SET status = ? WHERE case_id = ?");
$stmt->execute([$status, $case_id]);

header("Location: view_case.php?id=$case_id");
exit;
?>
