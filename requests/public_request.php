<?php 
$page_title = 'Document Request';
require '../config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="/bs/assets/images/favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - BrgySync</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" media="screen and (max-width: 768px)" href="../assets/css/mobile.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="background-overlay"></div>
    
    <div class="container py-5">
        <div class="text-center mb-5 animate-fade-up">
            <div class="mb-3 d-inline-block p-3 glass-card rounded-circle" style="width: 100px; height: 100px; display: flex !important; align-items: center; justify-content: center;">
                <img src="../assets/images/logo.png" alt="Logo" style="width: 60px; height: 60px; object-fit: contain;">
            </div>
            <h1 class="welcome-title mt-3 fw-bold">BrgySync</h1>
            <p class="welcome-subtitle opacity-75">Request your documents online quickly and securely</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-warning px-4 py-3 rounded-4 mb-4">
                <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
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
                    
                    <?php if (isset($qr_image)): ?>
                    <div class="bg-light p-3 rounded-4 mb-4 border border-1 border-secondary border-opacity-25" style="border-style: dashed !important;">
                        <p class="small fw-bold text-dark mb-2 text-uppercase">Tracking QR Code</p>
                        <img src="<?= $qr_image ?>" alt="QR Code" class="img-fluid rounded-3 mb-2" style="width: 250px; height: 250px;">
                        <p class="small text-muted mb-0">Please save this QR code to track your request</p>
                    </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2">
                        <a href="../index.php" class="btn btn-custom btn-primary-custom py-3 text-center d-block">
                            <i class="fas fa-home me-2"></i>Return to Home
                        </a>
                        <button type="button" class="btn btn-outline-secondary py-2" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
        });
    </script>
    <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-8">
                <div class="glass-card shadow-lg p-5">
                    <h3 class="fw-bold mb-4 text-dark border-bottom pb-3">
                        <i class="fas fa-file-signature me-2 text-primary"></i>Document Request Form
                    </h3>
                    
                    <?php if (!$success): ?>
                    <form method="POST">
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label-custom"><i class="fa-solid fa-user me-2 text-primary"></i>Full Name *</label>
                                <input type="text" name="full_name" class="form-control-custom" required 
                                       placeholder="Juan Dela Cruz">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom"><i class="fa-solid fa-phone me-2 text-primary"></i>Contact Number *</label>
                                <input type="tel" name="contact_number" class="form-control-custom" required 
                                       placeholder="09123456789">
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label-custom"><i class="fa-solid fa-envelope me-2 text-primary"></i>Email Address</label>
                                <input type="email" name="email" class="form-control-custom" 
                                       placeholder="juan@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom"><i class="fa-solid fa-file-invoice me-2 text-primary"></i>Document Type *</label>
                                <select name="document_type" class="form-control-custom" required>
                                    <option value="">Select Document Type</option>
                                    <option value="Barangay Clearance">Barangay Clearance</option>
                                    <option value="Certificate of Indigency">Certificate of Indigency</option>
                                    <option value="Certificate of Residency">Certificate of Residency</option>
                                    <option value="Business Permit Clearance">Business Permit Clearance</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-custom"><i class="fa-solid fa-location-dot me-2 text-primary"></i>Complete Address *</label>
                            <textarea name="address" class="form-control-custom" rows="3" required 
                                      placeholder="House number, street, and barangay details"></textarea>
                        </div>

                        <div class="mb-5">
                            <label class="form-label-custom"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Purpose of Request *</label>
                            <textarea name="purpose" class="form-control-custom" rows="3" required 
                                      placeholder="Why do you need this document?"></textarea>
                        </div>

                        <div class="text-center">
                            <button type="submit" name="submit" class="btn btn-primary-custom w-100 py-3 shadow-sm">
                                <i class="fas fa-paper-plane me-2"></i>Submit Official Request
                            </button>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>

                <div class="text-center mt-5 pt-3 border-top border-secondary-subtle">
                    <p class="text-secondary small mb-0">Barangay Staff? <a href="../login/login.php" class="text-primary fw-bold text-decoration-none">Login to Portal</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>




