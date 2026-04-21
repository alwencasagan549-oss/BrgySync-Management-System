<?php 
$page_title = 'Add Resident';
$page_subtitle = 'Register a new inhabitant into the BrgySync system';
require '../../config/database.php';

$success = false;
// Handle form submission before any HTML output
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO residents (first_name, last_name, username, email, password, birthdate, gender, civil_status, address, contact_number, voter_status, four_ps_status, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')");
    if ($stmt->execute([
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['username'],
        $_POST['email'],
        $hashed_password,
        $_POST['birthdate'],
        $_POST['gender'],
        $_POST['civil_status'],
        $_POST['address'],
        $_POST['contact_number'],
        isset($_POST['voter_status']) ? 1 : 0,
        isset($_POST['four_ps_status']) ? 1 : 0
    ])) {
        $success = true;
    }
}

// Only include navigation after POST check
include '../../includes/navigation.php'; 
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
                <p class="text-secondary mb-4">New resident has been registered successfully and added to the BrgySync database.</p>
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
    <!-- Mobile-Optimized Header with Icon -->
    <div class="d-flex justify-content-between align-items-center mb-4 resident-form-header">
        <div class="d-flex align-items-center gap-3">
            <div class="resident-form-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <div>
                <h5 class="fw-bold text-dark mb-0">Add Resident</h5>
                <small class="text-muted d-none d-md-block">Register new inhabitant</small>
            </div>
        </div>
        <a href="residents_list.php" class="btn btn-custom btn-secondary-custom btn-sm back-btn">
            <i class="fas fa-arrow-left me-1 d-none d-sm-inline"></i>Back
        </a>
    </div>
            
            <form method="POST" id="addResidentForm">
                <!-- Personal Information Section -->
                <div class="mb-4">
                    <h5 class="mb-3" style="color: #2d3748; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 8px;">
                        <i class="fas fa-user me-2"></i>Personal Information
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label-custom">
                                    <i class="fas fa-user-tag me-1"></i>First Name
                                </label>
                                <input type="text" name="first_name" class="form-control form-control-custom" 
                                       placeholder="Enter first name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label-custom">
                                    <i class="fas fa-user-tag me-1"></i>Last Name
                                </label>
                                <input type="text" name="last_name" class="form-control form-control-custom" 
                                       placeholder="Enter last name" required>
                            </div>
                        </div>
                    </div>

                    <!-- Login Credentials Section -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label-custom">
                                    <i class="fas fa-user-circle me-1"></i>Username
                                </label>
                                <input type="text" name="username" class="form-control form-control-custom" 
                                       placeholder="Choose username" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label-custom">
                                    <i class="fas fa-envelope me-1"></i>Email Address
                                </label>
                                <input type="email" name="email" class="form-control form-control-custom" 
                                       placeholder="resident@example.com" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label-custom">
                                    <i class="fas fa-key me-1"></i>Password
                                </label>
                                <input type="password" name="password" class="form-control form-control-custom" 
                                       placeholder="Set login password" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label-custom">
                                    <i class="fas fa-calendar me-1"></i>Birthdate
                                </label>
                                <input type="date" name="birthdate" class="form-control form-control-custom" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label-custom">
                                    <i class="fas fa-venus-mars me-1"></i>Gender
                                </label>
                                <select name="gender" class="form-control form-control-custom" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">👨 Male</option>
                                    <option value="Female">👩 Female</option>
                                    <option value="Other">🧑 Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label-custom">
                                    <i class="fas fa-heart me-1"></i>Civil Status
                                </label>
                                <select name="civil_status" class="form-control form-control-custom" required>
                                    <option value="">Select Status</option>
                                    <option value="Single">💑 Single</option>
                                    <option value="Married">💒 Married</option>
                                    <option value="Widowed">⚰️ Widowed</option>
                                    <option value="Separated">💔 Separated</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information Section -->
                <div class="mb-4">
                    <h5 class="mb-3" style="color: #2d3748; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 8px;">
                        <i class="fas fa-address-card me-2"></i>Contact Information
                    </h5>
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="fas fa-home me-1"></i>Address
                        </label>
                        <textarea name="address" class="form-control form-control-custom" rows="3" 
                                  placeholder="Enter complete address" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">
                            <i class="fas fa-phone me-1"></i>Contact Number
                        </label>
                        <input type="tel" name="contact_number" class="form-control form-control-custom" 
                               placeholder="09XXXXXXXXX" pattern="09[0-9]{9}" required>
                        <small class="text-muted">Format: 09XXXXXXXXX (11 digits)</small>
                    </div>
                </div>

                <!-- Government Programs Section -->
                <div class="mb-4">
                    <h5 class="mb-3" style="color: #2d3748; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 8px;">
                        <i class="fas fa-landmark me-2"></i>Government Programs
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check form-check-custom">
                                    <input type="checkbox" name="voter_status" class="form-check-input" id="voter_status">
                                    <label class="form-check-label" for="voter_status">
                                        <i class="fas fa-vote-yea me-2"></i>
                                        <strong>Registered Voter</strong>
                                        <br><small class="text-muted">Check if registered as voter</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check form-check-custom">
                                    <input type="checkbox" name="four_ps_status" class="form-check-input" id="four_ps_status">
                                    <label class="form-check-label" for="four_ps_status">
                                        <i class="fas fa-hands-helping me-2"></i>
                                        <strong>4Ps Member</strong>
                                        <br><small class="text-muted">Check if 4Ps beneficiary</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="residents_list.php" class="btn btn-custom btn-secondary-custom">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <div>
                        <button type="reset" class="btn btn-custom btn-secondary-custom me-2">
                            <i class="fas fa-redo me-2"></i>Reset Form
                        </button>
                        <button type="submit" class="btn btn-custom btn-primary-custom">
                            <i class="fas fa-save me-2"></i>Save Resident
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Side Panel -->
    <div class="col-lg-4">
        <div class="content-card">
            <div class="card-header-custom">
                <h5 class="card-title">
                    <i class="fas fa-info-circle me-2"></i>Quick Guide
                </h5>
            </div>
            <div class="mb-3">
                <h6 style="color: #4a5568; font-weight: 600;">
                    <i class="fas fa-lightbulb me-2"></i>Tips
                </h6>
                <ul style="color: #718096; font-size: 14px; padding-left: 20px;">
                    <li>Fill in all required fields marked with *</li>
                    <li>Contact number must be 11 digits starting with 09</li>
                    <li>Double-check spelling of names</li>
                    <li>Ensure address is complete and accurate</li>
                </ul>
            </div>
            
            <div class="mb-3">
                <h6 style="color: #4a5568; font-weight: 600;">
                    <i class="fas fa-shield-alt me-2"></i>Data Privacy
                </h6>
                <p style="color: #718096; font-size: 14px; margin: 0;">
                    All resident information is kept confidential and used only for barangay services and records management.
                </p>
            </div>
        </div>

        <div class="content-card">
            <div class="card-header-custom">
                <h5 class="card-title">
                    <i class="fas fa-chart-bar me-2"></i>Statistics
                </h5>
            </div>
            <?php
            $total_residents = $pdo->query("SELECT COUNT(*) as count FROM residents")->fetch()['count'];
            $voters = $pdo->query("SELECT COUNT(*) as count FROM residents WHERE voter_status = 1")->fetch()['count'];
            $four_ps = $pdo->query("SELECT COUNT(*) as count FROM residents WHERE four_ps_status = 1")->fetch()['count'];
            ?>
            <div class="row text-center">
                <div class="col-4">
                    <div style="color: #2d3748; font-size: 24px; font-weight: bold;"><?= $total_residents ?></div>
                    <div style="color: #718096; font-size: 12px;">Total</div>
                </div>
                <div class="col-4">
                    <div style="color: #047857; font-size: 24px; font-weight: bold;"><?= $voters ?></div>
                    <div style="color: #718096; font-size: 12px;">Voters</div>
                </div>
                <div class="col-4">
                    <div style="color: #d69e2e; font-size: 24px; font-weight: bold;"><?= $four_ps ?></div>
                    <div style="color: #718096; font-size: 12px;">4Ps</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer_navigation.php'; ?>
