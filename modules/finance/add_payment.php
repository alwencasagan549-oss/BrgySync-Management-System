<?php 
require '../../config/database.php';
include '../../includes/header.php'; 
include '../../includes/sidebar.php'; 

$success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resident_id = $_POST['resident_id'] ?: null;
    $payment_type = $_POST['payment_type'];
    $amount = $_POST['amount'];

    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO transactions (resident_id, payment_type, amount) VALUES (?,?,?)");
    $stmt->execute([$resident_id, $payment_type, $amount]);
    $trans_id = $pdo->lastInsertId();

    // Generate receipt number
    $receipt_no = 'R-'.date('Ymd').'-'.$trans_id;
    $stmt2 = $pdo->prepare("INSERT INTO receipts (transaction_id, receipt_number) VALUES (?,?)");
    $stmt2->execute([$trans_id, $receipt_no]);
    if ($pdo->commit()) {
        $success = true;
    }
}
?>

<!-- Success Modal -->
<?php if ($success): ?>
<div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0">
            <div class="modal-body text-center p-5">
                <div class="mb-4">
                    <div style="width: 80px; height: 80px; background: var(--resident-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(78, 205, 196, 0.3);">
                        <i class="fas fa-check text-white fa-2x"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-2">Payment Recorded!</h3>
                <p class="text-secondary mb-4">The payment has been successfully processed and recorded in the system.</p>
                
                <div class="bg-light p-3 rounded-4 mb-4 border border-1 border-secondary border-opacity-25" style="border-style: dashed !important;">
                    <p class="small fw-bold text-dark mb-1 text-uppercase">Official Receipt</p>
                    <h4 class="fw-bold text-primary mb-1"><?= $receipt_no ?></h4>
                    <p class="small text-muted mb-0">Order Amount: ₱<?= number_format($amount, 2) ?></p>
                </div>

                <div class="d-grid gap-2">
                    <a href="transactions.php" class="btn btn-primary-custom py-3">
                        <i class="fas fa-history me-2"></i>View Payment History
                    </a>
                    <button type="button" class="btn btn-outline-secondary py-2" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
    });
</script>
<?php endif; ?>

<h2>Record Payment</h2>
<form method="POST">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label>Resident</label>
                <select name="resident_id" class="form-control">
                    <option value="">Walk-in (non-resident)</option>
                    <?php
                    $res = $pdo->query("SELECT resident_id, first_name, last_name FROM residents ORDER BY last_name, first_name");
                    while($r = $res->fetch()):
                    ?>
                    <option value="<?= $r['resident_id'] ?>"><?= htmlspecialchars($r['first_name'].' '.$r['last_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Payment Type</label>
                <select name="payment_type" class="form-control" required>
                    <option value="">Select Payment Type</option>
                    <option value="Garbage fee">Garbage fee</option>
                    <option value="Permit fee">Permit fee</option>
                    <option value="Document fee">Document fee</option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label>Amount (₱)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Save Payment</button>
    <a href="payment_history.php" class="btn btn-secondary">View History</a>
</form>

<?php include '../../includes/footer.php'; ?>
