<?php 
$page_title = 'File New Blotter Case';
require '../../config/database.php';
include '../../includes/navigation.php'; 

$success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO blotter_cases (complainant, respondent, incident_type, location, incident_details, incident_date) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([
        $_POST['complainant'],
        $_POST['respondent'],
        $_POST['incident_type'],
        $_POST['location'],
        $_POST['description'], // This value comes from the form as 'description'
        $_POST['incident_date']
    ])) {
        $success = true;
    }
}
?>

<div class="glass-card p-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold text-dark mb-1">File a New Blotter Case</h5>
            <p class="text-secondary small mb-0">Fill in all required details to officially record the incident.</p>
        </div>
        <a href="case_list.php" class="btn btn-sm btn-secondary-custom">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <!-- Success Modal -->
    <?php if ($success): ?>
    <div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card border-0" style="border-radius: 20px;">
                <div class="modal-body text-center p-5">
                    <div class="mb-4">
                        <div style="width: 80px; height: 80px; background: var(--resident-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(78, 205, 196, 0.3);">
                            <i class="fas fa-check text-white fa-2x"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-2">Case Filed!</h3>
                    <p class="text-secondary mb-4">The blotter case has been officially recorded in the system.</p>
                    <div class="d-grid gap-2">
                        <a href="case_list.php" class="btn btn-primary-custom py-3">
                            <i class="fas fa-list me-2"></i>Return to Case List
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

    <form method="POST">
        <div class="row g-3">

            <!-- Parties Section -->
            <div class="col-12">
                <div style="background: rgba(102,126,234,0.05); border-radius: 14px; padding: 18px; border: 1px solid rgba(102,126,234,0.1);">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div style="width:32px;height:32px;background:var(--primary-gradient);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-users text-white" style="font-size:0.8rem;"></i>
                        </div>
                        <span class="fw-semibold text-dark" style="font-size:0.9rem;">Parties Involved</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Complainant Name <span class="text-danger">*</span></label>
                            <input type="text" name="complainant" class="form-control-custom" placeholder="Who is filing the complaint?" required style="font-size:16px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Respondent Name <span class="text-danger">*</span></label>
                            <input type="text" name="respondent" class="form-control-custom" placeholder="Who is being complained about?" required style="font-size:16px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Incident Details Section -->
            <div class="col-12">
                <div style="background: rgba(102,126,234,0.05); border-radius: 14px; padding: 18px; border: 1px solid rgba(102,126,234,0.1);">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div style="width:32px;height:32px;background:var(--primary-gradient);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-map-location-dot text-white" style="font-size:0.8rem;"></i>
                        </div>
                        <span class="fw-semibold text-dark" style="font-size:0.9rem;">Incident Details</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label-custom">Incident Type</label>
                            <input type="text" name="incident_type" class="form-control-custom" placeholder="e.g., Noise Complaint" style="font-size:16px;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom">Incident Date <span class="text-danger">*</span></label>
                            <input type="date" name="incident_date" class="form-control-custom" value="<?= date('Y-m-d') ?>" required style="font-size:16px;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom">Location of Incident</label>
                            <input type="text" name="location" class="form-control-custom" placeholder="Where did it happen?" style="font-size:16px;">
                        </div>
                        <div class="col-12">
                            <label class="form-label-custom">Full Incident Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control-custom" rows="5" placeholder="Provide a detailed description of the incident..." required style="font-size:16px; resize:vertical;"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="col-12">
                <hr class="my-1">
                <div class="d-flex flex-column flex-md-row justify-content-end gap-2 mt-3">
                    <a href="case_list.php" class="btn btn-secondary-custom px-4 py-3 order-md-1">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-primary-custom px-5 py-3 order-md-2">
                        <i class="fas fa-paper-plane me-2"></i>File Official Case
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include '../../includes/footer_navigation.php'; ?>
