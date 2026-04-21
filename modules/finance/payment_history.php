<?php 
require '../../config/database.php';
include '../../includes/header.php'; 
include '../../includes/sidebar.php'; 
?>

<h2>Payment History</h2>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Receipt #</th><th>Resident</th><th>Payment Type</th><th>Amount</th><th>Date</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stmt = $pdo->query("
            SELECT t.*, r.receipt_number, r.first_name, r.last_name 
            FROM transactions t 
            LEFT JOIN receipts rec ON t.transaction_id = rec.transaction_id
            LEFT JOIN residents r ON t.resident_id = r.resident_id 
            ORDER BY t.payment_date DESC
        ");
        while($row = $stmt->fetch()):
        ?>
        <tr>
            <td><?= $row['receipt_number'] ?: 'N/A' ?></td>
            <td><?= $row['resident_id'] ? htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) : 'Walk-in' ?></td>
            <td><?= htmlspecialchars($row['payment_type']) ?></td>
            <td>₱<?= number_format($row['amount'], 2) ?></td>
            <td><?= date('M j, Y g:i A', strtotime($row['payment_date'])) ?></td>
            <td>
                <a href="receipt.php?id=<?= $row['transaction_id'] ?>" class="btn btn-sm btn-info">View Receipt</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../../includes/footer.php'; ?>
