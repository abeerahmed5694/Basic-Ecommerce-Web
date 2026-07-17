<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

// Stats
$rowPrinters = $conn->query("SELECT COUNT(*) as c FROM printers")->fetch_assoc();
$totalPrinters = $rowPrinters['c'];

$rowOrders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc();
$totalOrders = $rowOrders['c'];

$rowPending = $conn->query("SELECT COUNT(*) as c FROM orders WHERE order_status = 'pending'")->fetch_assoc();
$pendingOrders = $rowPending['c'];

$rowMessages = $conn->query("SELECT COUNT(*) as c FROM contacts")->fetch_assoc();
$totalMessages = $rowMessages['c'];

// Recent Orders
$recentOrders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");

// Recent Messages
$recentMessages = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
?>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card">
            <div class="stat-icon bg-primary text-white">
                <i class="fas fa-print fa-lg"></i>
            </div>
            <h6 class="text-muted mb-1">Total Printers</h6>
            <h2 class="mb-0 fw-bold"><?php echo $totalPrinters; ?></h2>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card">
            <div class="stat-icon bg-success text-white">
                <i class="fas fa-shopping-cart fa-lg"></i>
            </div>
            <h6 class="text-muted mb-1">Total Orders</h6>
            <h2 class="mb-0 fw-bold"><?php echo $totalOrders; ?></h2>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card">
            <div class="stat-icon bg-warning text-dark">
                <i class="fas fa-clock fa-lg"></i>
            </div>
            <h6 class="text-muted mb-1">Pending Orders</h6>
            <h2 class="mb-0 fw-bold"><?php echo $pendingOrders; ?></h2>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card">
            <div class="stat-icon bg-info text-white">
                <i class="fas fa-envelope fa-lg"></i>
            </div>
            <h6 class="text-muted mb-1">Messages</h6>
            <h2 class="mb-0 fw-bold"><?php echo $totalMessages; ?></h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Recent Orders</h5>
                <a href="orders.php" class="btn btn-sm btn-link">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Printer</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($recentOrders->num_rows > 0): ?>
                                <?php while($order = $recentOrders->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold">#ORD-<?php echo $order['id']; ?></td>
                                    <td><?php echo $order['printer_name']; ?></td>
                                    <td><?php echo $order['customer_name']; ?></td>
                                    <td><?php echo getStatusBadge($order['order_status']); ?></td>
                                    <td class="small text-muted"><?php echo date('d M, Y', strtotime($order['created_at'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-4">No recent orders</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Recent Messages</h5>
                <a href="contacts.php" class="btn btn-sm btn-link">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if($recentMessages->num_rows > 0): ?>
                        <?php while($msg = $recentMessages->fetch_assoc()): ?>
                        <div class="list-group-item p-3 <?php echo $msg['is_read'] ? '' : 'bg-light'; ?>">
                            <div class="d-flex justify-content-between mb-1">
                                <h6 class="mb-0 fw-bold"><?php echo $msg['name']; ?></h6>
                                <small class="text-muted"><?php echo getTimeAgo($msg['created_at']); ?></small>
                            </div>
                            <p class="mb-0 text-muted small text-truncate" style="max-width: 100%;"><?php echo $msg['message']; ?></p>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted">No recent messages</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
require_once __DIR__ . '/includes/footer.php'; 
?>

<!-- Extra bottom scripts for admin if needed -->
<script>
    document.getElementById('sidebarCollapse').addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('active');
    });
</script>
</body>
</html>
