<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
$settings = getSettings($conn);
$siteName = isset($settings['site_name']) ? $settings['site_name'] : 'TabLink Solutions';
$sitePhone = isset($settings['site_phone']) ? $settings['site_phone'] : '+92 300 1234567';
$siteEmail = isset($settings['site_email']) ? $settings['site_email'] : 'info@tablinksolutions.com';
$siteAddress = isset($settings['site_address']) ? $settings['site_address'] : '';
$siteLogo = isset($settings['site_logo']) ? $settings['site_logo'] : '';
$facebookUrl = isset($settings['facebook_url']) ? $settings['facebook_url'] : '#';
$twitterUrl = isset($settings['twitter_url']) ? $settings['twitter_url'] : '#';
$instagramUrl = isset($settings['instagram_url']) ? $settings['instagram_url'] : '#';
$linkedinUrl = isset($settings['linkedin_url']) ? $settings['linkedin_url'] : '#';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo $siteName; ?> - <?php echo isset($pageTitle) ? $pageTitle : 'Printers & Solutions'; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="printers, HP, Canon, Epson, Brother, printer shop, Pakistan, Lahore" name="keywords">
    <meta content="<?php echo $siteName; ?> - Buy new, used & refurbished printers. Expert repair services." name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Dynamic Theme Styling -->
    <?php
    $themePrimary = isset($settings['theme_primary']) && !empty($settings['theme_primary']) ? $settings['theme_primary'] : '#f7931e';
    $themeSecondary = isset($settings['theme_secondary']) && !empty($settings['theme_secondary']) ? $settings['theme_secondary'] : '#1f2e4e';
    $themeTertiary = isset($settings['theme_tertiary']) && !empty($settings['theme_tertiary']) ? $settings['theme_tertiary'] : '#000c21';
    
    $fontHeading = isset($settings['theme_font_heading']) && !empty($settings['theme_font_heading']) ? $settings['theme_font_heading'] : 'Public Sans';
    $fontBody = isset($settings['theme_font_body']) && !empty($settings['theme_font_body']) ? $settings['theme_font_body'] : 'Public Sans';

    // Collect google fonts to load
    $fontsToLoad = array();
    if ($fontHeading !== 'Public Sans') $fontsToLoad[] = 'family=' . urlencode($fontHeading) . ':wght@400;600;700';
    if ($fontBody !== 'Public Sans') $fontsToLoad[] = 'family=' . urlencode($fontBody) . ':wght@400;600;700';
    $fontsToLoad = array_unique($fontsToLoad);

    if (!empty($fontsToLoad)):
        $fontUrl = 'https://fonts.googleapis.com/css2?' . implode('&', $fontsToLoad) . '&display=swap';
    ?>
        <link href="<?php echo $fontUrl; ?>" rel="stylesheet">
    <?php endif; ?>

    <style>
        :root {
            --bs-primary: <?php echo $themePrimary; ?>;
            --bs-secondary: <?php echo $themeSecondary; ?>;
            --bs-tertiary: <?php echo $themeTertiary; ?>;
        }
        
        body {
            font-family: '<?php echo $fontBody; ?>', sans-serif !important;
        }

        /* Essential for ensuring icons don't break when custom fonts are applied */
        .fa, .fas, .fab, .far, [class^="bi-"], [class*=" bi-"] {
            font-family: "Font Awesome 5 Free", "Font Awesome 5 Brands", "bootstrap-icons" !important;
            font-weight: 900;
        }

        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: '<?php echo $fontHeading; ?>', sans-serif !important;
            font-weight: 700;
        }

        /* Professional color overrides */
        .text-primary { color: var(--bs-primary) !important; }
        .bg-primary { background-color: var(--bs-primary) !important; }
        .text-secondary { color: var(--bs-secondary) !important; }
        .bg-secondary { background-color: var(--bs-secondary) !important; }
        
        .btn-primary { 
            background-color: var(--bs-primary) !important; 
            border-color: var(--bs-primary) !important; 
            color: #ffffff !important;
            font-weight: 600;
        }
        .btn-primary:hover { 
            background-color: var(--bs-tertiary) !important; 
            border-color: var(--bs-tertiary) !important; 
            color: #ffffff !important;
        }

        .footer { background-color: var(--bs-tertiary) !important; }
        
        a { color: var(--bs-primary); text-decoration: none; transition: 0.3s; }
        a:hover { color: var(--bs-secondary); }
        
        /* Topbar - Professional Look */
        .topbar {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .topbar a.text-light { 
            color: rgba(255,255,255,0.85) !important; 
            font-size: 14px;
            font-weight: 500;
        }
        .topbar a.text-light:hover { 
            color: var(--bs-primary) !important; 
        }
        .topbar i.text-primary {
            color: var(--bs-primary) !important;
            font-size: 15px;
        }

        /* Navbar Toggler Fix */
        .navbar-toggler {
            padding: 5px 10px;
            border: 2px solid var(--bs-primary) !important;
            border-radius: 8px;
        }
        .navbar-toggler:focus {
            box-shadow: none;
        }
    </style>
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="container-fluid topbar bg-secondary d-none d-xl-block w-100">
        <div class="container">
            <div class="row gx-0 align-items-center" style="height: 45px;">
                <div class="col-lg-6 text-center text-lg-start mb-lg-0">
                    <div class="d-flex flex-wrap">
                        <a href="contact.php#google-map-section" class="text-light me-4"><i class="fas fa-map-marker-alt text-primary me-2"></i><?php echo $siteAddress; ?></a>
                        <a href="tel:<?php echo $sitePhone; ?>" class="text-light me-4"><i class="fas fa-phone-alt text-primary me-2"></i><?php echo $sitePhone; ?></a>
                        <!-- <a href="mailto:<?php echo $siteEmail; ?>" class="text-light me-0"><i class="fas fa-envelope text-primary me-2"></i><?php echo $siteEmail; ?></a> -->
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <a href="<?php echo $facebookUrl; ?>" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo $twitterUrl; ?>" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-twitter"></i></a>
                        <a href="<?php echo $instagramUrl; ?>" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo $linkedinUrl; ?>" class="btn btn-light btn-sm-square rounded-circle me-0"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar sticky-top px-0 px-lg-4 py-2 py-lg-0">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a href="index.php" class="navbar-brand p-0 d-flex align-items-center">
                    <?php if (!empty($siteLogo) && file_exists($siteLogo)): ?>
                        <img src="<?php echo $siteLogo; ?>" alt="<?php echo $siteName; ?>" class="brand-logo">
                    <?php else: ?>
                        <i class="fas fa-print me-2 text-primary" style="font-size:1.8rem;"></i>
                    <?php endif; ?>
                    <h2 class="brand-name mb-0 ms-2 text-primary"><?php echo $siteName; ?></h2>
                </a>
                <button class="navbar-toggler border-primary" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <i class="fas fa-bars text-primary"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav mx-auto py-0">
                        <a href="index.php" class="nav-item nav-link <?php echo $currentPage == 'index' ? 'active' : ''; ?>">Home</a>
                        <a href="printers.php" class="nav-item nav-link <?php echo $currentPage == 'printers' ? 'active' : ''; ?>">Printers</a>
                        <a href="about.php" class="nav-item nav-link <?php echo $currentPage == 'about' ? 'active' : ''; ?>">About</a>
                        <a href="service.php" class="nav-item nav-link <?php echo $currentPage == 'service' ? 'active' : ''; ?>">Services</a>
                        <a href="contact.php" class="nav-item nav-link <?php echo $currentPage == 'contact' ? 'active' : ''; ?>">Contact</a>
                    </div>
                    <!-- Search Bar -->
                    <div class="position-relative me-3" id="searchWrapper" style="min-width: 220px;">
                        <input type="text" class="form-control rounded-pill" id="liveSearch" placeholder="Search printers..." autocomplete="off">
                        <div id="searchResults" class="position-absolute bg-white shadow rounded w-100 mt-1" style="z-index:9999;display:none;max-height:350px;overflow-y:auto;"></div>
                    </div>
                    <a href="printers.php" class="btn btn-primary rounded-pill py-2 px-4">Shop Now</a>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar & Hero End -->
