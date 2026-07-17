<nav id="sidebar" class="bg-dark text-white shadow">
    <div class="sidebar-header p-4 text-center">
        <i class="fas fa-print fa-3x text-warning"></i>
        <h5 class="mt-3 fw-bold mb-0">TabLink Admin</h5>
    </div>
    <ul class="list-unstyled components px-3">
        <li class="mb-2">
            <a href="index.php" class="nav-link p-3 rounded <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active bg-primary' : ''; ?>">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
        </li>
        <li class="mb-2">
            <a href="printers.php" class="nav-link p-3 rounded <?php echo (basename($_SERVER['PHP_SELF']) == 'printers.php' || basename($_SERVER['PHP_SELF']) == 'printer-form.php') ? 'active bg-primary' : ''; ?>">
                <i class="fas fa-print me-2"></i> Printers
            </a>
        </li>
        <li class="mb-2">
            <a href="brands.php" class="nav-link p-3 rounded <?php echo basename($_SERVER['PHP_SELF']) == 'brands.php' ? 'active bg-primary' : ''; ?>">
                <i class="fas fa-tags me-2"></i> Brands
            </a>
        </li>
        <li class="mb-2">
            <a href="orders.php" class="nav-link p-3 rounded <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active bg-primary' : ''; ?>">
                <i class="fas fa-shopping-cart me-2"></i> Orders
                <?php 
                $rowPending = $conn->query("SELECT COUNT(*) as c FROM orders WHERE order_status = 'pending'")->fetch_assoc();
                $pendingCount = $rowPending['c'];
                if ($pendingCount > 0): ?>
                    <span class="badge bg-danger float-end"><?php echo $pendingCount; ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li class="mb-2">
            <a href="contacts.php" class="nav-link p-3 rounded <?php echo basename($_SERVER['PHP_SELF']) == 'contacts.php' ? 'active bg-primary' : ''; ?>">
                <i class="fas fa-envelope me-2"></i> Messages
                <?php 
                $rowUnread = $conn->query("SELECT COUNT(*) as c FROM contacts WHERE is_read = 0")->fetch_assoc();
                $unreadCount = $rowUnread['c'];
                if ($unreadCount > 0): ?>
                    <span class="badge bg-danger float-end"><?php echo $unreadCount; ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li class="mb-2">
            <a href="settings.php" class="nav-link p-3 rounded <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active bg-primary' : ''; ?>">
                <i class="fas fa-cog me-2"></i> Business Settings
            </a>
        </li>
    </ul>
    <div class="sidebar-footer p-4 border-top border-secondary">
        <div class="d-flex align-items-center">
            <div class="flex-grow-1">
                <small class="text-muted d-block">Loged in as</small>
                <span class="fw-bold"><?php echo $_SESSION['admin_user']; ?></span>
            </div>
            <a href="logout.php" class="btn btn-sm btn-outline-danger"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
</nav>

<div id="content" class="w-100">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 py-3">
        <div class="container-fluid">
            <button type="button" id="sidebarCollapse" class="btn btn-light">
                <i class="fas fa-bars"></i>
            </button>
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3">Welcome, <strong><?php echo $_SESSION['admin_name']; ?></strong></span>
                <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-external-link-alt me-1"></i> Visit Site</a>
            </div>
        </div>
    </nav>
    <div class="container-fluid p-4">
