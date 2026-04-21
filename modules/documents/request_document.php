<?php 
session_start();
require '../../config/database.php';

$error = '';
$success = '';
$qr_image = null;

// Determine Session Type & Navigation
if (isset($_SESSION['resident_id'])) {
    $is_resident = true;
    $logged_resident_id = $_SESSION['resident_id'];
    $page_title = 'My Document Request';
    $page_subtitle = 'Submit a new request for your document';
    include '../../includes/resident_navigation.php';
} elseif (isset($_SESSION['user_id'])) {
    $is_resident = false;
    $page_title = 'Admin: Request Document';
    $page_subtitle = 'Submit a new document request on behalf of a resident';
    include '../../includes/navigation.php';
} else {
    // Neither resident nor admin - redirect to public or admin login
    header('Location: /bs/login/login.php');
    exit;
}

// Handle Form Submission
if (isset($_POST['submit'])) {
    $resident_id = $is_resident ? $logged_resident_id : $_POST['resident_id'];
    $document_type = $_POST['document_type'];
    $purpose = trim($_POST['purpose'] ?? '');
    
    if (empty($resident_id) || empty($document_type) || empty($purpose)) {
        $error = "Please complete all required fields including the purpose.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO document_requests (resident_id, document_type, purpose, status) VALUES (?, ?, ?, 'Pending')");
            if ($stmt->execute([$resident_id, $document_type, $purpose])) {
                $request_id = $pdo->lastInsertId();
                $success = "Document request submitted successfully!";
                
                // Generate QR Code for tracking using goqr.me API
                $tracking_data = "REQ-" . $request_id . "-" . $resident_id;
                $qr_image = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($tracking_data);
                
                // Update QR code in database
                $stmt = $pdo->prepare("UPDATE document_requests SET qr_code = ? WHERE request_id = ?");
                $stmt->execute([$qr_image, $request_id]);
            }
        } catch (PDOException $e) {
            $error = "Technical Error: " . $e->getMessage();
        }
    }
}
?>

<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-plus-circle me-2"></i>New Request Form</h5>
        <?php if (!$is_resident): ?>
        <a href="../../dashboard/dashboard.php" class="btn btn-custom btn-secondary-custom btn-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Admin Dashboard
        </a>
        <?php endif; ?>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger px-4 py-3 rounded-4 mb-4">
            <i class="fa-solid fa-triangle-exclamation me-2"></i><?= $error ?>
        </div>
    <?php endif; ?>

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
                    <h3 class="fw-bold text-dark mb-2">Request Submitted!</h3>
                    <p class="text-secondary mb-4"><?= $success ?></p>
                    
                    <?php if ($qr_image): ?>
                    <div class="bg-light p-3 rounded-4 mb-4 border border-1 border-secondary border-opacity-25" style="border-style: dashed !important;">
                        <p class="small fw-bold text-dark mb-2 text-uppercase">Tracking QR Code</p>
                        <img src="<?= $qr_image ?>" alt="QR Code" class="img-fluid rounded-3 mb-2" style="width: 150px;">
                        <p class="small text-muted mb-0">Request ID: <strong>#<?= $request_id ?></strong></p>
                        <p class="small text-muted mt-1 opacity-75">Take a screenshot to save for tracking</p>
                    </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2">
                        <a href="<?= $is_resident ? '../../dashboard/resident_dashboard.php' : '../../dashboard/dashboard.php' ?>" class="btn btn-primary-custom py-3">
                            <i class="fas fa-home me-2"></i>Return to Dashboard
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

    <div class="p-0">
        <form method="POST">
            <?php if (!$is_resident): ?>
            <div class="mb-4">
                <label class="form-label-custom">Select Resident</label>
                <select name="resident_id" class="form-control-custom" required>
                    <option value="">-- Search Resident --</option>
                    <?php
                    $res = $pdo->query("SELECT resident_id, first_name, last_name FROM residents ORDER BY last_name, first_name");
                    while($r = $res->fetch()):
                    ?>
                    <option value="<?= $r['resident_id'] ?>"><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="mb-4">
                <label class="form-label-custom text-uppercase">
                    <i class="fa-solid fa-file-invoice me-2 text-primary"></i>Document Type Needed
                </label>
                <select name="document_type" class="form-control-custom" required>
                    <option value="">-- Choose Document --</option>
                    <option value="Barangay Clearance">Barangay Clearance</option>
                    <option value="Certificate of Indigency">Certificate of Indigency</option>
                    <option value="Certificate of Residency">Certificate of Residency</option>
                    <option value="Business Permit Clearance">Business Permit Clearance</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label-custom text-uppercase">
                    <i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Purpose of Request
                </label>
                <textarea name="purpose" class="form-control-custom" rows="3" placeholder="Describe why you need this document (e.g., Job Application, Scholarship, etc.)" required></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-custom btn-primary-custom w-100 py-3 mt-2 shadow-sm">
                <i class="fa-solid fa-paper-plane me-2"></i>Submit Official Request
            </button>
        </form>
    </div>
</div>

    <!-- Recent Activity -->
    <h5 class="fw-bold text-dark mb-4 mt-2">
        <i class="fa-solid fa-history me-2"></i>Recent Activity
    </h5>

    <!-- Desktop View Table -->
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle mb-0 table-custom">
            <thead class="table-light">
                <tr>
                    <th>Resident</th>
                    <th>Document</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Re-fetch data for reuse if needed, or use the loop below
                if ($is_resident) {
                    $req_data = $pdo->prepare("SELECT dr.*, r.first_name, r.last_name FROM document_requests dr JOIN residents r ON dr.resident_id = r.resident_id WHERE dr.resident_id = ? ORDER BY dr.request_date DESC LIMIT 5");
                    $req_data->execute([$logged_resident_id]);
                } else {
                    $req_data = $pdo->query("SELECT dr.*, r.first_name, r.last_name FROM document_requests dr JOIN residents r ON dr.resident_id = r.resident_id ORDER BY dr.request_date DESC LIMIT 5");
                }
                $activity_rows = $req_data->fetchAll();

                foreach ($activity_rows as $request):
                    $status_class = match($request['status']) {
                        'Pending' => 'status-pending',
                        'Processing' => 'status-pending',
                        'Ready for Pickup' => 'status-active',
                        'Completed' => 'status-active',
                        'Rejected' => 'status-resolved',
                        default => 'status-pending'
                    };
                ?>
                <tr>
                    <td class="fw-semibold text-dark"><?= htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) ?></td>
                    <td><?= htmlspecialchars($request['document_type']) ?></td>
                    <td><span class="status-badge <?= $status_class ?>"><?= htmlspecialchars($request['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Mobile View Cards -->
    <div class="d-md-none">
        <?php foreach ($activity_rows as $request): 
            $status_class = match($request['status']) {
                'Pending' => 'bg-warning-subtle text-warning',
                'Processing' => 'bg-warning-subtle text-warning',
                'Ready for Pickup' => 'bg-success-subtle text-success',
                'Completed' => 'bg-success-subtle text-success',
                'Rejected' => 'bg-danger-subtle text-danger',
                default => 'bg-primary-subtle text-primary'
            };
        ?>
        <div class="dashboard-mobile-card mb-3 p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-bold text-dark"><?= htmlspecialchars($request['document_type']) ?></div>
                <span class="badge <?= $status_class ?> rounded-pill" style="font-size: 0.65rem;"><?= $request['status'] ?></span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="avatar-sm flex-shrink-0" style="width: 24px; height: 24px; background: rgba(0,0,0,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold; color: var(--slate);">
                    <?= strtoupper(substr($request['first_name'], 0, 1)) ?>
                </div>
                <div class="text-secondary smaller-text">
                    By <?= htmlspecialchars($request['first_name']) ?> &bull; <?= date('M d, Y', strtotime($request['request_date'])) ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($activity_rows)): ?>
            <div class="text-center py-4 text-secondary small opacity-75">No recent activity found.</div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer_navigation.php'; ?>



