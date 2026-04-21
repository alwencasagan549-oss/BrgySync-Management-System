<?php
require '../config/database.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Check if email is verified
        if (!$user['email_verified']) {
            $error = "Please verify your email before logging in. Check your inbox for the verification link.";
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['position'] = $user['position'];
            header('Location: /bs/dashboard/dashboard.php');
            exit;
        }
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="/bs/assets/images/favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - BrgySync</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/bs/assets/css/style.css">
    <link rel="stylesheet" media="screen and (max-width: 768px)" href="/bs/assets/css/mobile.css?v=<?php echo time(); ?>">
    <style>
        .earthy-bg {
            /* Kept for flex layout, but removed background color/gradient */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            position: relative;
            z-index: 10;
        }
        
        .earthy-login-container {
            max-width: 450px;
            width: 100%;
            padding: 20px;
            text-align: center;
        }

        .earthy-logo-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 90px;
            height: 90px;
            background: rgba(188, 140, 95, 0.4);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 20px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .earthy-logo {
            width: 70px;
            height: 70px;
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
            font-size: 0.95rem;
            font-weight: 500;
            margin-top: 15px;
            margin-bottom: 30px;
        }

        .earthy-card {
            background: rgba(154, 114, 76, 0.2);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 30px;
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
            z-index: 2;
        }

        .earthy-input {
            width: 100%;
            padding: 14px 16px 14px 45px;
            background: rgba(188, 140, 95, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: #ffffff;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .earthy-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 500;
        }

        .earthy-input:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(188, 140, 95, 0.5);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .earthy-input-eye {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            z-index: 2;
            transition: color 0.3s ease;
        }
        
        .earthy-input-eye:hover {
            color: rgba(255, 255, 255, 0.9);
        }

        .earthy-forgot {
            display: block;
            text-align: right;
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            margin-top: 10px;
            margin-bottom: 20px;
            transition: opacity 0.3s ease;
        }

        .earthy-forgot:hover {
            opacity: 0.8;
            color: #ffffff;
        }

        .earthy-btn {
            width: 100%;
            background: linear-gradient(90deg, #8b5cf6, #a855f7);
            color: #ffffff;
            border: none;
            padding: 14px;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .earthy-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.5);
        }

        .earthy-divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            margin: 25px 0;
            font-size: 0.85rem;
        }

        .earthy-divider::before,
        .earthy-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        .earthy-divider:not(:empty)::before {
            margin-right: 15px;
        }

        .earthy-divider:not(:empty)::after {
            margin-left: 15px;
        }

        .earthy-register {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .earthy-register a {
            color: #c084fc;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .earthy-register a:hover {
            color: #d8b4fe;
            text-decoration: underline;
        }

        .earthy-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .earthy-back:hover {
            color: #ffffff;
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
                    <h1 class="earthy-title">Staff Login</h1>
                </div>
                <p class="earthy-subtitle">Enter your official credentials to access the portal.</p>
            </div>
            
            <?php if (isset($error)) echo "<div class='alert alert-danger border-0 py-3 mb-4' style='background: rgba(220, 53, 69, 0.2); color: #ff8a8a; border-radius: 12px; backdrop-filter: blur(10px);'><i class='fas fa-exclamation-circle me-2'></i> " . htmlspecialchars($error) . "</div>"; ?>
            
            <div class="earthy-card">
                <form method="POST">
                    <label class="earthy-label">USERNAME</label>
                    <div class="earthy-input-group">
                        <i class="fas fa-user earthy-input-icon"></i>
                        <input type="text" name="username" class="earthy-input" placeholder="Enter username" required>
                    </div>
                    
                    <label class="earthy-label">PASSWORD</label>
                    <div class="earthy-input-group mb-0">
                        <i class="fas fa-lock earthy-input-icon"></i>
                        <input type="password" name="password" id="password" class="earthy-input" placeholder="Enter password" required>
                        <i class="fas fa-eye earthy-input-eye" onclick="togglePassword()"></i>
                    </div>
                    
                    <a href="forgot-password.php" class="earthy-forgot">Forgot password?</a>
                    
                    <button type="submit" class="earthy-btn">
                         Login <i class="fas fa-arrow-right-long" style="font-size: 0.9rem; margin-top: 1px;"></i>
                    </button>
                </form>
                
                <div class="earthy-divider">or</div>
                
                <div class="earthy-register">
                    Not registered? <a href="signup.php">Create Official Account</a>
                </div>
            </div>
            
            <a href="/bs/index.php" class="earthy-back">
                <i class="fas fa-house" style="font-size: 0.8rem;"></i> Back to Home
            </a>
        </div>
    </div>

    <script>
        function togglePassword() {
            var pwd = document.getElementById('password');
            var icon = document.querySelector('.earthy-input-eye');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>




