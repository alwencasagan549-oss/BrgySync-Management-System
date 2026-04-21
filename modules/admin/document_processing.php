<?php 
require_once '../../config/config.php';

// Initial authentication check (before any output)
if (!isset($_SESSION['user_id'])) {
    header('Location: /bs/login/login.php');
    exit;
}

// Handle status updates
if (isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];
    $notes = $_POST['notes'];
    
    $stmt = $pdo->prepare("UPDATE document_requests SET status = ?, notes = ? WHERE request_id = ?");
    $stmt->execute([$status, $notes, $request_id]);
    
    header("Location: document_processing.php?success=1");
    exit;
}

// Handle document upload
if (isset($_POST['upload_document'])) {
    $request_id = $_POST['request_id'];
    $expiration_date = $_POST['expiration_date'];
    $digital_signature = $_POST['digital_signature'];
    $notes = $_POST['notes'];
    
    // Handle file upload
    $document_file = null;
    if (isset($_FILES['document_file']) && $_FILES['document_file']['error'] == 0) {
        $file = $_FILES['document_file'];
        $allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (in_array($file_extension, $allowed_types)) {
            // Create secure filename
            $new_filename = 'clearance_' . $request_id . '_' . time() . '.' . $file_extension;
            $upload_path = '../../uploads/documents/' . $new_filename;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                $document_file = 'uploads/documents/' . $new_filename;
            }
        }
    }
    
    // Update database with document info
    $stmt = $pdo->prepare("
        UPDATE document_requests 
        SET document_file = ?, file_uploaded_by = ?, file_uploaded_date = NOW(), 
            digital_signature = ?, expiration_date = ?, status = 'Ready for Pickup', notes = ?
        WHERE request_id = ?
    ");
    $stmt->execute([
        $document_file, 
        $_SESSION['username'], 
        $digital_signature, 
        $expiration_date, 
        $notes, 
        $request_id
    ]);

    header("Location: document_processing.php?upload_success=1");
    exit;
}

// Now include navigation for UI output
$page_title = 'Document Processing';
$page_subtitle = 'Review and manage inhabitant document requests';
include '../../includes/navigation.php'; 
?>

<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-dark mb-0">Request Queue</h5>
        <button class="btn btn-custom btn-secondary-custom btn-sm" onclick="window.location.href='../../dashboard/dashboard.php'">
            <i class="fas fa-arrow-left me-2"></i>Dashboard
        </button>
    </div>
            <div class="card-body">
                <!-- Success Modal -->
                <?php 
                $show_modal = false;
                $modal_title = "Success!";
                $modal_msg = "";
                
                if (isset($_GET['success'])) {
                    $show_modal = true;
                    $modal_msg = "Status updated successfully!";
                } elseif (isset($_GET['upload_success'])) {
                    $show_modal = true;
                    $modal_msg = "Document uploaded successfully! The resident can now download it from their portal.";
                }
                
                if ($show_modal): ?>
                <div class="modal fade" id="successModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content glass-card border-0">
                            <div class="modal-body text-center p-5">
                                <div class="mb-4">
                                    <div style="width: 80px; height: 80px; background: var(--resident-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(78, 205, 196, 0.3);">
                                        <i class="fas fa-check text-white fa-2x"></i>
                                    </div>
                                </div>
                                <h3 class="fw-bold text-dark mb-2"><?= $modal_title ?></h3>
                                <p class="text-secondary mb-4"><?= $modal_msg ?></p>
                                <div class="d-grid">
                                    <button type="button" class="btn btn-primary-custom py-3" data-bs-dismiss="modal">
                                        <i class="fas fa-check me-2"></i>Great, thanks!
                                    </button>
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

                <!-- Filter Tabs -->
                <div class="doc-filter-bar mb-4">
                    <ul class="nav doc-filter-nav" id="docFilterNav">
                        <li class="nav-item">
                            <a class="doc-filter-pill active" data-bs-toggle="tab" href="#pending">
                                <i class="fas fa-clock me-1"></i>Pending
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="doc-filter-pill" data-bs-toggle="tab" href="#processing">
                                <i class="fas fa-spinner me-1"></i>Processing
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="doc-filter-pill" data-bs-toggle="tab" href="#ready">
                                <i class="fas fa-box-open me-1"></i>Ready
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="doc-filter-pill" data-bs-toggle="tab" href="#completed">
                                <i class="fas fa-check-circle me-1"></i>Completed
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="doc-filter-pill" data-bs-toggle="tab" href="#all">
                                <i class="fas fa-list me-1"></i>All
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="tab-content">
                    <!-- Pending Requests -->
                    <div class="tab-pane fade show active" id="pending">
                        <?php
                        $stmt = $pdo->query("
                            SELECT dr.*, r.first_name, r.last_name, r.contact_number, r.address 
                            FROM document_requests dr 
                            LEFT JOIN residents r ON dr.resident_id = r.resident_id 
                            WHERE dr.status = 'Pending' 
                            ORDER BY dr.request_date DESC
                        ");
                        display_requests_table($stmt);
                        ?>
                    </div>

                    <!-- Processing Requests -->
                    <div class="tab-pane fade" id="processing">
                        <?php
                        $stmt = $pdo->query("
                            SELECT dr.*, r.first_name, r.last_name, r.contact_number, r.address 
                            FROM document_requests dr 
                            LEFT JOIN residents r ON dr.resident_id = r.resident_id 
                            WHERE dr.status = 'Processing' 
                            ORDER BY dr.request_date DESC
                        ");
                        display_requests_table($stmt);
                        ?>
                    </div>

                    <!-- Ready for Pickup -->
                    <div class="tab-pane fade" id="ready">
                        <?php
                        $stmt = $pdo->query("
                            SELECT dr.*, r.first_name, r.last_name, r.contact_number, r.address 
                            FROM document_requests dr 
                            LEFT JOIN residents r ON dr.resident_id = r.resident_id 
                            WHERE dr.status = 'Ready for Pickup' 
                            ORDER BY dr.request_date DESC
                        ");
                        display_requests_table($stmt);
                        ?>
                    </div>

                    <!-- Completed Requests -->
                    <div class="tab-pane fade" id="completed">
                        <?php
                        $stmt = $pdo->query("
                            SELECT dr.*, r.first_name, r.last_name, r.contact_number, r.address 
                            FROM document_requests dr 
                            LEFT JOIN residents r ON dr.resident_id = r.resident_id 
                            WHERE dr.status = 'Completed' 
                            ORDER BY dr.request_date DESC
                        ");
                        display_requests_table($stmt);
                        ?>
                    </div>

                    <!-- All Requests -->
                    <div class="tab-pane fade" id="all">
                        <?php
                        $stmt = $pdo->query("
                            SELECT dr.*, r.first_name, r.last_name, r.contact_number, r.address 
                            FROM document_requests dr 
                            LEFT JOIN residents r ON dr.resident_id = r.resident_id 
                            ORDER BY dr.request_date DESC
                        ");
                        display_requests_table($stmt);
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 40px; height: 40px; background: var(--primary-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-edit text-white"></i>
                    </div>
                    <h5 class="modal-title fw-bold text-dark mb-0">Update Status</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body px-4 pt-3 pb-2">
                    <input type="hidden" name="request_id" id="modal_request_id">
                    <div class="mb-3">
                        <label class="form-label-custom">Current Status</label>
                        <input type="text" class="form-control-custom" id="modal_current_status" readonly style="background: rgba(0,0,0,0.03); font-size: 16px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">New Status</label>
                        <select name="status" class="form-control-custom" required style="font-size: 16px;">
                            <option value="">Select Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Processing">Processing</option>
                            <option value="Ready for Pickup">Ready for Pickup</option>
                            <option value="Completed">Completed</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Notes</label>
                        <textarea name="notes" class="form-control-custom" rows="3"
                                  placeholder="Add notes about this status update..." style="font-size: 16px; resize: none;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 gap-2">
                    <button type="button" class="btn btn-secondary-custom flex-grow-1" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_status" class="btn btn-primary-custom flex-grow-1">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Document Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content glass-card border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #28a745, #20c997); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-upload text-white"></i>
                    </div>
                    <h5 class="modal-title fw-bold text-dark mb-0">Upload Document</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body px-4 pt-3 pb-2">
                    <input type="hidden" name="request_id" id="upload_request_id">

                    <!-- File Upload Zone -->
                    <div class="mb-3">
                        <label class="form-label-custom">Document File <span class="text-danger">*</span></label>
                        <div style="border: 2px dashed rgba(102,126,234,0.35); border-radius: 14px; padding: 20px; text-align: center; background: rgba(102,126,234,0.04); transition: all 0.2s ease;" 
                             onclick="document.getElementById('docFileInput').click()" id="fileDropZone">
                            <i class="fas fa-cloud-upload-alt fa-2x mb-2" style="color: var(--primary); opacity: 0.6;"></i>
                            <p class="text-secondary small mb-1" id="fileLabel">Tap to select a file</p>
                            <p class="text-muted" style="font-size: 0.72rem;">PDF, JPG, PNG — Max 5MB</p>
                        </div>
                        <input type="file" name="document_file" id="docFileInput" accept=".pdf,.jpg,.jpeg,.png" required style="display:none;" 
                               onchange="document.getElementById('fileLabel').textContent = this.files[0] ? this.files[0].name : 'Tap to select a file'">
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">Digital Signature</label>
                        <input type="text" name="digital_signature" class="form-control-custom" 
                               placeholder="Enter your name as digital signature" style="font-size: 16px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">Expiration Date <span class="text-danger">*</span></label>
                        <input type="date" name="expiration_date" class="form-control-custom" required style="font-size: 16px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">Notes</label>
                        <textarea name="notes" class="form-control-custom" rows="3" 
                                  placeholder="Add notes about this document..." style="font-size: 16px; resize: none;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 gap-2">
                    <button type="button" class="btn btn-secondary-custom flex-grow-1" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="upload_document" class="btn btn-success flex-grow-1" style="border-radius: 12px; padding: 12px;">
                        <i class="fas fa-upload me-2"></i>Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateStatus(requestId, currentStatus) {
    document.getElementById('modal_request_id').value = requestId;
    document.getElementById('modal_current_status').value = currentStatus;
    new bootstrap.Modal(document.getElementById('statusModal')).show();
}

function uploadDocument(requestId) {
    document.getElementById('upload_request_id').value = requestId;
    new bootstrap.Modal(document.getElementById('uploadModal')).show();
}
</script>

<?php 
function display_requests_table($stmt) {
    $requests = $stmt->fetchAll();
    
    // ---- DESKTOP TABLE (hidden on mobile) ----
    echo '<div class="table-responsive d-none d-md-block">';
    echo '<table class="table table-custom">';
    echo '<thead><tr>';
    echo '<th>Request ID</th><th>Resident</th><th>Contact</th>';
    echo '<th>Document Type</th><th>Purpose</th><th>Request Date</th>';
    echo '<th>Document Status</th><th>Status</th><th>Actions</th>';
    echo '</tr></thead><tbody>';
    
    foreach ($requests as $request):
        echo '<tr>';
        echo '<td>#' . $request['request_id'] . '</td>';
        echo '<td>' . htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) . '</td>';
        echo '<td><small>' . htmlspecialchars($request['contact_number']) . '</small></td>';
        echo '<td>' . htmlspecialchars($request['document_type']) . '</td>';
        echo '<td>' . htmlspecialchars(substr($request['purpose'] ?? '', 0, 50)) . '...</td>';
        echo '<td>' . date('M d, Y h:i A', strtotime($request['request_date'])) . '</td>';
        
        echo '<td>';
        if ($request['document_file']) {
            echo '<span class="badge bg-success">Uploaded</span><br>';
            echo '<small>By: ' . htmlspecialchars($request['file_uploaded_by']) . '</small><br>';
            echo '<small>Date: ' . date('M d, Y', strtotime($request['file_uploaded_date'])) . '</small>';
        } else {
            echo '<span class="badge bg-warning">Not Uploaded</span>';
        }
        echo '</td>';
        
        echo '<td>';
        $status_class = match($request['status']) {
            'Pending' => 'status-pending',
            'Processing' => 'status-active',
            'Ready for Pickup', 'Completed' => 'status-approved',
            'Rejected' => 'status-resolved',
            default => 'status-pending'
        };
        echo '<span class="status-badge ' . $status_class . '">' . htmlspecialchars($request['status']) . '</span>';
        echo '</td>';
        
        echo '<td><div class="d-flex align-items-center gap-2">';
        echo '<button class="btn btn-primary-custom px-3 py-2" onclick="updateStatus(' . $request['request_id'] . ', \'' . htmlspecialchars($request['status']) . '\')" title="Edit Status"><i class="fas fa-edit"></i></button>';
        if (!$request['document_file']) {
            echo '<button class="btn btn-success px-3 py-2" onclick="uploadDocument(' . $request['request_id'] . ')" title="Upload Document"><i class="fas fa-upload"></i></button>';
        }
        if ($request['document_file']) {
            echo '<button class="btn btn-info px-3 py-2" onclick="window.open(\'/bs/' . $request['document_file'] . '\', \'_blank\')" title="View Document"><i class="fas fa-eye text-white"></i></button>';
        }
        echo '</div></td>';
        echo '</tr>';
    endforeach;
    
    echo '</tbody></table></div>';

    // ---- MOBILE CARD LIST (hidden on desktop) ----
    echo '<div class="d-block d-md-none">';
    if (empty($requests)) {
        echo '<p class="text-center text-secondary py-4">No requests found.</p>';
    }
    foreach ($requests as $request):
        $status_class = match($request['status']) {
            'Pending' => 'status-pending',
            'Processing' => 'status-active',
            'Ready for Pickup', 'Completed' => 'status-approved',
            'Rejected' => 'status-resolved',
            default => 'status-pending'
        };
        echo '<div class="resident-mobile-card">';
        
        // Header row: name + status badge
        echo '<div class="d-flex justify-content-between align-items-start mb-2">';
        echo '<div>';
        echo '<div class="fw-bold text-dark" style="font-size:0.95rem;">' . htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) . '</div>';
        echo '<div class="text-secondary" style="font-size:0.78rem;"><i class="fas fa-id-badge me-1 opacity-50"></i>#' . $request['request_id'] . '</div>';
        echo '</div>';
        echo '<span class="status-badge ' . $status_class . '" style="font-size:0.72rem;">' . htmlspecialchars($request['status']) . '</span>';
        echo '</div>';

        // Info rows
        echo '<div class="text-secondary mb-3" style="font-size:0.82rem; line-height:1.8;">';
        echo '<div><i class="fas fa-file-alt me-2 opacity-50"></i>' . htmlspecialchars($request['document_type']) . '</div>';
        echo '<div><i class="fas fa-phone me-2 opacity-50"></i>' . htmlspecialchars($request['contact_number']) . '</div>';
        echo '<div><i class="fas fa-calendar me-2 opacity-50"></i>' . date('M d, Y', strtotime($request['request_date'])) . '</div>';
        if ($request['document_file']) {
            echo '<div><i class="fas fa-check-circle me-2 text-success opacity-75"></i>Document Uploaded</div>';
        }
        echo '</div>';

        // Action buttons
        echo '<div class="d-flex gap-2">';
        echo '<button class="btn btn-sm btn-primary-custom flex-grow-1" onclick="updateStatus(' . $request['request_id'] . ', \'' . htmlspecialchars($request['status']) . '\')"><i class="fas fa-edit me-1"></i>Update</button>';
        if (!$request['document_file']) {
            echo '<button class="btn btn-sm btn-success flex-grow-1" onclick="uploadDocument(' . $request['request_id'] . ')"><i class="fas fa-upload me-1"></i>Upload</button>';
        }
        if ($request['document_file']) {
            echo '<button class="btn btn-sm btn-info flex-grow-1" onclick="window.open(\'/bs/' . $request['document_file'] . '\', \'_blank\')"><i class="fas fa-eye me-1 text-white"></i><span class="text-white">View</span></button>';
        }
        echo '</div>';
        
        echo '</div>'; // end .resident-mobile-card
    endforeach;
    echo '</div>';
}
?>


<?php include '../../includes/footer_navigation.php'; ?>




