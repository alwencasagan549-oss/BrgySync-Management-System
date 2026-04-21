<?php 
session_start();
require '../../config/database.php';

// Determine Session Type & Navigation
if (isset($_SESSION['resident_id'])) {
    $is_resident = true;
    $page_title = 'View Request Details';
    include '../../includes/resident_navigation.php';
} elseif (isset($_SESSION['user_id'])) {
    $is_resident = false;
    $page_title = 'Admin: Request Review';
    include '../../includes/navigation.php';
} else {
    header('Location: /bs/login/login.php');
    exit;
}

$request_id = $_GET['id'] ?? null;
if (!$request_id) {
    echo "<div class='alert alert-danger'>Invalid Request ID</div>";
    exit;
}

$stmt = $pdo->prepare("SELECT dr.*, r.first_name, r.last_name, r.address FROM document_requests dr JOIN residents r ON dr.resident_id = r.resident_id WHERE dr.request_id = ?");
$stmt->execute([$request_id]);
$request = $stmt->fetch();

if (!$request) {
    echo "<div class='alert alert-danger'>Request not found</div>";
    exit;
}

// Security Check: Residents can ONLY view their own requests
if ($is_resident && $request['resident_id'] != $_SESSION['resident_id']) {
    echo "<div class='alert alert-danger'>Access Denied: You do not have permission to view this request.</div>";
    exit;
}
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-file-magnifying-glass me-2 text-primary"></i>Request Tracking
                </h5>
                <span class="badge bg-<?= $request['status'] == 'Approved' ? 'success' : ($request['status'] == 'Released' ? 'primary' : 'warning') ?> rounded-pill px-3">
                    <?= htmlspecialchars($request['status']) ?>
                </span>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <label class="text-muted small text-uppercase fw-bold d-block">Request ID</label>
                    <p class="fs-5 fw-bold text-dark">#<?= $request_id ?></p>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small text-uppercase fw-bold d-block">Document Type</label>
                    <p class="fs-5 fw-bold text-primary"><?= htmlspecialchars($request['document_type']) ?></p>
                </div>
            </div>

            <div class="mb-4">
                <label class="text-muted small text-uppercase fw-bold d-block">Resident Information</label>
                <div class="p-3 bg-light rounded-3 border">
                    <div class="fw-bold text-dark"><?= htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) ?></div>
                    <div class="small text-secondary"><?= htmlspecialchars($request['address'] ?? 'No address provided') ?></div>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-sm-6">
                    <label class="text-muted small text-uppercase fw-bold d-block">Submitted On</label>
                    <p class="mb-0"><?= date('F j, Y g:i A', strtotime($request['request_date'])) ?></p>
                </div>
                <?php if ($request['release_date']): ?>
                <div class="col-sm-6">
                    <label class="text-muted small text-uppercase fw-bold d-block">Released On</label>
                    <p class="mb-0 text-success fw-bold"><?= date('F j, Y', strtotime($request['release_date'])) ?></p>
                </div>
                <?php endif; ?>
            </div>

            <?php if ($request['qr_code']): ?>
            <div class="text-center py-4 bg-white rounded-4 border shadow-sm mb-4">
                <h6 class="fw-bold text-dark mb-3 text-uppercase" style="letter-spacing: 1px;">Official Tracking QR</h6>
                <img src="<?= $request['qr_code'] ?>" width="180" alt="QR Code" class="img-fluid border p-2">
                <p class="small text-muted mt-3 mb-0">Present this QR code to the barangay office for verification.</p>
            </div>
            <?php endif; ?>

            <?php if (!$is_resident && $request['status'] == 'Pending'): ?>
            <div class="alert alert-info border-0 shadow-sm mb-0">
                <h6 class="fw-bold"><i class="fa-solid fa-user-shield me-2"></i>Staff Actions</h6>
                <p class="small mb-3">As an administrator, you can update the status of this request below.</p>
                <form method="POST" action="update_status.php" class="d-flex gap-2">
                    <input type="hidden" name="request_id" value="<?= $request_id ?>">
                    <button type="submit" name="status" value="Approved" class="btn btn-success btn-sm px-4">
                        <i class="fa-solid fa-check me-2"></i>Approve
                    </button>
                    <button type="submit" name="status" value="Released" class="btn btn-primary btn-sm px-4">
                        <i class="fa-solid fa-hand-holding-heart me-2"></i>Mark Released
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../../includes/footer_navigation.php'; ?>


