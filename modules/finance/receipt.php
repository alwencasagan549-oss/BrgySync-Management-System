<?php 
require '../../config/database.php';
include '../../includes/header.php'; 
include '../../includes/sidebar.php'; 

$transaction_id = $_GET['id'];
$stmt = $pdo->prepare("
    SELECT t.*, r.receipt_number, r.first_name, r.last_name, r.issued_date 
    FROM transactions t 
    LEFT JOIN receipts rec ON t.transaction_id = rec.transaction_id
    LEFT JOIN residents res ON t.resident_id = res.resident_id
    WHERE t.transaction_id = ?
");
$stmt->execute([$transaction_id]);
$transaction = $stmt->fetch();

if (!$transaction) {
    echo "<div class='alert alert-danger'>Transaction not found</div>";
    include '../../includes/footer.php';
    exit;
}
?>

<div class="container" style="max-width: 600px;">
    <div class="card">
        <div class="card-header text-center">
            <h4>OFFICIAL RECEIPT</h4>
            <p class="mb-0">BrgySync</p>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-6">
                    <strong>Receipt No:</strong> <?= $transaction['receipt_number'] ?>
                </div>
                <div class="col-6 text-end">
                    <strong>Date:</strong> <?= date('F j, Y', strtotime($transaction['payment_date'])) ?>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-12">
                    <strong>Received from:</strong><br>
                    <?= $transaction['resident_id'] ? htmlspecialchars($transaction['first_name'] . ' ' . $transaction['last_name']) : 'Walk-in Customer' ?>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-12">
                    <strong>Payment for:</strong> <?= htmlspecialchars($transaction['payment_type']) ?>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-12">
                    <strong>Amount:</strong> ₱<?= number_format($transaction['amount'], 2) ?>
                </div>
            </div>
            
            <hr>
            
            <div class="row">
                <div class="col-6">
                    <p class="mb-0"><strong>Received by:</strong></p>
                    <p><?= htmlspecialchars($_SESSION['username']) ?></p>
                </div>
                <div class="col-6 text-end">
                    <p class="mb-0"><strong>Signature:</strong></p>
                    <p>_________________</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-3 text-center">
        <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
        <a href="payment_history.php" class="btn btn-secondary">Back to History</a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
