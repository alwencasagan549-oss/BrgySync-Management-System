<?php 
require '../../config/database.php';

$resident_id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM residents WHERE resident_id = ?");
$stmt->execute([$resident_id]);

header('Location: residents_list.php');
exit;
?>
