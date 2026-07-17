<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$statusFilter = isset($_GET['status']) ? sanitize($conn, $_GET['status']) : '';
$where = $statusFilter ? "WHERE order_status = '$statusFilter'" : "";
$orders = $conn->query("SELECT * FROM orders $where ORDER BY created_at DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Customer Orders</h2>
    <div class="btn-group">
        <a href="orders.php" class="btn btn-outline-secondary <?php echo $statusFilter == '' ? 'active' : ''; ?>">All</a>
        <a href="orders.php?status=pending" class="btn btn-outline-warning <?php echo $statusFilter == 'pending' ? 'active' : ''; ?>">Pending</a>
        <a href="orders.php?status=confirmed" class="btn btn-outline-primary <?php echo $statusFilter == 'confirmed' ? 'active' : ''; ?>">Confirmed</a>
        <a href="orders.php?status=delivered" class="btn btn-outline-success <?php echo $statusFilter == 'delivered' ? 'active' : ''; ?>">Delivered</a>
        <a href="orders.php?status=cancelled" class="btn btn-outline-danger <?php echo $statusFilter == 'cancelled' ? 'active' : ''; ?>">Cancelled</a>
    </div>
</div>

<?php showFlash(); ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Printer/Product</th>
                        <th>Customer Details</th>
                        <th>Location</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($orders->num_rows > 0): ?>
                        <?php while($o = $orders->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold">#ORD-<?php echo $o['id']; ?></td>
                            <td>
                                <div class="fw-bold"><?php echo $o['printer_name']; ?></div>
                                <small class="text-muted">Quantity: <?php echo $o['quantity']; ?> | Amount: Rs. <?php echo number_format($o['total_amount'], 0); ?></small>
                            </td>
                            <td>
                                <div><strong><?php echo $o['customer_name']; ?></strong></div>
                                <small class="text-muted"><?php echo $o['customer_phone']; ?></small><br>
                                <small class="text-muted"><?php echo $o['customer_email']; ?></small>
                            </td>
                            <td>
                                <div><?php echo $o['customer_city']; ?></div>
                                <small class="text-muted text-truncate d-inline-block" style="max-width: 150px;"><?php echo $o['customer_address']; ?></small>
                            </td>
                            <td class="small text-muted"><?php echo date('d M, Y H:i', strtotime($o['created_at'])); ?></td>
                            <td>
                                <form action="order-update.php" method="POST" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="pending" <?php echo $o['order_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="confirmed" <?php echo $o['order_status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                        <option value="delivered" <?php echo $o['order_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                        <option value="cancelled" <?php echo $o['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        <option value="spam" <?php echo $o['order_status'] == 'spam' ? 'selected' : ''; ?>>Spam</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $o['id']; ?>">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                <!-- Modal -->
                                <div class="modal fade" id="orderModal<?php echo $o['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content text-start">
                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title fw-bold">Order Details #ORD-<?php echo $o['id']; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h6 class="fw-bold mb-3">Product Information</h6>
                                                <p class="mb-1"><strong>Printer:</strong> <?php echo $o['printer_name']; ?></p>
                                                <p class="mb-1"><strong>Qty:</strong> <?php echo $o['quantity']; ?> | <strong>Price:</strong> Rs. <?php echo number_format($o['total_amount'], 0); ?></p>
                                                <hr>
                                                <h6 class="fw-bold mb-3">Customer Information</h6>
                                                <p class="mb-1"><strong>Name:</strong> <?php echo $o['customer_name']; ?></p>
                                                <p class="mb-1"><strong>Phone:</strong> <?php echo $o['customer_phone']; ?></p>
                                                <p class="mb-1"><strong>Email:</strong> <?php echo $o['customer_email']; ?></p>
                                                <p class="mb-1"><strong>City:</strong> <?php echo $o['customer_city']; ?></p>
                                                <p class="mb-3"><strong>Address:</strong><br><?php echo $o['customer_address']; ?></p>
                                                <hr>
                                                <h6 class="fw-bold mb-3">Customer Message</h6>
                                                <p class="mb-0 bg-light p-3 rounded small"><?php echo !empty($o['message']) ? nl2br($o['message']) : 'No message provided.'; ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center py-5">No orders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
