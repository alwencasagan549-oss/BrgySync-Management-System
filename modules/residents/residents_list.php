<?php 
$page_title = 'Residents List';
$page_subtitle = 'Manage and view all registered barangay inhabitants';
require '../../config/database.php';
include '../../includes/navigation.php'; 
?>

<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h5 class="fw-bold text-dark mb-0">Resident Records</h5>
        <a href="add_resident.php" class="btn btn-custom btn-primary-custom btn-sm">
            <i class="fas fa-user-plus me-2"></i>Add New Resident
        </a>
    </div>

    <!-- DESKTOP TABLE (hidden on mobile) -->
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle mb-0 table-custom">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Voter</th>
                    <th>4Ps</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM residents ORDER BY last_name, first_name");
                $residents = $stmt->fetchAll();
                foreach($residents as $row):
                ?>
                <tr>
                    <td><?= $row['resident_id'] ?></td>
                    <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                    <td><?= htmlspecialchars($row['contact_number']) ?></td>
                    <td><?= htmlspecialchars($row['address']) ?></td>
                    <td>
                        <span class="status-badge <?= $row['voter_status'] ? 'status-active' : 'status-pending' ?>">
                            <?= $row['voter_status'] ? 'Yes' : 'No' ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-badge <?= $row['four_ps_status'] ? 'status-active' : 'status-pending' ?>">
                            <?= $row['four_ps_status'] ? 'Yes' : 'No' ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit_resident.php?id=<?= $row['resident_id'] ?>" class="btn btn-sm btn-custom btn-primary-custom me-1">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="delete_resident.php?id=<?= $row['resident_id'] ?>" class="btn btn-sm btn-custom btn-danger-custom" onclick="return confirm('Are you sure you want to delete this resident?')">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- MOBILE CARD LIST (visible only on mobile) -->
    <div class="d-block d-md-none">
        <?php if (empty($residents)): ?>
            <p class="text-center text-secondary py-4">No residents found.</p>
        <?php endif; ?>
        <?php foreach($residents as $row): ?>
        <div class="resident-mobile-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="fw-bold text-dark" style="font-size: 1rem;">
                        <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?>
                    </div>
                    <div class="text-secondary" style="font-size: 0.8rem;">
                        <i class="fas fa-id-badge me-1 opacity-50"></i>#<?= $row['resident_id'] ?>
                    </div>
                </div>
                <div class="d-flex gap-1">
                    <?php if($row['voter_status']): ?>
                        <span class="badge bg-success-subtle text-success rounded-pill px-2" style="font-size: 0.7rem;">Voter</span>
                    <?php endif; ?>
                    <?php if($row['four_ps_status']): ?>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2" style="font-size: 0.7rem;">4Ps</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="text-secondary mb-3" style="font-size: 0.83rem; line-height: 1.6;">
                <div><i class="fas fa-phone me-2 opacity-50"></i><?= htmlspecialchars($row['contact_number']) ?></div>
                <div><i class="fas fa-map-marker-alt me-2 opacity-50"></i><?= htmlspecialchars($row['address']) ?></div>
            </div>
            <div class="d-flex gap-2">
                <a href="edit_resident.php?id=<?= $row['resident_id'] ?>" class="btn btn-sm btn-primary-custom flex-grow-1">
                    <i class="fas fa-edit me-1"></i>Edit
                </a>
                <a href="delete_resident.php?id=<?= $row['resident_id'] ?>" class="btn btn-sm btn-danger-custom flex-grow-1" onclick="return confirm('Delete this resident?')">
                    <i class="fas fa-trash me-1"></i>Delete
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../../includes/footer_navigation.php'; ?>
