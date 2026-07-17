    <!-- Footer Start -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <div class="footer-item">
                            <h4 class="text-white mb-4">About Us</h4>
                            <p class="mb-3"><?php echo isset($settings['about_text']) ? $settings['about_text'] : 'Your trusted printer partner in Pakistan.'; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="text-white mb-4">Quick Links</h4>
                        <a href="index.php"><i class="fas fa-angle-right me-2"></i> Home</a>
                        <a href="printers.php"><i class="fas fa-angle-right me-2"></i> Printers</a>
                        <a href="about.php"><i class="fas fa-angle-right me-2"></i> About Us</a>
                        <a href="service.php"><i class="fas fa-angle-right me-2"></i> Services</a>
                        <a href="contact.php"><i class="fas fa-angle-right me-2"></i> Contact Us</a>
                        <a href="order.php"><i class="fas fa-angle-right me-2"></i> Place Order</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="text-white mb-4">Business Hours</h4>
                        <div class="mb-3">
                            <h6 class="text-muted mb-0">Monday - Friday:</h6>
                            <p class="text-white mb-0"><?php echo isset($settings['business_hours_weekday']) ? $settings['business_hours_weekday'] : '10:00 AM - 8:00 PM'; ?></p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted mb-0">Saturday:</h6>
                            <p class="text-white mb-0"><?php echo isset($settings['business_hours_saturday']) ? $settings['business_hours_saturday'] : '10:00 AM - 6:00 PM'; ?></p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted mb-0">Sunday:</h6>
                            <p class="text-white mb-0"><?php echo isset($settings['business_hours_sunday']) ? $settings['business_hours_sunday'] : 'Closed'; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="text-white mb-4">Contact Info</h4>
                        <a href="contact.php#google-map-section"><i class="fa fa-map-marker-alt me-2"></i> <?php echo isset($settings['site_address']) ? $settings['site_address'] : ''; ?></a>
                        <a href="mailto:<?php echo isset($settings['site_email']) ? $settings['site_email'] : ''; ?>"><i class="fas fa-envelope me-2"></i> <?php echo isset($settings['site_email']) ? $settings['site_email'] : ''; ?></a>
                        <a href="tel:<?php echo isset($settings['site_phone']) ? $settings['site_phone'] : ''; ?>"><i class="fas fa-phone me-2"></i> <?php echo isset($settings['site_phone']) ? $settings['site_phone'] : ''; ?></a>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', isset($settings['site_whatsapp']) ? $settings['site_whatsapp'] : ''); ?>" class="mb-3"><i class="fab fa-whatsapp me-2"></i> WhatsApp</a>
                        <div class="d-flex">
                            <a class="btn btn-secondary btn-md-square rounded-circle me-3" href="<?php echo isset($settings['facebook_url']) ? $settings['facebook_url'] : '#'; ?>"><i class="fab fa-facebook-f text-white"></i></a>
                            <a class="btn btn-secondary btn-md-square rounded-circle me-3" href="<?php echo isset($settings['twitter_url']) ? $settings['twitter_url'] : '#'; ?>"><i class="fab fa-twitter text-white"></i></a>
                            <a class="btn btn-secondary btn-md-square rounded-circle me-3" href="<?php echo isset($settings['instagram_url']) ? $settings['instagram_url'] : '#'; ?>"><i class="fab fa-instagram text-white"></i></a>
                            <a class="btn btn-secondary btn-md-square rounded-circle me-0" href="<?php echo isset($settings['linkedin_url']) ? $settings['linkedin_url'] : '#'; ?>"><i class="fab fa-linkedin-in text-white"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center text-md-start mb-md-0">
                    <span class="text-body"><a href="index.php" class="border-bottom text-white"><i class="fas fa-copyright text-light me-2"></i><?php echo $siteName; ?></a>, All rights reserved.</span>
                </div>
                <div class="col-md-6 text-center text-md-end text-body">
                    <?php echo $siteName; ?> &copy; <?php echo date('Y'); ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-secondary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- WhatsApp Float Button -->
    <?php $waNum = preg_replace('/[^0-9]/', '', isset($settings['site_whatsapp']) ? $settings['site_whatsapp'] : ''); if ($waNum): ?>
    <a href="https://wa.me/<?php echo $waNum; ?>?text=Hi%20I%20am%20interested%20in%20your%20printers" target="_blank" class="btn btn-success rounded-circle position-fixed shadow" style="bottom:90px;right:28px;width:55px;height:55px;display:flex;align-items:center;justify-content:center;z-index:999;font-size:28px;">
        <i class="fab fa-whatsapp"></i>
    </a>
    <?php endif; ?>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <!-- Live Search Script -->
    <script>
    $(document).ready(function(){
        var searchTimer;
        $('#liveSearch').on('input', function(){
            var q = $(this).val().trim();
            clearTimeout(searchTimer);
            if(q.length < 2){ $('#searchResults').hide(); return; }
            searchTimer = setTimeout(function(){
                $.get('api/search.php', {q: q}, function(data){
                    var html = '';
                    if(data.length === 0){
                        html = '<div class="p-3 text-muted">No printers found</div>';
                    } else {
                        data.forEach(function(p){
                            html += '<a href="printer-detail.php?id='+p.id+'" class="d-flex align-items-center p-2 border-bottom text-decoration-none text-dark search-result-item" style="gap:10px;">';
                            html += '<img src="'+p.image_path+'" style="width:45px;height:45px;object-fit:cover;border-radius:6px;" onerror="this.onerror=null; this.src=\'img/no-image.png\'">';
                            html += '<div><div class="fw-bold small">'+p.name+'</div>';
                            html += '<small class="text-muted">'+p.brand+' | '+p.condition_status+' | Rs. '+Number(p.discounted_price).toLocaleString()+'</small></div>';
                            html += '</a>';
                        });
                    }
                    $('#searchResults').html(html).show();
                }, 'json');
            }, 300);
        });

        $(document).on('click', function(e){
            if(!$(e.target).closest('#searchWrapper').length) $('#searchResults').hide();
        });
    });
    </script>

</body>
</html>
