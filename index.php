<?php
$pageTitle = 'Home';
require_once 'includes/header.php';

// Fetch featured printers
$featured = $conn->query("SELECT * FROM printers WHERE is_featured = 1 AND status = 'active' ORDER BY created_at DESC LIMIT 8");

// Fetch all active brands for the form
$brands = $conn->query("SELECT name FROM printer_brands ORDER BY name ASC");
$brandList = array();
if ($brands) {
    while ($b = $brands->fetch_assoc()) { $brandList[] = $b['name']; }
}

// Fetch stats
$totalRow = $conn->query("SELECT COUNT(*) as c FROM printers WHERE status='active'")->fetch_assoc();
$totalPrinters = $totalRow['c'];
?>

    <!-- Carousel Start -->
    <div class="header-carousel">
        <div id="carouselId" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">
            <ol class="carousel-indicators">
                <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active" aria-current="true"></li>
                <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
            </ol>
            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active">
                    <img src="img/carousel-2.jpg" class="img-fluid w-100" alt="Printer Shop"/>
                    <div class="carousel-caption">
                        <div class="container py-4">
                            <div class="row g-5">
                                <div class="col-lg-6 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s" style="animation-delay: 1s;">
                                    <div class="bg-secondary rounded p-5">
                                        <h4 class="text-white mb-4">ORDER YOUR PRINTER</h4>
                                        <form action="api/inquiry-submit.php" method="POST">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <select class="form-select" name="brand" required>
                                                        <option value="">Select Printer Brand</option>
                                                        <?php foreach($brandList as $br): ?>
                                                        <option value="<?php echo $br; ?>"><?php echo $br; ?></option>
                                                        <?php endforeach; ?>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <select class="form-select" name="printer_type">
                                                        <option value="">Printer Type</option>
                                                        <option value="Laser">Laser Printer</option>
                                                        <option value="InkJet">InkJet Printer</option>
                                                        <option value="InkTank">Ink Tank Printer</option>
                                                        <option value="Dot Matrix">Dot Matrix</option>
                                                        <option value="Any">Any Type</option>
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <select class="form-select" name="condition">
                                                        <option value="">Condition Preference</option>
                                                        <option value="New">New</option>
                                                        <option value="Used">Used</option>
                                                        <option value="Refurbished">Refurbished</option>
                                                        <option value="Any">Any Condition</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <input class="form-control" type="text" name="customer_name" placeholder="Your Name" required>
                                                </div>
                                                <div class="col-6">
                                                    <input class="form-control" type="text" name="customer_phone" placeholder="Phone Number" required>
                                                </div>
                                                <div class="col-12">
                                                    <input class="form-control" type="text" name="customer_city" placeholder="Your City">
                                                </div>
                                                <div class="col-12">
                                                    <textarea class="form-control" name="message" rows="2" placeholder="Any special requirements..."></textarea>
                                                </div>
                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-light w-100 py-2">Send Inquiry</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-lg-6 d-none d-lg-flex fadeInRight animated" data-animation="fadeInRight" data-delay="1s" style="animation-delay: 1s;">
                                    <div class="text-start">
                                        <h1 class="display-5 text-white">Quality Printers at Best Prices in Pakistan</h1>
                                        <p>New, Used & Refurbished — All Top Brands Available</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="img/carousel-1.jpg" class="img-fluid w-100" alt="Printer Solutions"/>
                    <div class="carousel-caption">
                        <div class="container py-4">
                            <div class="row g-5">
                                <div class="col-lg-6 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s" style="animation-delay: 1s;">
                                    <div class="bg-secondary rounded p-5">
                                        <h4 class="text-white mb-4">QUICK SEARCH</h4>
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <input type="text" class="form-control form-control-lg" id="heroSearch" placeholder="Search any printer... HP, Canon, Epson..." autocomplete="off">
                                            </div>
                                            <div class="col-12" id="heroSearchResults" style="display:none;max-height:250px;overflow-y:auto;background:#fff;border-radius:8px;"></div>
                                            <div class="col-12">
                                                <a href="printers.php" class="btn btn-light w-100 py-2">Browse All Printers</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 d-none d-lg-flex fadeInRight animated" data-animation="fadeInRight" data-delay="1s" style="animation-delay: 1s;">
                                    <div class="text-start">
                                        <h1 class="display-5 text-white">Expert Printer Repair & Maintenance Services</h1>
                                        <p>Genuine Parts • All Brands • Fast Turnaround</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Featured Printers Start -->
    <div class="container-fluid categories pb-5 pt-5">
        <div class="container pb-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize mb-3">Featured <span class="text-primary">Printers</span></h1>
                <p class="mb-0">Explore our handpicked selection of top-selling printers. Available in new, used, and refurbished conditions at the best prices in Pakistan.</p>
            </div>
            <div class="categories-carousel owl-carousel wow fadeInUp" data-wow-delay="0.1s">
                <?php while($printer = $featured->fetch_assoc()): ?>
                <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="<?php echo $printer['image_path'] ?: 'img/no-image.png'; ?>" class="img-fluid w-100 rounded-top" alt="<?php echo $printer['name']; ?>" style="height:220px;object-fit:contain;background:#f8f9fa;" onerror="this.onerror=null; this.src='img/no-image.png';">
                            <div class="position-absolute top-0 end-0 m-2">
                                <?php echo getConditionBadge($printer['condition_status']); ?>
                            </div>
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                            <h4><?php echo $printer['name']; ?></h4>
                            <div class="categories-review mb-3">
                                <div class="me-3"><small class="text-muted"><?php echo $printer['brand']; ?></small></div>
                            </div>
                            <?php if($printer['market_price'] > $printer['discounted_price']): ?>
                            <div class="mb-2">
                                <small class="text-decoration-line-through text-muted"><?php echo formatPrice($printer['market_price']); ?></small>
                            </div>
                            <?php endif; ?>
                            <div class="mb-3">
                                <h4 class="bg-white text-primary rounded-pill py-2 px-4 mb-0"><?php echo formatPrice($printer['discounted_price']); ?></h4>
                            </div>
                            <div class="row gy-2 gx-0 text-center mb-4">
                                <div class="col-4 border-end border-white">
                                    <i class="fa fa-print text-dark"></i> <span class="text-body ms-1"><?php echo $printer['printer_type']; ?></span>
                                </div>
                                <div class="col-4 border-end border-white">
                                    <i class="fa fa-wifi text-dark"></i> <span class="text-body ms-1"><?php $connParts = explode(',', $printer['connectivity']); echo $connParts[0]; ?></span>
                                </div>
                                <div class="col-4">
                                    <i class="fa fa-palette text-dark"></i> <span class="text-body ms-1"><?php echo $printer['color_type']; ?></span>
                                </div>
                                <div class="col-4 border-end border-white">
                                    <i class="fa fa-tachometer-alt text-dark"></i> <span class="text-body ms-1"><?php echo $printer['print_speed']; ?></span>
                                </div>
                                <div class="col-4 border-end border-white">
                                    <i class="fa fa-file text-dark"></i> <span class="text-body ms-1"><?php echo $printer['paper_size']; ?></span>
                                </div>
                                <div class="col-4">
                                    <i class="fa fa-copy text-dark"></i> <span class="text-body ms-1"><?php $funcParts = explode(',', $printer['functions']); echo $funcParts[0]; ?></span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="printer-detail.php?id=<?php echo $printer['id']; ?>" class="btn btn-outline-primary rounded-pill flex-fill py-2">View Detail</a>
                                <a href="order.php?id=<?php echo $printer['id']; ?>" class="btn btn-primary rounded-pill flex-fill py-2">Order Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="text-center mt-4">
                <a href="printers.php" class="btn btn-primary rounded-pill py-3 px-5">View All Printers <i class="fa fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
    <!-- Featured Printers End -->

    <!-- Features Start -->
    <div class="container-fluid feature py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize mb-3">Why Choose <span class="text-primary">Us</span></h1>
                <p class="mb-0">We offer premium quality products with unmatched service — making us the preferred choice for printer needs across Pakistan.</p>
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-xl-4">
                    <div class="row gy-4 gx-0">
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <span class="fa fa-trophy fa-2x"></span>
                                </div>
                                <div class="ms-4">
                                    <h5 class="mb-3">Quality Products</h5>
                                    <p class="mb-0">Every printer is thoroughly tested and quality checked before delivery. We stand behind every product we sell.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <span class="fa fa-tools fa-2x"></span>
                                </div>
                                <div class="ms-4">
                                    <h5 class="mb-3">Expert Repair Service</h5>
                                    <p class="mb-0">Our trained technicians can repair all major brands. Fast turnaround with genuine spare parts.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                    <img src="img/features-img.png" class="img-fluid w-100" style="object-fit: cover;" alt="Features">
                </div>
                <div class="col-xl-4">
                    <div class="row gy-4 gx-0">
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="feature-item justify-content-end">
                                <div class="text-end me-4">
                                    <h5 class="mb-3">Best Prices Guaranteed</h5>
                                    <p class="mb-0">Competitive prices on all new, used, and refurbished printers. We match any genuine market price.</p>
                                </div>
                                <div class="feature-icon">
                                    <span class="fa fa-tag fa-2x"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="feature-item justify-content-end">
                                <div class="text-end me-4">
                                    <h5 class="mb-3">Free Delivery in City</h5>
                                    <p class="mb-0">Free delivery for orders within city limits. Fast and safe nationwide shipping also available.</p>
                                </div>
                                <div class="feature-icon">
                                    <span class="fa fa-truck fa-2x"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->

    <!-- Fact Counter -->
    <div class="container-fluid counter bg-secondary py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto">
                            <i class="fas fa-thumbs-up fa-2x"></i>
                        </div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up"><?php echo isset($settings['happy_clients']) ? $settings['happy_clients'] : '1250'; ?></span>
                            <span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h4 class="text-white mb-0">Happy Clients</h4>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto">
                            <i class="fas fa-print fa-2x"></i>
                        </div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up"><?php echo isset($settings['printers_sold']) ? $settings['printers_sold'] : '3500'; ?></span>
                            <span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h4 class="text-white mb-0">Printers Sold</h4>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto">
                            <i class="fas fa-building fa-2x"></i>
                        </div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up"><?php echo isset($settings['brands_available']) ? $settings['brands_available'] : '12'; ?></span>
                            <span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h4 class="text-white mb-0">Brands Available</h4>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up"><?php echo isset($settings['years_experience']) ? $settings['years_experience'] : '8'; ?></span>
                            <span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h4 class="text-white mb-0">Years Experience</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Fact Counter -->

    <!-- Services Start -->
    <div class="container-fluid service py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize mb-3">Our <span class="text-primary">Services</span></h1>
                <p class="mb-0">From sales to service, we cover all your printing needs under one roof.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item p-4">
                        <div class="service-icon mb-4">
                            <i class="fa fa-print fa-2x"></i>
                        </div>
                        <h5 class="mb-3">New Printer Sales</h5>
                        <p class="mb-0">Brand new printers from HP, Canon, Epson, Brother and more. All with official warranty and best market prices.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item p-4">
                        <div class="service-icon mb-4">
                            <i class="fa fa-recycle fa-2x"></i>
                        </div>
                        <h5 class="mb-3">Refurbished Printers</h5>
                        <p class="mb-0">Quality refurbished printers at 40-60% less than new. Fully serviced, tested, and ready to use with warranty.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item p-4">
                        <div class="service-icon mb-4">
                            <i class="fa fa-tools fa-2x"></i>
                        </div>
                        <h5 class="mb-3">Repair & Maintenance</h5>
                        <p class="mb-0">Expert repair for all printer brands. Paper jam fixes, roller replacement, fuser repair, and complete overhaul.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item p-4">
                        <div class="service-icon mb-4">
                            <i class="fa fa-fill-drip fa-2x"></i>
                        </div>
                        <h5 class="mb-3">Toner & Ink Refill</h5>
                        <p class="mb-0">Original and compatible toner cartridges. Professional toner refill service at affordable rates.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item p-4">
                        <div class="service-icon mb-4">
                            <i class="fa fa-file-contract fa-2x"></i>
                        </div>
                        <h5 class="mb-3">AMC Contracts</h5>
                        <p class="mb-0">Annual Maintenance Contracts for offices. Regular servicing, priority support, and discounted parts.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item p-4">
                        <div class="service-icon mb-4">
                            <i class="fa fa-truck fa-2x"></i>
                        </div>
                        <h5 class="mb-3">Home & Office Delivery</h5>
                        <p class="mb-0">Free delivery within city. Secure nationwide shipping. Setup and installation service available on request.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->

    <!-- Steps Start -->
    <div class="container-fluid steps py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize text-white mb-3">How It <span class="text-primary">Works</span></h1>
                <p class="mb-0 text-white">Getting your printer is easy — just follow these simple steps.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="steps-item p-4 mb-4">
                        <h4>Browse & Search</h4>
                        <p class="mb-0">Browse our collection or use the search bar to find exactly the printer you need by brand, model, or type.</p>
                        <div class="setps-number">01.</div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="steps-item p-4 mb-4">
                        <h4>Place Your Order</h4>
                        <p class="mb-0">Click Order Now, fill in your details, and submit your order. We'll confirm availability and pricing within hours.</p>
                        <div class="setps-number">02.</div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="steps-item p-4 mb-4">
                        <h4>Get It Delivered</h4>
                        <p class="mb-0">We'll deliver your printer right to your doorstep. Free city delivery with nationwide shipping available.</p>
                        <div class="setps-number">03.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Steps End -->

    <!-- Banner Start -->
    <div class="container-fluid banner pb-5 wow zoomInDown" data-wow-delay="0.1s">
        <div class="container pb-5">
            <div class="banner-item rounded">
                <img src="img/banner-1.jpg" class="img-fluid rounded w-100" alt="">
                <div class="banner-content">
                    <h2 class="text-primary">Need a Printer?</h2>
                    <h1 class="text-white">Contact Us Today!</h1>
                    <p class="text-white">Don't hesitate — get expert advice and best prices.</p>
                    <div class="banner-btn">
                        <?php $waNum = preg_replace('/[^0-9]/', '', isset($settings['site_whatsapp']) ? $settings['site_whatsapp'] : ''); ?>
                        <a href="https://wa.me/<?php echo $waNum; ?>" target="_blank" class="btn btn-success rounded-pill py-3 px-4 px-md-5 me-2"><i class="fab fa-whatsapp me-2"></i>WhatsApp</a>
                        <a href="contact.php" class="btn btn-primary rounded-pill py-3 px-4 px-md-5 ms-2">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner End -->

    <!-- Hero Search Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function(){
        var heroInput = document.getElementById('heroSearch');
        if(heroInput) {
            var timer;
            heroInput.addEventListener('input', function(){
                var q = this.value.trim();
                clearTimeout(timer);
                if(q.length < 2){ document.getElementById('heroSearchResults').style.display='none'; return; }
                timer = setTimeout(function(){
                    fetch('api/search.php?q='+encodeURIComponent(q))
                    .then(r=>r.json()).then(function(data){
                        var box = document.getElementById('heroSearchResults');
                        var html = '';
                        if(data.length === 0){
                            html = '<div class="p-3 text-muted">No printers found</div>';
                        } else {
                            data.forEach(function(p){
                                html += '<a href="printer-detail.php?id='+p.id+'" class="d-flex align-items-center p-2 border-bottom text-decoration-none text-dark" style="gap:10px;">';
                                html += '<img src="'+p.image_path+'" style="width:40px;height:40px;object-fit:cover;border-radius:6px;" onerror="this.onerror=null; this.src=\'img/no-image.png\'">';
                                html += '<div><div class="fw-bold small">'+p.name+'</div>';
                                html += '<small class="text-muted">'+p.brand+' | Rs. '+Number(p.discounted_price).toLocaleString()+'</small></div>';
                                html += '</a>';
                            });
                        }
                        box.innerHTML = html;
                        box.style.display = 'block';
                    });
                }, 300);
            });
        }
    });
    </script>

<?php require_once 'includes/footer.php'; ?>
