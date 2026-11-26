<?php
// Verify admin session in sidebar too
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!-- Sidebar -->
<div class="sidebar bg-dark text-white p-3" style="width: 250px; min-height: 100vh; position: fixed; left: 0; top: 0; z-index: 1000;">
    <div class="sidebar-header mb-4">
        <h4 class="text-center">BookBazaar Admin</h4>
        <hr class="bg-light">
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="dashboard.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="manage-books.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'manage-books.php' ? 'active' : '' ?>">
                <i class="bi bi-book me-2"></i> Book Management
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="manage-users.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'manage-users.php' ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i> User Management
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="manage-orders.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'manage-orders.php' ? 'active' : '' ?>">
                <i class="bi bi-basket me-2"></i> Order Management
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="manage-inventory.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'manage-inventory.php' ? 'active' : '' ?>">
                <i class="bi bi-box-seam me-2"></i> Inventory
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="manage-contacts.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'manage-contacts.php' ? 'active' : '' ?>">
                <i class="bi bi-envelope me-2"></i> Contact Messages
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="manage-enquiries.php" class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'manage-enquiries.php' ? 'active' : '' ?>">
                <i class="bi bi-question-circle me-2"></i> Enquiries
            </a>
        </li>
        <li class="nav-item mt-4">
            <a href="logout.php" class="nav-link text-white bg-danger rounded">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </a>
        </li>
    </ul>
</div>