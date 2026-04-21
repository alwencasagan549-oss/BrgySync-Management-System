<?php
$page_title = 'Resident Dashboard';
$page_subtitle = 'Manage your document requests and account information.';
require '../config/database.php';
include '../includes/resident_navigation.php';

// Fetch resident stats
$stmt = $pdo->prepare("SELECT COUNT(*) FROM document_requests WHERE resident_id = ?");
$stmt->execute([$resident_id]);
$total_requests = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM document_requests WHERE resident_id = ? AND status = 'Pending'");
$stmt->execute([$resident_id]);
$pending_requests = $stmt->fetchColumn();

// Fetch ready documents (documents that have been uploaded by admin)
$stmt = $pdo->prepare("SELECT * FROM document_requests WHERE resident_id = ? AND document_file IS NOT NULL AND document_file != '' ORDER BY file_uploaded_date DESC");
$stmt->execute([$resident_id]);
$ready_documents = $stmt->fetchAll();
?>


        <!-- Stats Overview -->
        <div class="row g-4 mb-5 mt-2">
            <div class="col-6 col-md-4">
                <div class="glass-card stat-card p-3 p-md-4 text-center">
                    <div class="icon-box bg-resident-subtle text-resident mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1 h4"><?= $total_requests ?></h3>
                    <p class="text-secondary smaller-text mb-0">Total Requests</p>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="glass-card stat-card p-3 p-md-4 text-center">
                    <div class="icon-box bg-warning-subtle text-warning mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1 h4"><?= $pending_requests ?></h3>
                    <p class="text-secondary smaller-text mb-0">Pending Requests</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="glass-card stat-card p-3 p-md-4 text-center">
                    <div class="icon-box bg-success-subtle text-success mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                        <i class="fas fa-download"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1 h4"><?= count($ready_documents) ?></h3>
                    <p class="text-secondary smaller-text mb-0">Ready to Download</p>
                </div>
            </div>
        </div>

        <!-- Ready Documents Section -->
        <?php if (count($ready_documents) > 0): ?>
        <div class="glass-card p-4 mb-4" style="border-left: 4px solid #28a745;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="fas fa-file-circle-check text-success me-2"></i>Your Documents are Ready!</h5>
                    <p class="text-secondary small mb-0">Download or print your official documents below.</p>
                </div>
            </div>
            <div class="row g-3">
                <?php foreach ($ready_documents as $doc): ?>
                <div class="col-md-6">
                    <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; padding: 20px; border: 1px solid #dee2e6;">
                        <div class="d-flex align-items-start gap-3">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #28a745, #20c997); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-file-pdf text-white fa-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($doc['document_type']) ?></h6>
                                <p class="text-secondary small mb-2">
                                    Request #<?= $doc['request_id'] ?> &bull; 
                                    Uploaded: <?= date('M d, Y', strtotime($doc['file_uploaded_date'])) ?>
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="/bs/<?= htmlspecialchars($doc['document_file']) ?>" 
                                       class="btn btn-sm btn-success" download>
                                        <i class="fas fa-download me-1"></i>Download
                                    </a>
                                    <button class="btn btn-sm btn-outline-primary" 
                                            onclick="printDocument('/bs/<?= htmlspecialchars($doc['document_file']) ?>')">
                                        <i class="fas fa-print me-1"></i>Print
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="glass-card p-4">
            <h5 class="fw-bold text-dark mb-4">Your Recent Requests</h5>
            
            <?php
            $stmt = $pdo->prepare("SELECT * FROM document_requests WHERE resident_id = ? ORDER BY request_date DESC LIMIT 10");
            $stmt->execute([$resident_id]);
            $requests = $stmt->fetchAll();
            ?>

            <!-- DESKTOP VIEW -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0 table-custom">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th><th>Document Type</th><th>Purpose</th><th>Date Requested</th><th>Status</th><th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $row):
                             $status_class = match($row['status']) {
                                'Pending' => 'status-pending',
                                'Processing' => 'status-pending',
                                'Ready for Pickup' => 'status-active',
                                'Completed' => 'status-active',
                                'Rejected' => 'status-resolved',
                                default => 'status-pending'
                            };
                        ?>
                        <tr>
                            <td class="fw-bold text-dark">#<?= $row['request_id'] ?></td>
                            <td><?= htmlspecialchars($row['document_type']) ?></td>
                            <td class="text-secondary small"><?= htmlspecialchars(substr($row['purpose'] ?? 'General', 0, 30)) ?><?= strlen($row['purpose'] ?? '') > 30 ? '...' : '' ?></td>
                            <td class="text-secondary smaller-text"><?= date('M d, Y', strtotime($row['request_date'])) ?></td>
                            <td><span class="status-badge <?= $status_class ?>"><?= $row['status'] ?></span></td>
                            <td style="min-width: 180px;">
                                <?php if (!empty($row['document_file'])): ?>
                                    <div class="d-flex gap-2">
                                        <a href="/bs/<?= htmlspecialchars($row['document_file']) ?>" class="btn btn-sm btn-success px-3 py-2" download><i class="fas fa-download me-1"></i> Download</a>
                                        <button class="btn btn-sm btn-outline-primary px-3 py-2" onclick="printDocument('/bs/<?= htmlspecialchars($row['document_file']) ?>')"><i class="fas fa-print me-1"></i> Print</button>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill"><i class="fas fa-hourglass-half me-1"></i>Awaiting</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- MOBILE VIEW -->
            <div class="d-block d-md-none">
                <?php foreach ($requests as $row):
                     $status_class = match($row['status']) {
                        'Pending' => 'bg-warning-subtle text-warning',
                        'Processing' => 'bg-warning-subtle text-warning',
                        'Ready for Pickup' => 'bg-success-subtle text-success',
                        'Completed' => 'bg-success-subtle text-success',
                        'Rejected' => 'bg-danger-subtle text-danger',
                        default => 'bg-primary-subtle text-primary'
                    };
                ?>
                <div class="dashboard-mobile-card mb-3 p-3" style="background: rgba(255,255,255,0.5); border-radius: 16px; border: 1px solid rgba(0,0,0,0.05);">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="fw-bold text-dark">#<?= $row['request_id'] ?> — <?= htmlspecialchars($row['document_type']) ?></div>
                        <span class="badge <?= $status_class ?> rounded-pill" style="font-size: 0.65rem;"><?= $row['status'] ?></span>
                    </div>
                    <div class="text-secondary smaller-text mb-3"><?= date('M d, Y', strtotime($row['request_date'])) ?></div>
                    
                    <?php if (!empty($row['document_file'])): ?>
                        <div class="d-flex gap-2">
                            <a href="/bs/<?= htmlspecialchars($row['document_file']) ?>" class="btn btn-sm btn-success flex-grow-1 py-2" download><i class="fas fa-download me-1"></i> Download</a>
                            <button class="btn btn-sm btn-outline-primary flex-grow-1 py-2" onclick="printDocument('/bs/<?= htmlspecialchars($row['document_file']) ?>')"><i class="fas fa-print me-1"></i> Print</button>
                        </div>
                    <?php else: ?>
                        <div class="bg-light text-center py-2 rounded-3 text-secondary smaller-text">
                            <i class="fas fa-hourglass-half me-1"></i> Document being processed
                        </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

<!-- Print Document Script -->
<script>
function printDocument(fileUrl) {
    const printWindow = window.open(fileUrl, '_blank');
    printWindow.addEventListener('load', function() {
        printWindow.print();
    });
}
</script>

</body>
</html>

