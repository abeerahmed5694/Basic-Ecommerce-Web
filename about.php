<?php
$pageTitle = 'About Us';
require_once 'includes/header.php';
?>
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">About Us</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active text-primary">About</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid overflow-hidden about py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="about-item">
                        <div class="pb-5">
                            <h1 class="display-5 text-capitalize"><?php echo isset($settings['about_title']) ? $settings['about_title'] : $siteName; ?> <span class="text-primary">About</span></h1>
                            <p class="mb-0"><?php echo isset($settings['about_text']) ? $settings['about_text'] : ''; ?></p>
                        </div>
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="about-item-inner border p-4">
                                    <div class="about-icon mb-4">
                                        <i class="fas fa-eye fa-3x text-primary"></i>
                                    </div>
                                    <h5 class="mb-3">Our Vision</h5>
                                    <p class="mb-0"><?php echo isset($settings['about_vision']) ? $settings['about_vision'] : ''; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="about-item-inner border p-4">
                                    <div class="about-icon mb-4">
                                        <i class="fas fa-bullseye fa-3x text-primary"></i>
                                    </div>
                                    <h5 class="mb-3">Our Mission</h5>
                                    <p class="mb-0"><?php echo isset($settings['about_mission']) ? $settings['about_mission'] : ''; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="row g-4 mt-2">
                            <div class="col-lg-6">
                                <div class="text-center rounded bg-secondary p-4">
                                    <h1 class="display-6 text-white"><?php echo isset($settings['years_experience']) ? $settings['years_experience'] : '8'; ?></h1>
                                    <h5 class="text-light mb-0">Years Of Experience</h5>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="rounded">
                                    <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> All Major Printer Brands</p>
                                    <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Certified Repair Technicians</p>
                                    <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Genuine Spare Parts</p>
                                    <p class="mb-0"><i class="fa fa-check-circle text-primary me-1"></i> After-Sales Support</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                    <div class="about-img">
                        <div class="img-1">
                            <img src="img/about-img.jpg" class="img-fluid rounded h-100 w-100" alt="">
                        </div>
                        <div class="img-2">
                            <img src="img/about-img-1.jpg" class="img-fluid rounded w-100" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Counter -->
    <div class="container-fluid counter bg-secondary py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto"><i class="fas fa-thumbs-up fa-2x"></i></div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up"><?php echo isset($settings['happy_clients']) ? $settings['happy_clients'] : '1250'; ?></span><span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h4 class="text-white mb-0">Happy Clients</h4>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto"><i class="fas fa-print fa-2x"></i></div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up"><?php echo isset($settings['printers_sold']) ? $settings['printers_sold'] : '3500'; ?></span><span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h4 class="text-white mb-0">Printers Sold</h4>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto"><i class="fas fa-building fa-2x"></i></div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up"><?php echo isset($settings['brands_available']) ? $settings['brands_available'] : '12'; ?></span><span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h4 class="text-white mb-0">Brands Available</h4>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto"><i class="fas fa-clock fa-2x"></i></div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-2 fw-bold" data-toggle="counter-up"><?php echo isset($settings['years_experience']) ? $settings['years_experience'] : '8'; ?></span><span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h4 class="text-white mb-0">Years Experience</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require_once 'includes/footer.php'; ?>
