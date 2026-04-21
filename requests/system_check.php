<?php
require '../config/database.php';

// Check if database connection is working
try {
    $stmt = $pdo->query("SELECT 1");
    echo "<div class='alert alert-success'>Database connection: OK</div>";
} catch(PDOException $e) {
    echo "<div class='alert alert-danger'>Database connection failed: " . $e->getMessage() . "</div>";
}

// Check if tables exist
$tables = ['residents', 'users', 'document_requests', 'blotter_cases', 'transactions', 'receipts'];
foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $count = $stmt->fetchColumn();
        echo "<div class='alert alert-info'>Table '$table': $count records</div>";
    } catch(PDOException $e) {
        echo "<div class='alert alert-warning'>Table '$table' not found or inaccessible</div>";
    }
}

// Check if admin user exists
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    if ($admin) {
        echo "<div class='alert alert-success'>Admin user found</div>";
    } else {
        echo "<div class='alert alert-warning'>Admin user not found</div>";
    }
} catch(PDOException $e) {
    echo "<div class='alert alert-danger'>Error checking admin user: " . $e->getMessage() . "</div>";
}

// Check PHP version
echo "<div class='alert alert-info'>PHP Version: " . PHP_VERSION . "</div>";

// Check required extensions
$required_extensions = ['pdo', 'pdo_mysql', 'curl', 'gd'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<div class='alert alert-success'>Extension '$ext': Loaded</div>";
    } else {
        echo "<div class='alert alert-danger'>Extension '$ext': Not loaded</div>";
    }
}

// Check folder permissions
$folders = ['../assets/qrcodes', '../assets/phpqrcode'];
foreach ($folders as $folder) {
    if (is_dir($folder)) {
        if (is_writable($folder)) {
            echo "<div class='alert alert-success'>Folder '$folder': Writable</div>";
        } else {
            echo "<div class='alert alert-warning'>Folder '$folder': Not writable</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>Folder '$folder': Does not exist</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/x-icon" href="/bs/assets/images/favicon.ico">
    <title>System Check - BrgySync</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>System Health Check</h2>
    <p>This page checks if your system is properly configured.</p>
    
    <div class="mt-4">
        <a href="../login/login.php" class="btn btn-primary">Go to Login</a>
        <a href="../dashboard/dashboard.php" class="btn btn-secondary">Go to Dashboard</a>
    </div>
</div>
</body>
</html>





