<?php 
$page_title = 'Blotter Cases';
$page_subtitle = 'Track and manage resident disputes and incident reports';
require '../../config/database.php';
include '../../includes/navigation.php'; 
?>

<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h5 class="fw-bold text-dark mb-0">Blotter Records</h5>
        <a href="add_case.php" class="btn btn-custom btn-primary-custom btn-sm">
            <i class="fas fa-plus me-2"></i>File New Case
        </a>
    </div>

    <!-- DESKTOP TABLE (hidden on mobile) -->
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle mb-0 table-custom">
            <thead class="table-light">
                <tr>
                    <th>Case ID</th>
                    <th>Complainant</th>
                    <th>Respondent</th>
                    <th>Incident Type</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM blotter_cases ORDER BY incident_date DESC");
                $cases = $stmt->fetchAll();
                foreach($cases as $row):
                    $status_class = $row['status'] == 'Resolved' ? 'status-resolved' :
                        ($row['status'] == 'Closed' ? 'status-pending' :
                        ($row['status'] == 'Investigating' ? 'status-pending' : 'status-active'));
                ?>
                <tr>
                    <td class="fw-bold text-dark">#<?= $row['case_id'] ?></td>
                    <td><?= htmlspecialchars($row['complainant']) ?></td>
                    <td><?= htmlspecialchars($row['respondent']) ?></td>
                    <td><?= htmlspecialchars($row['incident_type']) ?></td>
                    <td><?= date('M j, Y', strtotime($row['incident_date'])) ?></td>
                    <td><span class="status-badge <?= $status_class ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                    <td>
                        <a href="view_case.php?id=<?= $row['case_id'] ?>" class="btn btn-sm btn-custom btn-secondary-custom me-1">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="edit_case.php?id=<?= $row['case_id'] ?>" class="btn btn-sm btn-custom btn-primary-custom">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- MOBILE CARD LIST (visible only on mobile) -->
    <div class="d-block d-md-none">
        <?php if (empty($cases)): ?>
            <p class="text-center text-secondary py-4">No blotter cases found.</p>
        <?php endif; ?>
        <?php foreach($cases as $row):
            $status_class = $row['status'] == 'Resolved' ? 'status-resolved' :
                ($row['status'] == 'Closed' ? 'status-pending' :
                ($row['status'] == 'Investigating' ? 'status-pending' : 'status-active'));
            
            $type_icon = match(strtolower($row['incident_type'] ?? '')) {
                'theft' => 'fa-user-ninja',
                'assault', 'physical' => 'fa-hand-fist',
                'noise', 'disturbance' => 'fa-volume-high',
                'property', 'damage' => 'fa-house-crack',
                default => 'fa-gavel'
            };
        ?>
        <div class="resident-mobile-card">
            <!-- Top row: type icon + name + status -->
            <div class="d-flex align-items-start justify-content-between mb-2">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 42px; height: 42px; background: var(--primary-gradient); border-radius: 12px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <i class="fas <?= $type_icon ?> text-white" style="font-size: 1rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark" style="font-size:0.95rem;"><?= htmlspecialchars($row['incident_type']) ?></div>
                        <div class="text-secondary" style="font-size:0.78rem;"><i class="fas fa-id-badge me-1 opacity-50"></i>Case #<?= $row['case_id'] ?></div>
                    </div>
                </div>
                <span class="status-badge <?= $status_class ?>" style="font-size:0.72rem; flex-shrink:0;"><?= htmlspecialchars($row['status']) ?></span>
            </div>

            <!-- Details -->
            <div class="text-secondary mb-3" style="font-size:0.83rem; line-height:1.8; padding-left: 2px;">
                <div><i class="fas fa-user me-2 opacity-50"></i><strong>Complainant:</strong> <?= htmlspecialchars($row['complainant']) ?></div>
                <div><i class="fas fa-user-slash me-2 opacity-50"></i><strong>Respondent:</strong> <?= htmlspecialchars($row['respondent']) ?></div>
                <div><i class="fas fa-calendar me-2 opacity-50"></i><?= date('F j, Y', strtotime($row['incident_date'])) ?></div>
            </div>

            <!-- Action buttons -->
            <div class="d-flex gap-2">
                <a href="view_case.php?id=<?= $row['case_id'] ?>" class="btn btn-sm btn-secondary-custom flex-grow-1">
                    <i class="fas fa-eye me-1"></i>View
                </a>
                <a href="edit_case.php?id=<?= $row['case_id'] ?>" class="btn btn-sm btn-primary-custom flex-grow-1">
                    <i class="fas fa-edit me-1"></i>Edit
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../../includes/footer_navigation.php'; ?>
