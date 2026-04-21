<?php
session_start();
require '../../../config/database.php';

// Security: Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Access denied");
}

// Get document ID from URL
$request_id = $_GET['request_id'] ?? null;

if (!$request_id) {
    die("Document ID required");
}

// Get document info from database
$stmt = $pdo->prepare("
    SELECT dr.*, r.first_name, r.last_name 
    FROM document_requests dr 
    LEFT JOIN residents r ON dr.resident_id = r.resident_id 
    WHERE dr.request_id = ? AND dr.document_file IS NOT NULL
");
$stmt->execute([$request_id]);
$document = $stmt->fetch();

if (!$document) {
    die("Document not found");
}

// File path
$file_path = '../../../' . $document['document_file'];

if (!file_exists($file_path)) {
    die("File not found");
}

// Get file info
$file_name = 'Barangay_Clearance_' . $document['first_name'] . '_' . $document['last_name'] . '_' . $request_id . '.pdf';
$file_size = filesize($file_path);
$file_type = mime_content_type($file_path);

// Set headers for download
header('Content-Type: ' . $file_type);
header('Content-Disposition: attachment; filename="' . $file_name . '"');
header('Content-Length: ' . $file_size);
header('Cache-Control: private, no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Output file
readfile($file_path);

// Log download
$log_stmt = $pdo->prepare("INSERT INTO document_downloads (request_id, user_id, download_date) VALUES (?, ?, NOW())");
$log_stmt->execute([$request_id, $_SESSION['user_id']]);
?>
