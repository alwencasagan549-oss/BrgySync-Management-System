<?php 
require '../../config/database.php';

$request_id = $_POST['request_id'];
$status = $_POST['status'];

$stmt = $pdo->prepare("UPDATE document_requests SET status = ?, release_date = ? WHERE request_id = ?");
$stmt->execute([$status, $status == 'Released' ? date('Y-m-d') : null, $request_id]);

// Get resident info for SMS notification
$resident_stmt = $pdo->prepare("SELECT r.contact_number, dr.document_type FROM document_requests dr JOIN residents r ON dr.resident_id = r.resident_id WHERE dr.request_id = ?");
$resident_stmt->execute([$request_id]);
$resident_info = $resident_stmt->fetch();

// Send SMS notification (if function exists)
if (function_exists('sendSMS') && $resident_info['contact_number']) {
    $message = "Your document request (ID: $request_id) for {$resident_info['document_type']} has been $status.";
    sendSMS($resident_info['contact_number'], $message);
}

header("Location: verify.php?id=$request_id");
exit;
?>
