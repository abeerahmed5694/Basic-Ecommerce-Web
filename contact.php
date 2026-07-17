<?php
$pageTitle = 'Contact Us';
require_once 'includes/header.php';
?>

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Contact Us</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active text-primary">Contact</li>
            </ol>
        </div>
    </div>
    <!-- Header End -->

    <!-- Contact Start -->
    <div class="container-fluid contact py-5">
        <div class="container py-5">
            <?php showFlash(); ?>
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize text-primary mb-3">Get In Touch</h1>
                <p class="mb-0">Have a question about our printers or services? Send us a message and we'll get back to you as soon as possible.</p>
            </div>
            <div class="row g-5">
                <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="row g-5">
                        <div class="col-md-6 col-lg-6 col-xl-3">
                            <div class="contact-add-item p-4">
                                <div class="contact-icon mb-4">
                                    <i class="fas fa-map-marker-alt fa-2x"></i>
                                </div>
                                <div>
                                    <h4>Address</h4>
                                    <p class="mb-0"><?php echo isset($settings['site_address']) ? $settings['site_address'] : ''; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="contact-add-item p-4">
                                <div class="contact-icon mb-4">
                                    <i class="fas fa-envelope fa-2x"></i>
                                </div>
                                <div>
                                    <h4>Email Us</h4>
                                    <p class="mb-0"><?php echo isset($settings['site_email']) ? $settings['site_email'] : ''; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.5s">
                            <div class="contact-add-item p-4">
                                <div class="contact-icon mb-4">
                                    <i class="fa fa-phone-alt fa-2x"></i>
                                </div>
                                <div>
                                    <h4>Call Us</h4>
                                    <p class="mb-0"><?php echo isset($settings['site_phone']) ? $settings['site_phone'] : ''; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.7s">
                            <div class="contact-add-item p-4">
                                <div class="contact-icon mb-4">
                                    <i class="fab fa-whatsapp fa-2x"></i>
                                </div>
                                <div>
                                    <h4>WhatsApp</h4>
                                    <p class="mb-0"><?php echo isset($settings['site_whatsapp']) ? $settings['site_whatsapp'] : ''; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="bg-secondary p-5 rounded">
                        <h4 class="text-primary mb-4">Send Your Message</h4>
                        <form action="api/contact-submit.php" method="POST">
                            <div class="row g-4">
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                                        <label for="name">Your Name *</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Your Email">
                                        <label for="email">Your Email</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone" required>
                                        <label for="phone">Phone Number *</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject">
                                        <label for="subject">Subject</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" placeholder="Leave a message here" id="message" name="message" style="height: 160px" required></textarea>
                                        <label for="message">Message *</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-light w-100 py-3">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-xl-1 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="d-flex flex-xl-column align-items-center justify-content-center">
                        <a class="btn btn-xl-square btn-light rounded-circle mb-0 mb-xl-4 me-4 me-xl-0" href="<?php echo isset($settings['facebook_url']) ? $settings['facebook_url'] : '#'; ?>"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-xl-square btn-light rounded-circle mb-0 mb-xl-4 me-4 me-xl-0" href="<?php echo isset($settings['twitter_url']) ? $settings['twitter_url'] : '#'; ?>"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-xl-square btn-light rounded-circle mb-0 mb-xl-4 me-4 me-xl-0" href="<?php echo isset($settings['instagram_url']) ? $settings['instagram_url'] : '#'; ?>"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-xl-square btn-light rounded-circle mb-0 mb-xl-0 me-0 me-xl-0" href="<?php echo isset($settings['linkedin_url']) ? $settings['linkedin_url'] : '#'; ?>"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-12 col-xl-5 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="p-5 bg-light rounded">
                        <div class="bg-white rounded p-4 mb-4">
                            <h4 class="mb-3">Business Hours</h4>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-dark">Monday - Friday:</span>
                                <span><?php echo isset($settings['business_hours_weekday']) ? $settings['business_hours_weekday'] : ''; ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-dark">Saturday:</span>
                                <span><?php echo isset($settings['business_hours_saturday']) ? $settings['business_hours_saturday'] : ''; ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-dark">Sunday:</span>
                                <span><?php echo isset($settings['business_hours_sunday']) ? $settings['business_hours_sunday'] : ''; ?></span>
                            </div>
                        </div>
                        <div class="bg-white rounded p-4 mb-0">
                            <h4 class="mb-3">Quick Contact</h4>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fa fa-phone-alt text-primary me-3"></i>
                                <a href="tel:<?php echo isset($settings['site_phone']) ? $settings['site_phone'] : ''; ?>" class="text-dark"><?php echo isset($settings['site_phone']) ? $settings['site_phone'] : ''; ?></a>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fa fa-envelope text-primary me-3"></i>
                                <a href="mailto:<?php echo isset($settings['site_email']) ? $settings['site_email'] : ''; ?>" class="text-dark"><?php echo isset($settings['site_email']) ? $settings['site_email'] : ''; ?></a>
                            </div>
                            <div class="d-flex align-items-center">
                                <?php $waNum = preg_replace('/[^0-9]/', '', isset($settings['site_whatsapp']) ? $settings['site_whatsapp'] : ''); ?>
                                <i class="fab fa-whatsapp text-success me-3"></i>
                                <a href="https://wa.me/<?php echo $waNum; ?>" target="_blank" class="text-dark">Chat on WhatsApp</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 mt-5 wow fadeInUp" data-wow-delay="0.1s" id="google-map-section">
                    <div class="rounded overflow-hidden">
                        <iframe class="w-100" 
                            style="height: 450px;" 
                            src="https://maps.google.com/maps?q=<?php echo urlencode(isset($settings['site_address']) ? $settings['site_address'] : ''); ?>&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                            frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->

<?php require_once 'includes/footer.php'; ?>
