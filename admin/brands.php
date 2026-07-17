<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $name = sanitize($conn, $_POST['name']);
        if (!empty($name)) {
            $conn->query("INSERT IGNORE INTO printer_brands (name) VALUES ('$name')");
            setFlash('success', 'Brand added successfully.');
        } else {
            setFlash('danger', 'Brand name cannot be empty.');
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = intval($_POST['id']);
        if ($id > 0) {
            $conn->query("DELETE FROM printer_brands WHERE id = $id");
            setFlash('success', 'Brand deleted successfully.');
        }
    }
    redirect('brands.php');
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$brands = $conn->query("SELECT * FROM printer_brands ORDER BY name ASC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Manage Brands</h2>
</div>

<?php showFlash(); ?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm rounded-12 p-3 mb-4">
            <h5 class="fw-bold mb-3">Add New Brand</h5>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="mb-3">
                    <label class="form-label fw-bold">Brand Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Panasonic">
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus me-2"></i> Add Brand</button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm rounded-12">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Brand Name</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($brands && $brands->num_rows > 0): ?>
                                <?php $count = 1; while($brand = $brands->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $count++; ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($brand['name']); ?></td>
                                    <td class="text-end">
                                        <form method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this brand?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $brand['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">No brands found. Add one from the left panel.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
