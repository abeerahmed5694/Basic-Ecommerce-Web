<?php
require_once __DIR__ . '/includes/auth.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$printer = array(
    'name' => '', 'brand' => '', 'model_number' => '', 'printer_type' => 'Laser',
    'color_type' => 'Black & White', 'condition_status' => 'New', 'print_speed' => '',
    'paper_size' => 'A4', 'connectivity' => 'USB', 'functions' => 'Print',
    'market_price' => 0, 'original_price' => 0, 'discounted_price' => 0,
    'description' => '', 'is_featured' => 0, 'status' => 'active', 'image_path' => ''
);

if ($id > 0) {
    $result = $conn->query("SELECT * FROM printers WHERE id = $id");
    if ($result->num_rows > 0) {
        $printer = $result->fetch_assoc();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($conn, $_POST['name']);
    $brand = sanitize($conn, $_POST['brand']);
    $model_number = sanitize($conn, $_POST['model_number']);
    $printer_type = sanitize($conn, $_POST['printer_type']);
    $color_type = sanitize($conn, $_POST['color_type']);
    $condition_status = sanitize($conn, $_POST['condition_status']);
    $print_speed = sanitize($conn, $_POST['print_speed']);
    $paper_size = sanitize($conn, $_POST['paper_size']);
    $connectivity = sanitize($conn, $_POST['connectivity']);
    $functions = sanitize($conn, $_POST['functions']);
    $market_price = floatval($_POST['market_price']);
    $original_price = floatval($_POST['original_price']);
    $discounted_price = floatval($_POST['discounted_price']);
    $description = sanitize($conn, $_POST['description']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $status = sanitize($conn, $_POST['status']);
    $image_path = $printer['image_path'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload = uploadImage($_FILES['image']);
        if ($upload['success']) {
            $image_path = $upload['path'];
        } else {
            setFlash('danger', $upload['error']);
        }
    }

    if ($id > 0) {
        $sql = "UPDATE printers SET 
                name='$name', brand='$brand', model_number='$model_number', 
                printer_type='$printer_type', color_type='$color_type', 
                condition_status='$condition_status', print_speed='$print_speed', 
                paper_size='$paper_size', connectivity='$connectivity', 
                functions='$functions', market_price=$market_price, 
                original_price=$original_price, discounted_price=$discounted_price, 
                description='$description', is_featured=$is_featured, 
                status='$status', image_path='$image_path' WHERE id=$id";
    } else {
        $sql = "INSERT INTO printers (name, brand, model_number, printer_type, color_type, condition_status, print_speed, paper_size, connectivity, functions, market_price, original_price, discounted_price, description, is_featured, status, image_path) 
                VALUES ('$name', '$brand', '$model_number', '$printer_type', '$color_type', '$condition_status', '$print_speed', '$paper_size', '$connectivity', '$functions', $market_price, $original_price, $discounted_price, '$description', $is_featured, '$status', '$image_path')";
    }

    if ($conn->query($sql)) {
        setFlash('success', 'Printer saved successfully.');
        redirect('printers.php');
    } else {
        setFlash('danger', 'Error saving printer.');
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><?php echo $id > 0 ? 'Edit Printer' : 'Add New Printer'; ?></h2>
    <a href="printers.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i> Back to List
    </a>
</div>

<?php showFlash(); ?>

<div class="card bg-white shadow-sm rounded-12 p-4 mb-4">
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-4">
            <div class="col-md-8">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Full Printer Name *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($printer['name']); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Brand *</label>
                        <select name="brand" class="form-select" required>
                            <option value="">Select Brand</option>
                            <?php 
                            $brandsRes = $conn->query("SELECT name FROM printer_brands ORDER BY name ASC");
                            if ($brandsRes):
                                while($brandRow = $brandsRes->fetch_assoc()): 
                                    $brandName = $brandRow['name'];
                            ?>
                                <option value="<?php echo htmlspecialchars($brandName); ?>" <?php echo $printer['brand'] == $brandName ? 'selected' : ''; ?>><?php echo htmlspecialchars($brandName); ?></option>
                            <?php endwhile; endif; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Model Number</label>
                        <input type="text" name="model_number" class="form-control" value="<?php echo htmlspecialchars($printer['model_number']); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Printer Type</label>
                        <select name="printer_type" class="form-select">
                            <option value="Laser" <?php echo $printer['printer_type'] == 'Laser' ? 'selected' : ''; ?>>Laser</option>
                            <option value="InkJet" <?php echo $printer['printer_type'] == 'InkJet' ? 'selected' : ''; ?>>InkJet</option>
                            <option value="InkTank" <?php echo $printer['printer_type'] == 'InkTank' ? 'selected' : ''; ?>>InkTank</option>
                            <option value="Dot Matrix" <?php echo $printer['printer_type'] == 'Dot Matrix' ? 'selected' : ''; ?>>Dot Matrix</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Color Type</label>
                        <select name="color_type" class="form-select">
                            <option value="Black & White" <?php echo $printer['color_type'] == 'Black & White' ? 'selected' : ''; ?>>Black & White</option>
                            <option value="Color" <?php echo $printer['color_type'] == 'Color' ? 'selected' : ''; ?>>Color</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Condition</label>
                        <select name="condition_status" class="form-select">
                            <option value="New" <?php echo $printer['condition_status'] == 'New' ? 'selected' : ''; ?>>New</option>
                            <option value="Used" <?php echo $printer['condition_status'] == 'Used' ? 'selected' : ''; ?>>Used</option>
                            <option value="Refurbished" <?php echo $printer['condition_status'] == 'Refurbished' ? 'selected' : ''; ?>>Refurbished</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Paper Size</label>
                        <input type="text" name="paper_size" class="form-control" value="<?php echo htmlspecialchars($printer['paper_size']); ?>">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($printer['description']); ?></textarea>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 border-start">
                <div class="mb-4">
                    <label class="form-label fw-bold">Printer Image</label>
                    <input type="file" name="image" class="form-control mb-2">
                    <?php if(!empty($printer['image_path'])): ?>
                        <div class="text-center p-3 bg-light rounded shadow-sm border border-secondary border-opacity-10">
                            <img src="../<?php echo $printer['image_path']; ?>" alt="" class="img-fluid rounded" style="max-height: 150px;">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Market Price (Rs.)</label>
                    <input type="number" name="market_price" class="form-control" value="<?php echo $printer['market_price']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Original Price (Rs.)</label>
                    <input type="number" name="original_price" class="form-control" value="<?php echo $printer['original_price']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Discounted Price (Rs.)</label>
                    <input type="number" name="discounted_price" class="form-control" value="<?php echo $printer['discounted_price']; ?>">
                </div>
                <div class="mb-4 bg-light p-3 rounded">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="featuredSwitch" <?php echo $printer['is_featured'] ? 'checked' : ''; ?>>
                        <label class="form-check-label fw-bold" for="featuredSwitch">Featured on Homepage</label>
                    </div>
                    <div class="mb-0 mt-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?php echo $printer['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $printer['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-save me-2"></i> <?php echo $id > 0 ? 'Update Printer' : 'Create Printer'; ?>
                </button>
            </div>
            
            <div class="col-md-12">
                <hr>
                <div class="row g-3 mt-1">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Print Speed</label>
                        <input type="text" name="print_speed" class="form-control" placeholder="e.g. 29 ppm" value="<?php echo htmlspecialchars($printer['print_speed']); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Connectivity</label>
                        <input type="text" name="connectivity" class="form-control" placeholder="e.g. USB, WiFi, Ethernet" value="<?php echo htmlspecialchars($printer['connectivity']); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Functions</label>
                        <input type="text" name="functions" class="form-control" placeholder="e.g. Print, Scan, Copy" value="<?php echo htmlspecialchars($printer['functions']); ?>">
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
