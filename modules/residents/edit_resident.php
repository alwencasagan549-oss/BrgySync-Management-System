<?php 
$page_title = 'Edit Resident';
$page_subtitle = 'Modify existing inhabitant details in the barangay database';
require '../../config/database.php';
include '../../includes/navigation.php'; 

$success = false;

$resident_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM residents WHERE resident_id = ?");
$stmt->execute([$resident_id]);
$resident = $stmt->fetch();

if (!$resident) {
    echo "<div class='glass-card p-4'><div class='alert alert-danger-custom alert-custom'>Resident not found</div></div>";
    include '../../includes/footer_navigation.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update logic
    $stmt = $pdo->prepare("UPDATE residents SET first_name=?, last_name=?, username=?, email=?, birthdate=?, gender=?, civil_status=?, address=?, contact_number=?, voter_status=?, four_ps_status=? WHERE resident_id=?");
    if ($stmt->execute([
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['username'],
        $_POST['email'],
        $_POST['birthdate'],
        $_POST['gender'],
        $_POST['civil_status'],
        $_POST['address'],
        $_POST['contact_number'],
        isset($_POST['voter_status']) ? 1 : 0,
        isset($_POST['four_ps_status']) ? 1 : 0,
        $resident_id
    ])) {
        $success = true;
    }
}
?>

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
                <h3 class="fw-bold text-dark mb-2">Success!</h3>
                <p class="text-secondary mb-4">Resident details have been updated successfully in the system.</p>
                <div class="d-grid gap-2">
                    <a href="residents_list.php" class="btn btn-primary-custom py-3">
                        <i class="fas fa-users me-2"></i>Return to Resident List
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

<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-dark mb-0">Edit Resident: <?= htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']) ?></h5>
        <a href="residents_list.php" class="btn btn-custom btn-secondary-custom btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back to List
        </a>
    </div>
    
    <div class="p-4">
        <form method="POST">
            <div class="row g-4">
                <!-- Personal Information -->
                <div class="col-md-6">
                    <h5 class="mb-4 text-primary border-bottom pb-2">Personal Information</h5>
                    <div class="mb-3">
                        <label class="form-label-custom">First Name</label>
                        <input type="text" name="first_name" class="form-control form-control-custom" value="<?= htmlspecialchars($resident['first_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Last Name</label>
                        <input type="text" name="last_name" class="form-control form-control-custom" value="<?= htmlspecialchars($resident['last_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Username</label>
                        <input type="text" name="username" class="form-control form-control-custom" value="<?= htmlspecialchars($resident['username']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-custom" value="<?= htmlspecialchars($resident['email']) ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label-custom">Birthdate</label>
                                <input type="date" name="birthdate" class="form-control form-control-custom" value="<?= $resident['birthdate'] ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label-custom">Gender</label>
                                <select name="gender" class="form-control form-control-custom">
                                    <option value="Male" <?= $resident['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= $resident['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= $resident['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Civil Status</label>
                        <select name="civil_status" class="form-control form-control-custom">
                            <option value="Single" <?= $resident['civil_status'] == 'Single' ? 'selected' : '' ?>>Single</option>
                            <option value="Married" <?= $resident['civil_status'] == 'Married' ? 'selected' : '' ?>>Married</option>
                            <option value="Widowed" <?= $resident['civil_status'] == 'Widowed' ? 'selected' : '' ?>>Widowed</option>
                            <option value="Separated" <?= $resident['civil_status'] == 'Separated' ? 'selected' : '' ?>>Separated</option>
                        </select>
                    </div>
                </div>

                <!-- Contact and Status -->
                <div class="col-md-6">
                    <h5 class="mb-4 text-primary border-bottom pb-2">Contact & Tags</h5>
                    <div class="mb-3">
                        <label class="form-label-custom">Address</label>
                        <textarea name="address" class="form-control form-control-custom" rows="3"><?= htmlspecialchars($resident['address']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Contact Number</label>
                        <input type="tel" name="contact_number" class="form-control form-control-custom" value="<?= htmlspecialchars($resident['contact_number']) ?>" 
                               placeholder="09XXXXXXXXX" pattern="09[0-9]{9}" required>
                    </div>
                    
                    <div class="mt-4">
                        <div class="form-check-custom mb-3">
                            <input type="checkbox" name="voter_status" class="form-check-input me-3" id="voter_status" <?= $resident['voter_status'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="voter_status">
                                <strong>Registered Voter</strong><br>
                                <small class="text-muted">Currently registered in this barangay</small>
                            </label>
                        </div>
                        <div class="form-check-custom">
                            <input type="checkbox" name="four_ps_status" class="form-check-input me-3" id="four_ps_status" <?= $resident['four_ps_status'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="four_ps_status">
                                <strong>4Ps Beneficiary</strong><br>
                                <small class="text-muted">Recipient of government assistance</small>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-3 border-top d-flex justify-content-end gap-3">
                <a href="residents_list.php" class="btn btn-custom btn-secondary-custom">Cancel</a>
                <button type="submit" class="btn btn-custom btn-primary-custom">
                    <i class="fas fa-save me-2"></i>Update Records
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer_navigation.php'; ?>
