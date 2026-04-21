<?php 
$page_title = 'User Management';
require '../../config/database.php';
include '../../includes/navigation.php'; 

// Check if user is Barangay Captain
if ($_SESSION['position'] !== 'Barangay Captain') {
    header('Location: ../../dashboard/dashboard.php');
    exit;
}

$success = '';
$error = '';

// Handle user creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_user'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $position = $_POST['position'];
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($position)) {
        $error = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->fetch()) {
            $error = "Username or email already exists";
        } else {
            // Create new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, position, email_verified) VALUES (?, ?, ?, ?, TRUE)");
            
            if ($stmt->execute([$username, $email, $hashed_password, $position])) {
                $success = "User created successfully!";
            } else {
                $error = "Failed to create user. Please try again.";
            }
        }
    }
}

// Handle user deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $user_id = $_GET['delete'];
    
    // Don't allow deletion of current user or admin
    if ($user_id == $_SESSION['user_id']) {
        $error = "Cannot delete your own account";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        if ($stmt->execute([$user_id])) {
            $success = "User deleted successfully!";
        } else {
            $error = "Failed to delete user";
        }
    }
}

// Fetch all users
$stmt = $pdo->query("SELECT user_id, username, email, position, email_verified, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<?php if ($error): ?>
    <div class="alert alert-danger-custom alert-custom"><?= $error ?></div>
<?php endif; ?>

<!-- Success Modal -->
<?php if ($success): ?>
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0">
            <div class="modal-body text-center p-5">
                <div class="mb-4">
                    <div style="width: 80px; height: 80px; background: var(--resident-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(78, 205, 196, 0.3);">
                        <i class="fas fa-check text-white fa-2x"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-2">Success!</h3>
                <p class="text-secondary mb-4"><?= $success ?></p>
                <div class="d-grid">
                    <button type="button" class="btn btn-primary-custom py-3" data-bs-dismiss="modal">
                        <i class="fas fa-check me-2"></i>Close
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

<div class="row">
    <div class="col-md-4">
        <div class="content-card">
            <div class="card-header-custom">
                <h3 class="card-title">Create New User</h3>
            </div>
            <form method="POST">
                <input type="hidden" name="create_user" value="1">
                
                <div class="mb-3">
                    <label class="form-label-custom">Username</label>
                    <input type="text" name="username" class="form-control form-control-custom" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label-custom">Email</label>
                    <input type="email" name="email" class="form-control form-control-custom" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label-custom">Position</label>
                    <select name="position" class="form-control form-control-custom" required>
                        <option value="">Select Position</option>
                        <option value="Barangay Captain">Barangay Captain</option>
                        <option value="Secretary">Secretary</option>
                        <option value="Treasurer">Treasurer</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label-custom">Password</label>
                    <input type="password" name="password" class="form-control form-control-custom" required>
                </div>
                
                <button type="submit" class="btn btn-custom btn-primary-custom">
                    <i class="fas fa-user-plus me-2"></i>Create User
                </button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="content-card">
            <div class="card-header-custom">
                <h3 class="card-title">Existing Users</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="status-badge <?= 
                                    ($user['position'] == 'Barangay Captain') ? 'status-active' : 
                                    (($user['position'] == 'Secretary') ? 'status-pending' : 'status-resolved') 
                                ?>">
                                    <?= htmlspecialchars($user['position']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($user['email_verified']): ?>
                                    <span class="status-badge status-active">Verified</span>
                                <?php else: ?>
                                    <span class="status-badge status-pending">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                            <td>
                                <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                    <a href="?delete=<?= $user['user_id'] ?>" 
                                       class="btn btn-sm btn-custom btn-danger-custom"
                                       onclick="return confirm('Are you sure you want to delete this user?')">
                                        <i class="fas fa-user-minus"></i> Delete
                                    </a>
                                <?php else: ?>
                                    <span class="status-badge status-pending">
                                        <i class="fas fa-user me-1"></i>Current User
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer_navigation.php'; ?>

