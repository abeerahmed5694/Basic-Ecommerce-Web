<?php
require_once 'config/db.php';
require_once 'config/helpers.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { header('Location: printers.php'); exit; }

$result = $conn->query("SELECT * FROM printers WHERE id = $id AND status = 'active'");
if ($result->num_rows == 0) { header('Location: printers.php'); exit; }

$printer = $result->fetch_assoc();
$pageTitle = $printer['name'];

// Related printers (same brand, exclude current)
$related = $conn->query("SELECT * FROM printers WHERE brand = '{$printer['brand']}' AND id != $id AND status = 'active' ORDER BY RAND() LIMIT 4");

require_once 'includes/header.php';
?>

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s"><?php echo $printer['name']; ?></h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="printers.php">Printers</a></li>
                <li class="breadcrumb-item active text-primary"><?php echo $printer['name']; ?></li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <!-- Product Detail Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <?php showFlash(); ?>
            <div class="row g-5">
                <!-- Product Image -->
                <div class="col-lg-5 wow fadeInLeft">
                    <div class="bg-light rounded p-4 text-center">
                        <img src="<?php echo $printer['image_path'] ?: 'img/no-image.png'; ?>" class="img-fluid rounded" alt="<?php echo $printer['name']; ?>" style="max-height:400px;object-fit:contain;" onerror="this.onerror=null; this.src='img/no-image.png';">
                    </div>
                    <div class="mt-3 text-center">
                        <?php echo getConditionBadge($printer['condition_status']); ?>
                        <span class="badge bg-dark ms-2"><?php echo $printer['brand']; ?></span>
                        <span class="badge bg-secondary ms-2"><?php echo $printer['printer_type']; ?></span>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-7 wow fadeInRight">
                    <h2 class="mb-3"><?php echo $printer['name']; ?></h2>
                    <p class="text-muted mb-4"><?php echo $printer['description']; ?></p>

                    <!-- Pricing -->
                    <div class="bg-light rounded p-4 mb-4">
                        <div class="row align-items-center">
                            <?php if($printer['market_price'] > 0 && $printer['market_price'] > $printer['discounted_price']): ?>
                            <div class="col-auto">
                                <small class="text-muted d-block">Market Price</small>
                                <span class="text-decoration-line-through text-muted fs-5"><?php echo formatPrice($printer['market_price']); ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if($printer['original_price'] > 0 && $printer['original_price'] != $printer['discounted_price']): ?>
                            <div class="col-auto">
                                <small class="text-muted d-block">Our Price</small>
                                <span class="text-decoration-line-through text-muted fs-5"><?php echo formatPrice($printer['original_price']); ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="col-auto">
                                <small class="text-primary d-block fw-bold">Sale Price</small>
                                <span class="text-primary fw-bold fs-3"><?php echo formatPrice($printer['discounted_price']); ?></span>
                            </div>
                            <?php
                            $savings = $printer['market_price'] - $printer['discounted_price'];
                            if ($savings > 0):
                            $savingsPercent = round(($savings / $printer['market_price']) * 100);
                            ?>
                            <div class="col-auto">
                                <span class="badge bg-danger fs-6 p-2">Save <?php echo $savingsPercent; ?>%</span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Specifications Table -->
                    <h5 class="mb-3"><i class="fa fa-list me-2 text-primary"></i>Specifications</h5>
                    <table class="table table-striped mb-4">
                        <tbody>
                            <tr><td class="fw-bold" style="width:40%">Brand</td><td><?php echo $printer['brand']; ?></td></tr>
                            <tr><td class="fw-bold">Model Number</td><td><?php echo $printer['model_number']; ?></td></tr>
                            <tr><td class="fw-bold">Printer Type</td><td><?php echo $printer['printer_type']; ?></td></tr>
                            <tr><td class="fw-bold">Color Type</td><td><?php echo $printer['color_type']; ?></td></tr>
                            <tr><td class="fw-bold">Condition</td><td><?php echo getConditionBadge($printer['condition_status']); ?></td></tr>
                            <tr><td class="fw-bold">Print Speed</td><td><?php echo $printer['print_speed']; ?></td></tr>
                            <tr><td class="fw-bold">Paper Size</td><td><?php echo $printer['paper_size']; ?></td></tr>
                            <tr><td class="fw-bold">Connectivity</td><td><?php echo $printer['connectivity']; ?></td></tr>
                            <tr><td class="fw-bold">Functions</td><td><?php echo $printer['functions']; ?></td></tr>
                        </tbody>
                    </table>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3">
                        <a href="order.php?id=<?php echo $printer['id']; ?>" class="btn btn-primary rounded-pill py-3 px-5 flex-fill text-center">
                            <i class="fa fa-shopping-cart me-2"></i>Order Now
                        </a>
                        <?php $waNum = preg_replace('/[^0-9]/', '', getSetting($conn, 'site_whatsapp')); ?>
                        <a href="https://wa.me/<?php echo $waNum; ?>?text=<?php echo urlencode('Hi, I am interested in: ' . $printer['name'] . ' (Rs. ' . number_format($printer['discounted_price'],0) . ')'); ?>" target="_blank" class="btn btn-success rounded-pill py-3 px-4">
                            <i class="fab fa-whatsapp me-2"></i>WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <!-- Related Printers -->
            <?php if ($related->num_rows > 0): ?>
            <div class="mt-5 pt-5">
                <h3 class="mb-4">More from <span class="text-primary"><?php echo $printer['brand']; ?></span></h3>
                <div class="row g-4">
                    <?php while($rel = $related->fetch_assoc()): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="categories-item-inner h-100 shadow-sm rounded">
                            <div class="categories-img rounded-top position-relative">
                                <img src="<?php echo $rel['image_path'] ?: 'img/no-image.png'; ?>" class="img-fluid w-100 rounded-top" alt="<?php echo $rel['name']; ?>" style="height:180px;object-fit:contain;background:#f8f9fa;padding:10px;" onerror="this.onerror=null; this.src='img/no-image.png';">
                                <div class="position-absolute top-0 start-0 m-2"><?php echo getConditionBadge($rel['condition_status']); ?></div>
                            </div>
                            <div class="categories-content rounded-bottom p-3">
                                <h6 class="mb-2"><?php echo $rel['name']; ?></h6>
                                <span class="fw-bold text-primary"><?php echo formatPrice($rel['discounted_price']); ?></span>
                                <div class="d-flex gap-2 mt-3">
                                    <a href="printer-detail.php?id=<?php echo $rel['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill flex-fill">Detail</a>
                                    <a href="order.php?id=<?php echo $rel['id']; ?>" class="btn btn-primary btn-sm rounded-pill flex-fill">Order</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
    <!-- Product Detail End -->

<?php require_once 'includes/footer.php'; ?>
