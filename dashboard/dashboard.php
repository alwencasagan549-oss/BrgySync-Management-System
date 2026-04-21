<?php
require '../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login/login.php');
    exit;
}

$position = $_SESSION['position'] ?? '';
$username = $_SESSION['username'] ?? '';
?>

<?php
$page_title = 'Administrative Dashboard';
$page_subtitle = 'Overview of Barangay operations and requests';
include '../includes/navigation.php';
?>


            <!-- Stats Overview -->
            <div class="row g-4 mb-5 mt-2">
                <div class="col-6 col-md-3">
                    <div class="glass-card stat-card p-3 p-md-4 text-center">
                        <div class="icon-box bg-primary-subtle text-primary mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1 h4">
                            <?php
                            $stmt = $pdo->query("SELECT COUNT(*) FROM residents");
                            echo number_format($stmt->fetchColumn());
                            ?>
                        </h3>
                        <p class="text-secondary smaller-text mb-0">Total Residents</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="glass-card stat-card p-3 p-md-4 text-center">
                        <div class="icon-box bg-warning-subtle text-warning mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1 h4">
                            <?php
                            $stmt = $pdo->query("SELECT COUNT(*) FROM document_requests WHERE status='Pending'");
                            echo number_format($stmt->fetchColumn());
                            ?>
                        </h3>
                        <p class="text-secondary smaller-text mb-0">Pending Requests</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="glass-card stat-card p-3 p-md-4 text-center">
                        <div class="icon-box bg-success-subtle text-success mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            <i class="fa-solid fa-file-circle-check"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1 h4">
                            <?php
                            $stmt = $pdo->query("SELECT COUNT(*) FROM document_requests WHERE status='Completed'");
                            echo number_format($stmt->fetchColumn());
                            ?>
                        </h3>
                        <p class="text-secondary smaller-text mb-0">Completed Docs</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="glass-card stat-card p-3 p-md-4 text-center">
                        <div class="icon-box bg-danger-subtle text-danger mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            <i class="fa-solid fa-gavel"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1 h4">
                            <?php
                            $stmt = $pdo->query("SELECT COUNT(*) FROM blotter_cases WHERE status IN ('Open','Investigating')");
                            echo number_format($stmt->fetchColumn());
                            ?>
                        </h3>
                        <p class="text-secondary smaller-text mb-0">Active Cases</p>
                    </div>
                </div>
            </div>

            <div class="row g-5">
                <!-- Recent Activity -->
                <div class="col-lg-8">
                    <div class="glass-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold text-dark mb-0">Recent Document Requests</h5>
                            <a href="../modules/admin/document_processing.php" class="btn btn-primary-custom btn-sm rounded-pill px-3">View All</a>
                        </div>
                        
                        <?php
                        $stmt = $pdo->query("
                            SELECT dr.*, CONCAT(r.first_name, ' ', r.last_name) as resident_name 
                            FROM document_requests dr 
                            LEFT JOIN residents r ON dr.resident_id = r.resident_id 
                            ORDER BY dr.request_date DESC LIMIT 5
                        ");
                        $recent_requests = $stmt->fetchAll();
                        ?>

                        <!-- DESKTOP VIEW -->
                        <div class="table-responsive d-none d-md-block">
                            <table class="table table-hover align-middle mb-0 py-2">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 rounded-start">Resident</th>
                                        <th class="border-0">Document</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0 rounded-end">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_requests as $row):
                                        $statusClass = match ($row['status']) {
                                            'Pending' => 'bg-warning-subtle text-warning',
                                            'Completed' => 'bg-success-subtle text-success',
                                            'Rejected' => 'bg-danger-subtle text-danger',
                                            default => 'bg-primary-subtle text-primary'
                                        };
                                        ?>
                                        <tr>
                                            <td class="fw-semibold text-dark">
                                                <?= htmlspecialchars($row['resident_name'] ?? 'Walk-in') ?></td>
                                            <td><?= htmlspecialchars($row['document_type']) ?></td>
                                            <td><span class="badge <?= $statusClass ?> rounded-pill px-3"><?= $row['status'] ?></span></td>
                                            <td class="text-secondary small"><?= date('M d, Y', strtotime($row['request_date'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- MOBILE VIEW -->
                        <div class="d-block d-md-none">
                            <?php foreach ($recent_requests as $row):
                                $statusClass = match ($row['status']) {
                                    'Pending' => 'bg-warning-subtle text-warning',
                                    'Completed' => 'bg-success-subtle text-success',
                                    'Rejected' => 'bg-danger-subtle text-danger',
                                    default => 'bg-primary-subtle text-primary'
                                };
                                ?>
                                <div class="dashboard-mobile-card mb-3 p-3" style="background: rgba(255,255,255,0.5); border-radius: 16px; border: 1px solid rgba(0,0,0,0.05);">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['resident_name'] ?? 'Walk-in') ?></div>
                                        <span class="badge <?= $statusClass ?> rounded-pill" style="font-size: 0.65rem;"><?= $row['status'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-secondary small"><?= htmlspecialchars($row['document_type']) ?></div>
                                        <div class="text-secondary smaller-text"><?= date('M d, Y', strtotime($row['request_date'])) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Recent Updates Timeline -->
                <div class="col-lg-4">
                    <div class="glass-card p-4 h-100">
                        <h5 class="fw-bold text-dark mb-4">System Updates</h5>
                        <div class="timeline position-relative">
                            <?php
                            $stmt = $pdo->query("
                                SELECT dr.document_type, dr.request_date, r.first_name, r.last_name
                                FROM document_requests dr
                                LEFT JOIN residents r ON dr.resident_id = r.resident_id
                                ORDER BY dr.request_date DESC LIMIT 4
                            ");
                            while ($row = $stmt->fetch()):
                                ?>
                                <div class="d-flex gap-3 mb-4">
                                    <div class="flex-shrink-0">
                                        <div class="p-2 bg-primary-subtle text-primary rounded-circle shadow-sm"
                                            style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(102, 126, 234, 0.2);">
                                            <i class="fas fa-file-invoice small"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 border-bottom pb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h6 class="text-dark fw-bold mb-0 small" style="letter-spacing: -0.2px;">Doc Request</h6>
                                            <small class="text-secondary smaller-text opacity-75"><?= date('g:i A', strtotime($row['request_date'])) ?></small>
                                        </div>
                                        <p class="text-secondary mb-0 smaller-text"><?= htmlspecialchars($row['first_name'] ?? 'New') ?> requested <strong><?= htmlspecialchars($row['document_type']) ?></strong></p>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
