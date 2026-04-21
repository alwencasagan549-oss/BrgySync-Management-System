<?php 
$page_title = 'Case # ' . $_GET['id'];
require '../../config/database.php';
include '../../includes/navigation.php'; 

$case_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM blotter_cases WHERE case_id = ?");
$stmt->execute([$case_id]);
$case = $stmt->fetch();

if (!$case) {
    echo "<div class='alert alert-danger-custom'>Case not found</div>";
    include '../../includes/footer_navigation.php';
    exit;
}
?>

<div class="content-card">
    <div class="card-header-custom">
        <h2 class="card-title">Case Details: #<?= $case_id ?></h2>
        <a href="case_list.php" class="btn btn-custom btn-secondary-custom">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>
    
    <div class="row g-4 mt-2">
        <div class="col-md-6">
            <div class="p-3 border rounded-3 bg-light">
                <p class="mb-2"><strong class="text-dark">Complainant:</strong> <?= htmlspecialchars($case['complainant']) ?></p>
                <p class="mb-2"><strong class="text-dark">Respondent:</strong> <?= htmlspecialchars($case['respondent']) ?></p>
                <p class="mb-2"><strong class="text-dark">Incident Type:</strong> <?= htmlspecialchars($case['incident_type']) ?></p>
                <p class="mb-0"><strong class="text-dark">Incident Date:</strong> <?= date('F j, Y', strtotime($case['incident_date'])) ?></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-3 border rounded-3 bg-light h-100">
                <p class="mb-2"><strong class="text-dark">Location:</strong> <?= htmlspecialchars($case['location']) ?></p>
                <p class="mb-0">
                    <strong class="text-dark">Status:</strong> 
                    <span class="status-badge <?= 
                        $case['status'] == 'Resolved' ? 'status-resolved' : 
                        ($case['status'] == 'Closed' ? 'status-pending' : 
                        ($case['status'] == 'Investigating' ? 'status-pending' : 'status-active')) 
                    ?>">
                        <?= htmlspecialchars($case['status']) ?>
                    </span>
                </p>
            </div>
        </div>
        <div class="col-12">
            <div class="p-4 glass-card">
                <h5 class="fw-bold text-dark mb-3">Case Description</h5>
                <p class="text-secondary"><?= nl2br(htmlspecialchars($case['incident_details'])) ?></p>
            </div>
        </div>
    </div>
    
    <hr class="my-5">
    
    <div class="glass-card p-4 border-primary">
        <h5 class="fw-bold text-dark mb-4">Update Case Status</h5>
        <form method="POST" action="update_case_status.php">
            <input type="hidden" name="case_id" value="<?= $case_id ?>">
            <div class="row align-items-end g-3">
                <div class="col-md-8">
                    <label class="form-label-custom">New Status</label>
                    <select name="status" class="form-control form-control-custom">
                        <option value="Open" <?= $case['status'] == 'Open' ? 'selected' : '' ?>>Open</option>
                        <option value="Investigating" <?= $case['status'] == 'Investigating' ? 'selected' : '' ?>>Investigating</option>
                        <option value="Resolved" <?= $case['status'] == 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                        <option value="Closed" <?= $case['status'] == 'Closed' ? 'selected' : '' ?>>Closed</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-custom btn-primary-custom w-100 py-3">
                        <i class="fas fa-save me-2"></i>Save Progress
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer_navigation.php'; ?>
