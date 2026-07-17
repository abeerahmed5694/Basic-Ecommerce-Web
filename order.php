<?php
$pageTitle = 'Place Order';
require_once 'includes/header.php';

// Pre-fill if printer ID is passed
$printer = null;
if (isset($_GET['id']) && intval($_GET['id']) > 0) {
    $pid = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM printers WHERE id = $pid AND status = 'active'");
    if ($result->num_rows > 0) {
        $printer = $result->fetch_assoc();
    }
}
?>

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Place Order</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active text-primary">Order</li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <div class="container-fluid py-5">
        <div class="container py-5">
            <?php showFlash(); ?>
            <div class="row g-5">
                <!-- Order Form -->
                <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="bg-light p-5 rounded">
                        <h4 class="text-primary mb-4"><i class="fa fa-shopping-cart me-2"></i>Order Form</h4>
                        <form action="api/order-submit.php" method="POST">
                            <?php if ($printer): ?>
                            <input type="hidden" name="printer_id" value="<?php echo $printer['id']; ?>">
                            <?php endif; ?>

                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="printer_name" name="printer_name" placeholder="Printer Name" value="<?php echo $printer ? $printer['name'] : ''; ?>" required>
                                        <label for="printer_name">Printer Name / Model</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="total_amount" name="total_amount" placeholder="Price" value="<?php echo $printer ? number_format($printer['discounted_price'], 0) : ''; ?>">
                                        <label for="total_amount">Price (Rs.)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Qty" value="1" min="1">
                                        <label for="quantity">Quantity</label>
                                    </div>
                                </div>

                                <div class="col-12"><hr class="my-1"><h5 class="mt-2 mb-0">Your Details</h5></div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Full Name" required>
                                        <label for="customer_name">Full Name *</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="customer_phone" name="customer_phone" placeholder="Phone" required>
                                        <label for="customer_phone">Phone Number *</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="customer_email" name="customer_email" placeholder="Email">
                                        <label for="customer_email">Email (optional)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="customer_city" name="customer_city" placeholder="City">
                                        <label for="customer_city">City</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="customer_address" name="customer_address" placeholder="Address" style="height:80px"></textarea>
                                        <label for="customer_address">Delivery Address</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="message" name="message" placeholder="Message" style="height:80px"></textarea>
                                        <label for="message">Additional Notes / Message</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill"><i class="fa fa-paper-plane me-2"></i>Submit Order</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Order Info / Selected Printer -->
                <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.3s">
                    <?php if ($printer): ?>
                    <div class="bg-white shadow rounded p-4 mb-4">
                        <h5 class="mb-3"><i class="fa fa-print me-2 text-primary"></i>Selected Printer</h5>
                        <div class="text-center mb-3">
                            <img src="<?php echo $printer['image_path'] ?: 'img/no-image.png'; ?>" class="img-fluid rounded" style="max-height:200px;object-fit:contain;" alt="<?php echo $printer['name']; ?>" onerror="this.onerror=null; this.src='img/no-image.png';">
                        </div>
                        <h5><?php echo $printer['name']; ?></h5>
                        <p class="text-muted small"><?php echo $printer['brand']; ?> | <?php echo $printer['printer_type']; ?> | <?php echo $printer['condition_status']; ?></p>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <?php if($printer['market_price'] > $printer['discounted_price']): ?>
                            <span class="text-decoration-line-through text-muted"><?php echo formatPrice($printer['market_price']); ?></span>
                            <?php endif; ?>
                            <span class="fw-bold text-primary fs-4"><?php echo formatPrice($printer['discounted_price']); ?></span>
                        </div>
                        <table class="table table-sm small">
                            <tr><td>Type</td><td><?php echo $printer['printer_type']; ?></td></tr>
                            <tr><td>Color</td><td><?php echo $printer['color_type']; ?></td></tr>
                            <tr><td>Speed</td><td><?php echo $printer['print_speed']; ?></td></tr>
                            <tr><td>Connectivity</td><td><?php echo $printer['connectivity']; ?></td></tr>
                            <tr><td>Functions</td><td><?php echo $printer['functions']; ?></td></tr>
                        </table>
                    </div>
                    <?php endif; ?>

                    <div class="bg-secondary text-white rounded p-4">
                        <h5 class="mb-3"><i class="fa fa-info-circle me-2"></i>Order Information</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="fa fa-check-circle text-primary me-2"></i> We will confirm your order within 2 hours</li>
                            <li class="mb-2"><i class="fa fa-check-circle text-primary me-2"></i> Free delivery within city limits</li>
                            <li class="mb-2"><i class="fa fa-check-circle text-primary me-2"></i> Payment on delivery (COD) available</li>
                            <li class="mb-2"><i class="fa fa-check-circle text-primary me-2"></i> Warranty included on all new printers</li>
                            <li class="mb-0"><i class="fa fa-check-circle text-primary me-2"></i> Contact us for bulk order discounts</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require_once 'includes/footer.php'; ?>
