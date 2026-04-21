<?php 
$page_title = 'Transactions & Cash Flow';
$page_subtitle = 'Manage BrgySync income and expenses';
require '../../config/database.php';
include '../../includes/navigation.php'; 

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add_income' || $_POST['action'] == 'add_expense') {
        $type = $_POST['action'] == 'add_income' ? 'Income' : 'Expense';
        $amount = $_POST['amount'];
        $payment_type = $_POST['payment_type']; // Category
        $description = $_POST['description'] ?? null;
        $resident_id = !empty($_POST['resident_id']) ? $_POST['resident_id'] : null;

        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO transactions (type, resident_id, payment_type, amount, description) VALUES (?,?,?,?,?)");
        $stmt->execute([$type, $resident_id, $payment_type, $amount, $description]);
        $trans_id = $pdo->lastInsertId();

        // Generate tracking number for both Income and Expenses
        $prefix = $type == 'Income' ? 'R-' : 'V-';
        $receipt_no = $prefix . date('Ymd') . '-' . $trans_id;
        
        $stmt2 = $pdo->prepare("INSERT INTO receipts (transaction_id, receipt_number) VALUES (?,?)");
        $stmt2->execute([$trans_id, $receipt_no]);
        
        $pdo->commit();

        echo "<script>window.location.href='transactions.php?success=1&tid=" . $trans_id . "';</script>";
        exit;
    }
}
?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> Transaction recorded successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php
// Handle Receipt Modal Auto-Trigger
if (isset($_GET['tid'])) {
    $tid = $_GET['tid'];
    $stmt = $pdo->prepare("
        SELECT t.*, rec.receipt_number, res.first_name, res.last_name, res.address
        FROM transactions t
        JOIN receipts rec ON t.transaction_id = rec.transaction_id
        LEFT JOIN residents res ON t.resident_id = res.resident_id
        WHERE t.transaction_id = ?
    ");
    $stmt->execute([$tid]);
    $receipt_data = $stmt->fetch();

    if ($receipt_data):
?>
<!-- Receipt Display Modal -->
<div class="modal fade" id="receiptTriggerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content glass-card border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-3 no-print">
                <span class="fw-bold text-dark">Official Receipt</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <div class="text-center no-print mb-3">
                    <div class="alert alert-info py-2 small">
                        <i class="fa-solid fa-print me-2"></i> <strong>Print</strong> or <strong>screenshot</strong> for your records.
                    </div>
                </div>

                <div class="receipt-paper" id="printableReceipt">
                    <i class="fa-solid fa-building-columns receipt-seal"></i>
                    
                    <div class="receipt-header text-center">
                        <img src="/bs/assets/images/logo.png" alt="Logo" style="width: 80px;" class="mb-3">
                        <h4 class="fw-bold mb-1">REPUBLIKA NG PILIPINAS</h4>
                        <h5 class="mb-1">BARANGAY DIGITAL PORTAL</h5>
                        <p class="text-muted small mb-0">Official Electronic Document</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <h6 class="text-muted small text-uppercase fw-bold">Transaction Type</h6>
                            <p class="fw-bold fs-5"><?= $receipt_data['type'] ?></p>
                        </div>
                        <div class="col-6 text-end">
                            <h6 class="text-muted small text-uppercase fw-bold">Receipt/Voucher No.</h6>
                            <p class="fw-bold fs-5 text-primary"><?= $receipt_data['receipt_number'] ?></p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-muted small text-uppercase fw-bold"><?= $receipt_data['type'] == 'Income' ? 'Payer (Resident)' : 'Payee / Recipient' ?></h6>
                        <p class="fs-5 mb-0">
                            <?php 
                            if ($receipt_data['resident_id']) echo htmlspecialchars($receipt_data['first_name'] . ' ' . $receipt_data['last_name']);
                            else echo htmlspecialchars($receipt_data['description'] ?? 'General / Walk-in');
                            ?>
                        </p>
                        <?php if ($receipt_data['type'] == 'Income' && $receipt_data['resident_id']): ?>
                            <small class="text-muted"><?= htmlspecialchars($receipt_data['address'] ?? '') ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <h6 class="text-muted small text-uppercase fw-bold">Date & Time</h6>
                            <p class="mb-0"><?= date('F d, Y h:i A', strtotime($receipt_data['payment_date'])) ?></p>
                        </div>
                        <div class="col-6 text-end">
                            <h6 class="text-muted small text-uppercase fw-bold">Classification</h6>
                            <p class="mb-0"><?= htmlspecialchars($receipt_data['payment_type']) ?></p>
                        </div>
                    </div>

                    <div class="text-center my-5">
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">Total Amount</h6>
                        <div class="receipt-amount">₱<?= number_format($receipt_data['amount'], 2) ?></div>
                    </div>

                    <div class="receipt-footer">
                        <div class="row">
                            <div class="col-6 text-center">
                                <div style="border-bottom: 1px solid #000; height: 40px; margin-bottom: 5px;"></div>
                                <small>Issued By (Signature)</small>
                            </div>
                            <div class="col-6 text-center">
                                <div style="border-bottom: 1px solid #000; height: 40px; margin-bottom: 5px;"></div>
                                <small>Received By (Signature)</small>
                            </div>
                        </div>
                        <p class="mt-4 text-center small mb-0">This document is electronically generated and serves as official proof of transaction.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4 gap-2 no-print">
                <button type="button" class="btn btn-secondary-custom flex-grow-1" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary-custom flex-grow-1" onclick="window.print()">
                    <i class="fa-solid fa-print me-2"></i>Print Receipt
                </button>
            </div>
        </div>
    </div>
</div>

<script>
window.addEventListener('load', function() {
    var myModal = new bootstrap.Modal(document.getElementById('receiptTriggerModal'));
    myModal.show();
});
</script>
<?php endif; } ?>

<div class="glass-card p-4">
    <!-- Header with action buttons -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h5 class="fw-bold text-dark mb-0">Financial Ledger</h5>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-primary-custom" data-bs-toggle="modal" data-bs-target="#incomeModal">
                <i class="fas fa-plus me-1"></i>Income
            </button>
            <button type="button" class="btn btn-sm btn-danger-custom" data-bs-toggle="modal" data-bs-target="#expenseModal">
                <i class="fas fa-minus me-1"></i>Expense
            </button>
        </div>
    </div>

    <?php
    $stmt = $pdo->query("
        SELECT t.*, rec.receipt_number, res.first_name, res.last_name 
        FROM transactions t 
        LEFT JOIN receipts rec ON t.transaction_id = rec.transaction_id
        LEFT JOIN residents res ON t.resident_id = res.resident_id 
        ORDER BY t.payment_date DESC
    ");
    $ledger = $stmt->fetchAll();
    ?>

    <!-- DESKTOP TABLE -->
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle mb-0 table-custom">
            <thead class="table-light">
                <tr>
                    <th>Date</th><th>Type</th><th>Category</th>
                    <th>Source / Payee</th><th>Amount</th><th>Receipt #</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($ledger as $row):
                $is_income = $row['type'] == 'Income';
                $source = $row['resident_id']
                    ? htmlspecialchars($row['first_name'] . ' ' . $row['last_name'])
                    : htmlspecialchars($row['description'] ?? 'Walk-in / General');
            ?>
                <tr>
                    <td><?= date('M d, Y h:i A', strtotime($row['payment_date'])) ?></td>
                    <td>
                        <span class="status-badge <?= $is_income ? 'status-active' : 'status-pending' ?>" style="<?= !$is_income ? 'background:#fed7d7;color:#9b2c2c;' : '' ?>">
                            <?= $is_income ? '<i class="fas fa-arrow-down me-1"></i>Income' : '<i class="fas fa-arrow-up me-1"></i>Expense' ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($row['payment_type']) ?></td>
                    <td><?= $source ?></td>
                    <td class="fw-bold <?= $is_income ? 'text-success' : 'text-danger' ?>">
                        <?= $is_income ? '+' : '-' ?>₱<?= number_format($row['amount'], 2) ?>
                    </td>
                    <td><?= $row['receipt_number'] ?: '<span class="text-muted small">N/A</span>' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- MOBILE CARD LIST -->
    <div class="d-block d-md-none">
        <?php if (empty($ledger)): ?>
            <p class="text-center text-secondary py-4">No transactions recorded yet.</p>
        <?php endif; ?>
        <?php foreach($ledger as $row):
            $is_income = $row['type'] == 'Income';
            $source = $row['resident_id']
                ? htmlspecialchars($row['first_name'] . ' ' . $row['last_name'])
                : htmlspecialchars($row['description'] ?? 'Walk-in / General');
        ?>
        <div class="transaction-mobile-card">
            <div class="transaction-mobile-header">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;background:<?= $is_income ? 'linear-gradient(135deg,#28a745,#20c997)' : 'linear-gradient(135deg,#ef4444,#f97316)' ?>;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas <?= $is_income ? 'fa-arrow-down' : 'fa-arrow-up' ?> text-white" style="font-size:0.9rem;"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-dark" style="font-size:0.9rem;"><?= $source ?></div>
                        <div class="text-secondary" style="font-size:0.75rem;"><?= htmlspecialchars($row['payment_type']) ?> · <?= date('M d, Y', strtotime($row['payment_date'])) ?></div>
                    </div>
                </div>
                <div class="transaction-mobile-amount <?= $is_income ? 'text-success' : 'text-danger' ?>">
                    <?= $is_income ? '+' : '-' ?>₱<?= number_format($row['amount'], 2) ?>
                </div>
            </div>
            <?php if ($row['receipt_number']): ?>
            <div class="d-flex align-items-center gap-2 mt-1">
                <i class="fas fa-receipt opacity-40" style="font-size:0.75rem;"></i>
                <span class="text-secondary" style="font-size:0.78rem;">Receipt #<?= $row['receipt_number'] ?></span>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Add Income Modal -->
<div class="modal fade" id="incomeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content glass-card border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;background:linear-gradient(135deg,#28a745,#20c997);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-arrow-down text-white"></i>
                    </div>
                    <h5 class="modal-title fw-bold text-dark mb-0">Record Income</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add_income">
                <div class="modal-body px-4 pt-3 pb-2">
                    <div class="mb-3">
                        <label class="form-label-custom">Source (Resident) — Optional</label>
                        <select name="resident_id" class="form-control-custom" style="font-size:16px;">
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
                        <label class="form-label-custom">Income Category <span class="text-danger">*</span></label>
                        <select name="payment_type" class="form-control-custom" required style="font-size:16px;">
                            <option value="">Select Category</option>
                            <option value="Garbage fee">Garbage fee</option>
                            <option value="Permit fee">Permit fee</option>
                            <option value="Document fee">Document fee</option>
                            <option value="Subsidy/Grant">Subsidy/Grant</option>
                            <option value="Other Income">Other Income</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Amount (₱) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" class="form-control-custom" required style="font-size:16px;" placeholder="0.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Description / Notes</label>
                        <textarea name="description" class="form-control-custom" rows="2" placeholder="e.g., specific permit details" style="font-size:16px; resize:none;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 gap-2">
                    <button type="button" class="btn btn-secondary-custom flex-grow-1" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success flex-grow-1" style="border-radius:12px;padding:12px;">
                        <i class="fas fa-save me-2"></i>Save Income
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Add Expense Modal -->
<div class="modal fade" id="expenseModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content glass-card border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;background:linear-gradient(135deg,#ef4444,#f97316);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-arrow-up text-white"></i>
                    </div>
                    <h5 class="modal-title fw-bold text-dark mb-0">Record Expense</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add_expense">
                <div class="modal-body px-4 pt-3 pb-2">
                    <div class="mb-3">
                        <label class="form-label-custom">Expense Category <span class="text-danger">*</span></label>
                        <select name="payment_type" class="form-control-custom" required style="font-size:16px;">
                            <option value="">Select Category</option>
                            <option value="Utility Bills">Utility Bills</option>
                            <option value="Office Supplies">Office Supplies</option>
                            <option value="Maintenance/Repairs">Maintenance/Repairs</option>
                            <option value="Event/Program Fund">Event/Program Fund</option>
                            <option value="Payroll/Allowance">Payroll/Allowance</option>
                            <option value="Other Expense">Other Expense</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Payee / Recipient <span class="text-danger">*</span></label>
                        <input type="text" name="description" class="form-control-custom" placeholder="e.g., Meralco, Local Supplier" required style="font-size:16px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Amount (₱) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" class="form-control-custom" required style="font-size:16px;" placeholder="0.00">
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 gap-2">
                    <button type="button" class="btn btn-secondary-custom flex-grow-1" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger-custom flex-grow-1" style="border-radius:12px;padding:12px;">
                        <i class="fas fa-save me-2"></i>Save Expense
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer_navigation.php'; ?>

