<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: /bs/login/login.php');
    exit;
}

$position = $_SESSION['position'] ?? '';
$username = $_SESSION['username'] ?? '';
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="/bs/assets/images/favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>BrgySync</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="/bs/assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" media="screen and (max-width: 768px)" href="/bs/assets/css/mobile.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include dirname(__FILE__) . '/loader.php'; ?>
    <div class="background-overlay"></div>
    <div class="d-flex">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="text-center mb-5 px-3">
                <div class="logo-box mb-3">
                    <img src="/bs/assets/images/logo.png" alt="Logo" style="width: 70px; height: 70px; object-fit: contain;" class="border rounded-circle bg-white p-2">
                </div>
                <h5 class="fw-bold text-dark mb-1">BrgySync</h5>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2" style="font-size: 0.75rem; letter-spacing: 0.5px;"><?= htmlspecialchars($position) ?></span>
            </div>
            
            <nav class="nav flex-column">
                <a href="/bs/dashboard/dashboard.php" class="nav-link <?= $current_page == 'dashboard/dashboard.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
                <a href="/bs/modules/residents/residents_list.php" class="nav-link <?= strpos($current_page, 'residents') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-users"></i> Residents
                </a>
                <a href="/bs/modules/admin/document_processing.php" class="nav-link <?= strpos($current_page, 'document_processing') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-file-export"></i> Documents
                </a>
                <a href="/bs/modules/blotter/case_list.php" class="nav-link <?= strpos($current_page, 'blotter') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-gavel"></i> Blotter
                </a>
                
                <?php if ($position == 'Barangay Captain' || $position == 'Treasurer'): ?>
                <div class="mt-4 mb-2 small text-uppercase text-muted fw-bold px-3">Finance</div>
                <a href="/bs/modules/finance/transactions.php" class="nav-link <?= strpos($current_page, 'transactions') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-money-bill-transfer"></i> Transactions
                </a>
                <a href="/bs/modules/finance/reports.php" class="nav-link <?= strpos($current_page, 'reports') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-line"></i> Reports
                </a>
                <?php endif; ?>

                <div class="mt-auto pt-5">
                    <a href="/bs/index.php" class="nav-link text-danger mt-4">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 header-card">
                <div class="d-flex align-items-center flex-grow-1 overflow-hidden" style="min-width: 0;">
                    <!-- Hamburger Menu Button (Mobile Only) -->
                    <button class="hamburger-btn d-lg-none me-3 flex-shrink-0" id="mobileMenuBtn">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div style="min-width: 0;">
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <h2 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 100%;"><?= isset($page_title) ? $page_title : 'Administrative Portal' ?></h2>
                            <span class="badge bg-success-subtle text-success rounded-pill px-2 border border-success-subtle flex-shrink-0" style="font-size: 0.65rem;">
                                <i class="fa-solid fa-circle me-1" style="font-size: 0.5rem;"></i> SYSTEM LIVE
                            </span>
                        </div>
                        <?php if (isset($page_subtitle)): ?>
                        <p class="header-subtitle mb-0 text-truncate"><?= htmlspecialchars($page_subtitle) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="d-none d-lg-flex align-items-center gap-3 ms-3 flex-shrink-0">
                    <div class="text-end d-none d-md-block">
                        <div class="fw-bold text-dark lh-1"><?= htmlspecialchars($username) ?></div>
                        <small class="header-date"><?= date('l, F j, Y') ?></small>
                    </div>
                    <div class="avatar-circle flex-shrink-0">
                        <?= strtoupper(substr($username, 0, 1)) ?>
                    </div>
                </div>
            </div>

            
            <!-- Mobile Sidebar Toggle Script -->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
                    const sidebar = document.getElementById('sidebar');
                    const body = document.body;

                    if(mobileMenuBtn) {
                        mobileMenuBtn.addEventListener('click', function(e) {
                            e.stopPropagation();
                            sidebar.classList.toggle('show');
                            body.classList.toggle('sidebar-open');
                        });

                        // Close sidebar when clicking outside
                        document.addEventListener('click', function(event) {
                            if (sidebar.classList.contains('show') && !sidebar.contains(event.target) && event.target !== mobileMenuBtn) {
                                sidebar.classList.remove('show');
                                body.classList.remove('sidebar-open');
                            }
                        });
                    }
                });
            </script>







