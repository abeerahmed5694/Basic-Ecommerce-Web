<?php
$pageTitle = 'Our Services';
require_once 'includes/header.php';
?>
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Services</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active text-primary">Services</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid service py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize mb-3"><?php echo $siteName; ?> <span class="text-primary">Services</span></h1>
                <p class="mb-0">We provide complete printer solutions — from buying new or refurbished printers to expert repairs 
                and maintenance services. All under one roof.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item p-4"><div class="service-icon mb-4"><i class="fa fa-print fa-2x"></i></div>
                        <h5 class="mb-3">New Printer Sales</h5>
                        <p class="mb-0">Brand new printers from HP, Canon, Epson, Brother, Ricoh and more. Official warranty, best prices in Pakistan market.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item p-4"><div class="service-icon mb-4"><i class="fa fa-recycle fa-2x"></i></div>
                        <h5 class="mb-3">Refurbished Printers</h5>
                        <p class="mb-0">Quality refurbished printers at 40-60% less than new price. Every unit is fully serviced, tested and comes with warranty.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item p-4"><div class="service-icon mb-4"><i class="fa fa-tools fa-2x"></i></div>
                        <h5 class="mb-3">Printer Repair</h5>
                        <p class="mb-0">Expert repair service for all brands. Paper jam, roller replacement, fuser repair, motherboard issues — we fix it all.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item p-4"><div class="service-icon mb-4"><i class="fa fa-fill-drip fa-2x"></i></div>
                        <h5 class="mb-3">Toner & Cartridge</h5>
                        <p class="mb-0">Original and compatible toner cartridges for all printer models. Professional refill service at affordable prices.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item p-4"><div class="service-icon mb-4"><i class="fa fa-file-contract fa-2x"></i></div>
                        <h5 class="mb-3">AMC Contracts</h5>
                        <p class="mb-0">Annual Maintenance Contracts for offices and businesses. Regular servicing, priority support, discounted spare parts.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item p-4"><div class="service-icon mb-4"><i class="fa fa-truck fa-2x"></i></div>
                        <h5 class="mb-3">Delivery & Setup</h5>
                        <p class="mb-0">Free delivery within city limits. Nationwide shipping available. Professional installation and network setup on request.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid steps py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize text-white mb-3">How It <span class="text-primary">Works</span></h1>
                <p class="mb-0 text-white">Simple 3-step process to get your printer or service done.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="steps-item p-4 mb-4"><h4>Browse & Select</h4><p class="mb-0">Search our collection of printers or describe what you need through our inquiry form.</p><div class="setps-number">01.</div></div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="steps-item p-4 mb-4"><h4>Place Order</h4><p class="mb-0">Fill in your details and submit your order. We confirm availability within hours.</p><div class="setps-number">02.</div></div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="steps-item p-4 mb-4"><h4>Get Delivered</h4><p class="mb-0">We deliver to your doorstep with free city delivery. COD payment available.</p><div class="setps-number">03.</div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid banner pb-5 wow zoomInDown" data-wow-delay="0.1s">
        <div class="container pb-5">
            <div class="banner-item rounded">
                <img src="img/banner-1.jpg" class="img-fluid rounded w-100" alt="">
                <div class="banner-content">
                    <h2 class="text-primary">Need Help?</h2>
                    <h1 class="text-white">Contact Us for Any Query</h1>
                    <p class="text-white">Our team is ready to assist you with any printer need.</p>
                    <div class="banner-btn">
                        <?php $waNum = preg_replace('/[^0-9]/', '', isset($settings['site_whatsapp']) ? $settings['site_whatsapp'] : ''); ?>
                        <a href="https://wa.me/<?php echo $waNum; ?>" target="_blank" class="btn btn-success rounded-pill py-3 px-4 px-md-5 me-2"><i class="fab fa-whatsapp me-2"></i>WhatsApp</a>
                        <a href="contact.php" class="btn btn-primary rounded-pill py-3 px-4 px-md-5 ms-2">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require_once 'includes/footer.php'; ?>
