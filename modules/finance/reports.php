<?php 
$page_title = 'Financial Reports';
$page_subtitle = 'Analyze barangay revenue, expenses, and document processing fees';
require '../../config/database.php';
include '../../includes/navigation.php'; 

// --- Dynamic Chart Data Prep ---
$chartLabels = [];
$incomeData = [];
$expenseData = [];

// Get last 6 months
for($i = 5; $i >= 0; $i--) {
    $chartLabels[] = date('M Y', strtotime("-$i months"));
    
    $monthClean = date('m', strtotime("-$i months"));
    $yearClean = date('Y', strtotime("-$i months"));
    
    $stmt = $pdo->prepare("SELECT SUM(amount) FROM transactions WHERE type='Income' AND MONTH(payment_date) = ? AND YEAR(payment_date) = ?");
    $stmt->execute([$monthClean, $yearClean]);
    $incomeData[] = $stmt->fetchColumn() ?: 0;
    
    $stmt2 = $pdo->prepare("SELECT SUM(amount) FROM transactions WHERE type='Expense' AND MONTH(payment_date) = ? AND YEAR(payment_date) = ?");
    $stmt2->execute([$monthClean, $yearClean]);
    $expenseData[] = $stmt2->fetchColumn() ?: 0;
}

// Category Distribution (Income)
$catLabels = [];
$catData = [];
$stmt = $pdo->query("SELECT payment_type, SUM(amount) as total FROM transactions WHERE type='Income' GROUP BY payment_type");
while($row = $stmt->fetch()) {
    $catLabels[] = $row['payment_type'];
    $catData[] = $row['total'];
}
if (empty($catLabels)) {
    $catLabels = ['No Data'];
    $catData = [1];
}
?>

<!-- Summary Stat Cards -->
<?php
$stmt_income = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='Income' AND DATE(payment_date) = CURDATE()");
$today_income = $stmt_income->fetchColumn() ?: 0;
$stmt_expense = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='Expense' AND DATE(payment_date) = CURDATE()");
$today_expense = $stmt_expense->fetchColumn() ?: 0;
$net = $today_income - $today_expense;
?>
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="glass-card stat-card text-center">
            <div class="icon-box bg-success-subtle text-success mx-auto mb-2"><i class="fas fa-arrow-up"></i></div>
            <div class="fw-bold text-success" style="font-size:1rem;">₱<?= number_format($today_income, 2) ?></div>
            <div class="text-secondary" style="font-size:0.7rem;">Today's Income</div>
        </div>
    </div>
    <div class="col-4">
        <div class="glass-card stat-card text-center">
            <div class="icon-box bg-danger-subtle text-danger mx-auto mb-2"><i class="fas fa-arrow-down"></i></div>
            <div class="fw-bold text-danger" style="font-size:1rem;">₱<?= number_format($today_expense, 2) ?></div>
            <div class="text-secondary" style="font-size:0.7rem;">Today's Expense</div>
        </div>
    </div>
    <div class="col-4">
        <div class="glass-card stat-card text-center">
            <div class="icon-box <?= $net >= 0 ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning' ?> mx-auto mb-2"><i class="fas fa-scale-balanced"></i></div>
            <div class="fw-bold <?= $net >= 0 ? 'text-primary' : 'text-warning' ?>" style="font-size:1rem;">₱<?= number_format(abs($net), 2) ?></div>
            <div class="text-secondary" style="font-size:0.7rem;">Net <?= $net >= 0 ? 'Profit' : 'Loss' ?></div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="glass-card p-4 h-100">
            <h5 class="fw-bold text-dark mb-3" style="font-size:1rem;">Monthly Revenue Summary</h5>
            <div class="card-body p-0">
                <canvas id="monthlyRevenueChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="glass-card p-4 h-100">
            <h5 class="fw-bold text-dark mb-3" style="font-size:1rem;">Payment Type Distribution</h5>
            <div class="card-body p-0">
                <canvas id="paymentTypeChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Transactions -->
<div class="row g-4">
    <div class="col-12">
        <div class="glass-card p-4">
            <h5 class="fw-bold text-dark mb-4">Today's Transactions</h5>
            <?php
            $stmt = $pdo->query("
                SELECT t.*, rec.receipt_number, res.first_name, res.last_name 
                FROM transactions t 
                LEFT JOIN receipts rec ON t.transaction_id = rec.transaction_id
                LEFT JOIN residents res ON t.resident_id = res.resident_id 
                WHERE DATE(t.payment_date) = CURDATE()
                ORDER BY t.payment_date DESC
            ");
            $transactions = $stmt->fetchAll();
            $total_income_today = 0;
            $total_expense_today = 0;
            foreach($transactions as $tx) {
                if ($tx['type'] == 'Income') $total_income_today += $tx['amount'];
                else $total_expense_today += $tx['amount'];
            }
            ?>
            <?php if (empty($transactions)): ?>
                <div class="text-center py-5 text-secondary">
                    <i class="fas fa-receipt fa-2x mb-3 opacity-30"></i>
                    <p class="mb-0">No transactions recorded today.</p>
                </div>
            <?php else: ?>

            <!-- DESKTOP TABLE -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0 table-custom">
                    <thead class="table-light">
                        <tr>
                            <th>Receipt #</th><th>Resident / Description</th>
                            <th>Type</th><th>Amount</th><th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($transactions as $row):
                        $is_income = $row['type'] == 'Income';
                        $name = $row['resident_id']
                            ? htmlspecialchars($row['first_name'] . ' ' . $row['last_name'])
                            : htmlspecialchars($row['description'] ?? 'Walk-in / General');
                    ?>
                        <tr>
                            <td><?= $row['receipt_number'] ?: '<span class="text-muted small">N/A</span>' ?></td>
                            <td><?= $name ?></td>
                            <td><?= htmlspecialchars($row['payment_type']) ?> <span class="badge <?= $is_income ? 'bg-success' : 'bg-danger' ?> ms-2"><?= $row['type'] ?></span></td>
                            <td class="fw-bold <?= $is_income ? 'text-success' : 'text-danger' ?>"><?= $is_income ? '+' : '-' ?>₱<?= number_format($row['amount'], 2) ?></td>
                            <td><?= date('h:i A', strtotime($row['payment_date'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <th colspan="3" class="text-end">Today's Income:</th>
                            <th class="text-success">₱<?= number_format($total_income_today, 2) ?></th>
                            <th></th>
                        </tr>
                        <tr class="table-light">
                            <th colspan="3" class="text-end">Today's Expenses:</th>
                            <th class="text-danger">₱<?= number_format($total_expense_today, 2) ?></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- MOBILE CARD LIST -->
            <div class="d-block d-md-none">
                <?php foreach($transactions as $row):
                    $is_income = $row['type'] == 'Income';
                    $name = $row['resident_id']
                        ? htmlspecialchars($row['first_name'] . ' ' . $row['last_name'])
                        : htmlspecialchars($row['description'] ?? 'Walk-in / General');
                ?>
                <div class="transaction-mobile-card">
                    <div class="transaction-mobile-header">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:<?= $is_income ? 'linear-gradient(135deg,#28a745,#20c997)' : 'linear-gradient(135deg,#ef4444,#f97316)' ?>;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas <?= $is_income ? 'fa-arrow-up' : 'fa-arrow-down' ?> text-white" style="font-size:0.9rem;"></i>
                            </div>
                            <div>
                                <div class="fw-semibold text-dark" style="font-size:0.9rem;"><?= $name ?></div>
                                <div class="text-secondary" style="font-size:0.75rem;"><?= htmlspecialchars($row['payment_type']) ?> · <?= date('h:i A', strtotime($row['payment_date'])) ?></div>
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
                <!-- Mobile summary bar -->
                <div style="background:rgba(102,126,234,0.06);border-radius:14px;padding:14px 16px;margin-top:8px;border:1px solid rgba(102,126,234,0.1);">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-secondary small fw-semibold">Total Income</span>
                        <span class="fw-bold text-success">₱<?= number_format($total_income_today, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary small fw-semibold">Total Expenses</span>
                        <span class="fw-bold text-danger">₱<?= number_format($total_expense_today, 2) ?></span>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Monthly Revenue vs Expense Chart
const ctx1 = document.getElementById('monthlyRevenueChart').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: <?= json_encode($chartLabels) ?>,
        datasets: [
            {
                label: 'Income (₱)',
                data: <?= json_encode($incomeData) ?>,
                backgroundColor: 'rgba(102, 126, 234, 0.8)',
                borderColor: 'rgba(102, 126, 234, 1)',
                borderWidth: 1,
                borderRadius: 4
            },
            {
                label: 'Expense (₱)',
                data: <?= json_encode($expenseData) ?>,
                backgroundColor: 'rgba(239, 68, 68, 0.8)',
                borderColor: 'rgba(239, 68, 68, 1)',
                borderWidth: 1,
                borderRadius: 4
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: '#2d3748' } }
        },
        scales: {
            y: { beginAtZero: true, ticks: { color: '#2d3748' }, grid: { color: 'rgba(0,0,0,0.05)' } },
            x: { ticks: { color: '#2d3748' }, grid: { display: false } }
        }
    }
});

// Income Type Distribution
const ctx2 = document.getElementById('paymentTypeChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($catLabels) ?>,
        datasets: [{
            data: <?= json_encode($catData) ?>,
            backgroundColor: [
                'rgba(102, 126, 234, 0.8)',
                'rgba(17, 153, 142, 0.8)',
                'rgba(242, 153, 74, 0.8)',
                'rgba(168, 85, 247, 0.8)'
            ],
            borderColor: '#ffffff',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true
    }
});
</script>

<?php include '../../includes/footer_navigation.php'; ?>
