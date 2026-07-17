<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['settings'] as $key => $value) {
        $clean_key = sanitize($conn, $key);
        $clean_value = sanitize($conn, $value);
        
        $conn->query("UPDATE site_settings SET setting_value = '$clean_value' WHERE setting_key = '$clean_key'");
        
        // If the setting key doesn't exist, insert it
        if ($conn->affected_rows === 0) {
            $check = $conn->query("SELECT id FROM site_settings WHERE setting_key = '$clean_key'");
            if ($check && $check->num_rows === 0) {
                $group = (strpos($clean_key, 'theme_') === 0) ? 'theme' : 'general';
                $conn->query("INSERT INTO site_settings (setting_key, setting_value, setting_group) VALUES ('$clean_key', '$clean_value', '$group')");
            }
        }
    }
    
    // Handle logo upload
    if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] == 0) {
        $upload = uploadImage($_FILES['site_logo'], 'settings');
        if ($upload['success']) {
            $logo_path = $upload['path'];
            $conn->query("UPDATE site_settings SET setting_value = '$logo_path' WHERE setting_key = 'site_logo'");
        } else {
            setFlash('danger', $upload['error']);
        }
    }

    setFlash('success', 'Settings updated successfully.');
    redirect('settings.php');
}

$settings = getSettings($conn);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Business Settings</h2>
</div>

<?php showFlash(); ?>

<form method="POST" enctype="multipart/form-data">
    <div class="row g-4">
        <!-- Site Basics -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0 fw-bold">General Information</h5></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Business Name</label>
                        <input type="text" name="settings[site_name]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['site_name']) ? $settings['site_name'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tagline</label>
                        <input type="text" name="settings[site_tagline]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['site_tagline']) ? $settings['site_tagline'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Business Logo</label>
                        <input type="file" name="site_logo" class="form-control mb-2">
                        <?php if(!empty($settings['site_logo'])): ?>
                            <div class="p-2 border rounded d-inline-block bg-light">
                                <img src="../<?php echo $settings['site_logo']; ?>" alt="Logo" style="max-height: 50px;">
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Support Email</label>
                        <input type="email" name="settings[site_email]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['site_email']) ? $settings['site_email'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Phone Number</label>
                        <input type="text" name="settings[site_phone]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['site_phone']) ? $settings['site_phone'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">WhatsApp Number</label>
                        <input type="text" name="settings[site_whatsapp]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['site_whatsapp']) ? $settings['site_whatsapp'] : ''); ?>">
                        <small class="text-muted">Format: +923001234567 (with country code, no spaces)</small>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Address</label>
                        <textarea name="settings[site_address]" class="form-control" rows="2"><?php echo htmlspecialchars(isset($settings['site_address']) ? $settings['site_address'] : ''); ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Settings -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0 fw-bold">About Us Content</h5></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">About Us Title</label>
                        <input type="text" name="settings[about_title]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['about_title']) ? $settings['about_title'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">About Us Text</label>
                        <textarea name="settings[about_text]" class="form-control" rows="3"><?php echo htmlspecialchars(isset($settings['about_text']) ? $settings['about_text'] : ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Our Vision</label>
                        <textarea name="settings[about_vision]" class="form-control" rows="2"><?php echo htmlspecialchars(isset($settings['about_vision']) ? $settings['about_vision'] : ''); ?></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Our Mission</label>
                        <textarea name="settings[about_mission]" class="form-control" rows="2"><?php echo htmlspecialchars(isset($settings['about_mission']) ? $settings['about_mission'] : ''); ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0 fw-bold">Stats & Counters</h5></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-bold">Years Experience</label>
                            <input type="text" name="settings[years_experience]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['years_experience']) ? $settings['years_experience'] : ''); ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold">Happy Clients</label>
                            <input type="text" name="settings[happy_clients]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['happy_clients']) ? $settings['happy_clients'] : ''); ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold">Printers Sold</label>
                            <input type="text" name="settings[printers_sold]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['printers_sold']) ? $settings['printers_sold'] : ''); ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold">Brands Available</label>
                            <input type="text" name="settings[brands_available]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['brands_available']) ? $settings['brands_available'] : ''); ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Links -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0 fw-bold">Social Media Profiles</h5></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fab fa-facebook me-2 text-primary"></i> Facebook URL</label>
                        <input type="text" name="settings[facebook_url]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['facebook_url']) ? $settings['facebook_url'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fab fa-twitter me-2 text-info"></i> Twitter URL</label>
                        <input type="text" name="settings[twitter_url]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['twitter_url']) ? $settings['twitter_url'] : ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fab fa-instagram me-2 text-danger"></i> Instagram URL</label>
                        <input type="text" name="settings[instagram_url]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['instagram_url']) ? $settings['instagram_url'] : ''); ?>">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold"><i class="fab fa-linkedin me-2 text-primary"></i> LinkedIn URL</label>
                        <input type="text" name="settings[linkedin_url]" class="form-control" value="<?php echo htmlspecialchars(isset($settings['linkedin_url']) ? $settings['linkedin_url'] : ''); ?>">
                    </div>
                </div>
            </div>
        </div>
        <!-- Theme & Styling Settings -->
        <div class="col-lg-12">
            <div class="card h-100 border-primary">
                <div class="card-header bg-primary text-white"><h5 class="mb-0 fw-bold"><i class="fas fa-palette me-2"></i>Theme & Styling Settings</h5></div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Primary Color</label>
                            <div class="d-flex align-items-center">
                                <input type="color" name="settings[theme_primary]" class="form-control form-control-color me-2" value="<?php echo htmlspecialchars(isset($settings['theme_primary']) ? $settings['theme_primary'] : '#f7931e'); ?>" title="Choose your primary color">
                                <small class="text-muted">Main buttons, accents</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Secondary Color</label>
                            <div class="d-flex align-items-center">
                                <input type="color" name="settings[theme_secondary]" class="form-control form-control-color me-2" value="<?php echo htmlspecialchars(isset($settings['theme_secondary']) ? $settings['theme_secondary'] : '#1f2e4e'); ?>" title="Choose your secondary color">
                                <small class="text-muted">Headers, secondary buttons</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Tertiary / Link Color</label>
                            <div class="d-flex align-items-center">
                                <input type="color" name="settings[theme_tertiary]" class="form-control form-control-color me-2" value="<?php echo htmlspecialchars(isset($settings['theme_tertiary']) ? $settings['theme_tertiary'] : '#000c21'); ?>" title="Choose your tertiary color">
                                <small class="text-muted">Links, footer backgrounds</small>
                            </div>
                        </div>
                        <div class="col-md-6 mt-4">
                            <label class="form-label fw-bold">Heading Font</label>
                            <select name="settings[theme_font_heading]" class="form-select">
                                <?php $hf = isset($settings['theme_font_heading']) ? $settings['theme_font_heading'] : 'Public Sans'; ?>
                                <option value="Public Sans" <?php echo $hf == 'Public Sans' ? 'selected' : ''; ?>>Public Sans (Default)</option>
                                <option value="Inter" <?php echo $hf == 'Inter' ? 'selected' : ''; ?>>Inter</option>
                                <option value="Roboto" <?php echo $hf == 'Roboto' ? 'selected' : ''; ?>>Roboto</option>
                                <option value="Poppins" <?php echo $hf == 'Poppins' ? 'selected' : ''; ?>>Poppins</option>
                                <option value="Outfit" <?php echo $hf == 'Outfit' ? 'selected' : ''; ?>>Outfit</option>
                            </select>
                        </div>
                        <div class="col-md-6 mt-4">
                            <label class="form-label fw-bold">Paragraph/Body Font</label>
                            <select name="settings[theme_font_body]" class="form-select">
                                <?php $bf = isset($settings['theme_font_body']) ? $settings['theme_font_body'] : 'Public Sans'; ?>
                                <option value="Public Sans" <?php echo $bf == 'Public Sans' ? 'selected' : ''; ?>>Public Sans (Default)</option>
                                <option value="Inter" <?php echo $bf == 'Inter' ? 'selected' : ''; ?>>Inter</option>
                                <option value="Roboto" <?php echo $bf == 'Roboto' ? 'selected' : ''; ?>>Roboto</option>
                                <option value="Open Sans" <?php echo $bf == 'Open Sans' ? 'selected' : ''; ?>>Open Sans</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 text-center pb-5">
            <button type="submit" class="btn btn-primary btn-lg px-5 shadow rounded-pill">
                <i class="fas fa-save me-2"></i> Save All Settings
            </button>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
