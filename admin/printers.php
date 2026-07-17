<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$printers = $conn->query("SELECT * FROM printers ORDER BY created_at DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Manage Printers</h2>
    <a href="printer-form.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Add New Printer
    </a>
</div>

<?php showFlash(); ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">Img</th>
                        <th>Printer Name</th>
                        <th>Brand / Type</th>
                        <th>Condition</th>
                        <th>Price (Rs.)</th>
                        <th>Featured</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($printers->num_rows > 0): ?>
                        <?php while($p = $printers->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <img src="../<?php echo !empty($p['image_path']) ? $p['image_path'] : 'img/no-image.png'; ?>" 
                                     alt="" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="fw-bold"><?php echo $p['name']; ?></div>
                                <small class="text-muted">Model: <?php echo $p['model_number']; ?></small>
                            </td>
                            <td>
                                <div><?php echo $p['brand']; ?></div>
                                <small class="text-muted"><?php echo $p['printer_type']; ?></small>
                            </td>
                            <td><?php echo getConditionBadge($p['condition_status']); ?></td>
                            <td class="fw-bold text-primary"><?php echo number_format($p['discounted_price'], 0); ?></td>
                            <td>
                                <?php if($p['is_featured']): ?>
                                    <span class="badge bg-success">Yes</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark">No</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($p['status'] == 'active'): ?>
                                    <span class="badge bg-success-subtle text-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="printer-form.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary me-2">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="printer-delete.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Are you sure you want to delete this printer?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center py-5">No printers found. Click "Add New Printer" to start.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
