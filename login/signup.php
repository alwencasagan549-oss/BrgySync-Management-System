<?php
require '../config/database.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $position = $_POST['position'];

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($position)) {
        $error = "All fields are required";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->fetch()) {
            $error = "Username or email already exists";
        } else {
            // Generate verification token
            $token = bin2hex(random_bytes(32));
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, position, verification_token) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashed_password, $position, $token])) {
                $success = "Account created successfully! Please check your email to verify your account.";
                
                // In a real application, you would send an email here
                // For demo purposes, we'll show the verification link
                $verification_link = "http://localhost/bs/verify_email.php?token=" . $token;
                $success .= "<br><small>Verification link (for demo): <a href='$verification_link'>$verification_link</a></small>";
            } else {
                $error = "Failed to create account. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="/bs/assets/images/favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Sign Up - BrgySync</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/bs/assets/css/style.css">
    <link rel="stylesheet" media="screen and (max-width: 768px)" href="/bs/assets/css/mobile.css?v=<?php echo time(); ?>">
</head>
    <style>
        .earthy-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            position: relative;
            z-index: 10;
        }
        
        .earthy-login-container {
            max-width: 500px; /* Slightly wider for registration */
            width: 100%;
            padding: 20px;
            text-align: center;
        }

        .earthy-logo-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: rgba(188, 140, 95, 0.4);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 20px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .earthy-logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .earthy-title {
            color: #ffffff;
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 5px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            position: relative;
            display: inline-block;
        }
        
        .earthy-title::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, #8b5cf6, #c084fc);
            border-radius: 2px;
        }

        .earthy-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            margin-bottom: 30px;
            font-weight: 500;
        }

        .earthy-card {
            background: rgba(154, 114, 76, 0.2);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 35px;
            text-align: left;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            margin-bottom: 20px;
        }

        .earthy-label {
            display: block;
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .earthy-input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .earthy-input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            z-index: 10;
        }

        .earthy-input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            background: rgba(188, 140, 95, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            color: #ffffff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .earthy-input:focus {
            outline: none;
            background: rgba(188, 140, 95, 0.3);
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.2);
        }

        .earthy-input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        /* Select box styling */
        select.earthy-input {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='white'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
        }

        select.earthy-input option {
            background: #4a3528;
            color: white;
        }

        .earthy-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%);
            border: none;
            border-radius: 14px;
            color: white;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .earthy-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(139, 92, 246, 0.4);
            filter: brightness(1.1);
        }

        .earthy-register {
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            margin-top: 20px;
        }

        .earthy-register a {
            color: #c084fc;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .earthy-register a:hover {
            color: white;
            text-decoration: underline;
        }

        .earthy-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-top: 20px;
        }

        .earthy-back:hover {
            color: white;
            transform: translateX(-3px);
        }

        /* Success Modal Modernization */
        .earthy-modal-content {
            background: rgba(154, 114, 76, 0.2) !important;
            backdrop-filter: blur(25px) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            border-radius: 32px !important;
        }
    </style>
</head>
<body class="login-body">
    <?php include dirname(__DIR__) . '/includes/loader.php'; ?>
    <div class="background-overlay"></div>
    <div class="earthy-bg container px-3">
        <div class="earthy-login-container">
            <div class="text-center mb-0">
                <div class="earthy-logo-wrapper">
                    <img src="/bs/assets/images/logo.png" alt="Logo" class="earthy-logo">
                </div>
                <div style="margin-bottom: 20px;">
                    <h1 class="earthy-title">Staff Registration</h1>
                </div>
                <p class="earthy-subtitle">Create your official administrative account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 py-3 mb-4" style="background: rgba(220, 53, 69, 0.2); color: #ff8a8a; border-radius: 12px; backdrop-filter: blur(10px);">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Success Modal -->
            <?php if ($success): ?>
            <div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content earthy-modal-content border-0 shadow-lg">
                        <div class="modal-body text-center p-5">
                            <div class="mb-4">
                                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%); border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(139, 92, 246, 0.4); transform: rotate(-10deg);">
                                    <i class="fas fa-check-circle text-white fa-2x"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold text-white mb-2">Success!</h3>
                            <p class="text-white opacity-75 mb-4"><?= $success ?></p>
                            <div class="d-grid">
                                <a href="/bs/login.php" class="earthy-btn" style="text-decoration: none;">
                                    <i class="fas fa-sign-in-alt"></i> Login Now
                                </a>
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

            <div class="earthy-card">
                <form method="POST">
                    <label class="earthy-label">OFFICIAL USERNAME</label>
                    <div class="earthy-input-group">
                        <i class="fas fa-user earthy-input-icon"></i>
                        <input type="text" name="username" class="earthy-input" placeholder="Choose username" required>
                    </div>

                    <label class="earthy-label">EMAIL ADDRESS</label>
                    <div class="earthy-input-group">
                        <i class="fas fa-envelope earthy-input-icon"></i>
                        <input type="email" name="email" class="earthy-input" placeholder="official@example.com" required>
                    </div>

                    <label class="earthy-label">POSITION</label>
                    <div class="earthy-input-group">
                        <i class="fas fa-id-badge earthy-input-icon"></i>
                        <select name="position" class="earthy-input" required>
                            <option value="">Select Position</option>
                            <option value="Barangay Captain">Barangay Captain</option>
                            <option value="Secretary">Secretary</option>
                            <option value="Treasurer">Treasurer</option>
                        </select>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="earthy-label">PASSWORD</label>
                            <div class="earthy-input-group">
                                <i class="fas fa-lock earthy-input-icon"></i>
                                <input type="password" name="password" class="earthy-input" placeholder="••••••" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="earthy-label">CONFIRM</label>
                            <div class="earthy-input-group">
                                <i class="fas fa-shield-halved earthy-input-icon"></i>
                                <input type="password" name="confirm_password" class="earthy-input" placeholder="••••••" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="earthy-btn">
                        <i class="fas fa-user-plus"></i> Create Official Account
                    </button>
                </form>
                
                <div class="earthy-register">
                    Already have an account? <a href="/bs/login.php">Login here</a>
                </div>
            </div>
            
            <a href="/bs/index.php" class="earthy-back">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>
</body>
</html>



