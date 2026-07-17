-- TabLink Solutions Database
-- Run this SQL in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS tablink_db CHARACTER SET utf8 
COLLATE utf8_general_ci;
USE tablink_db;

-- Printers Table
CREATE TABLE IF NOT EXISTS printers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    model_number VARCHAR(100) DEFAULT '',
    printer_type VARCHAR(50) NOT NULL DEFAULT 'Laser',
    color_type VARCHAR(50) NOT NULL DEFAULT 'Black & White',
    condition_status VARCHAR(50) NOT NULL DEFAULT 'New',
    print_speed VARCHAR(50) DEFAULT '',
    paper_size VARCHAR(50) DEFAULT 'A4',
    connectivity VARCHAR(100) DEFAULT 'USB',
    functions VARCHAR(100) DEFAULT 'Print',
    market_price DECIMAL(10,2) DEFAULT 0.00,
    original_price DECIMAL(10,2) DEFAULT 0.00,
    discounted_price DECIMAL(10,2) DEFAULT 0.00,
    description TEXT,
    image_path VARCHAR(255) DEFAULT '',
    is_featured TINYINT(1) DEFAULT 0,
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    printer_id INT DEFAULT 0,
    printer_name VARCHAR(255) DEFAULT '',
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) DEFAULT '',
    customer_phone VARCHAR(50) NOT NULL,
    customer_city VARCHAR(100) DEFAULT '',
    customer_address TEXT,
    quantity INT DEFAULT 1,
    message TEXT,
    order_status VARCHAR(20) DEFAULT 'pending',
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Contacts Table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) DEFAULT '',
    phone VARCHAR(50) DEFAULT '',
    subject VARCHAR(255) DEFAULT '',
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Site Settings Table
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL,
    setting_value TEXT,
    setting_group VARCHAR(50) DEFAULT 'general'
) ENGINE=InnoDB;

-- Insert Default Admin (password: admin123 with custom suffix)
INSERT INTO admin_users (username, password, full_name) VALUES
('admin', 'admin123_tls_secure', 'Administrator');

-- Insert Default Site Settings
INSERT INTO site_settings (setting_key, setting_value, setting_group) VALUES
('site_name', 'TabLink Solutions', 'general'),
('site_tagline', 'Your Trusted Printer Partner', 'general'),
('site_email', 'info@tablinksolutions.com', 'general'),
('site_phone', '+92 300 1234567', 'general'),
('site_whatsapp', '+923001234567', 'general'),
('site_address', 'Shop#12, Hafeez Center, Lahore, Pakistan', 'general'),
('site_logo', '', 'general'),
('site_favicon', '', 'general'),
('facebook_url', '#', 'social'),
('twitter_url', '#', 'social'),
('instagram_url', '#', 'social'),
('linkedin_url', '#', 'social'),
('about_title', 'TabLink Solutions', 'content'),
('about_text', 'TabLink Solutions is a leading printer shop in Pakistan, offering new, used, and refurbished printers from top brands like HP, Canon, Epson, Brother, and more. We provide quality products at affordable prices with expert technical support and reliable after-sales service.', 'content'),
('about_vision', 'To become Pakistan''s most trusted one-stop shop for all printing needs — from sales and service to supplies and support.', 'content'),
('about_mission', 'To deliver quality printer products and services at competitive prices while ensuring customer satisfaction through expert support and genuine parts.', 'content'),
('years_experience', '8', 'content'),
('happy_clients', '1250', 'content'),
('printers_sold', '3500', 'content'),
('brands_available', '12', 'content'),
('business_hours_weekday', '10:00 AM - 8:00 PM', 'general'),
('business_hours_saturday', '10:00 AM - 6:00 PM', 'general'),
('business_hours_sunday', 'Closed', 'general'),
('password_salt', '_tls_secure', 'security');

-- Insert Sample Printers
INSERT INTO printers (name, brand, model_number, printer_type, color_type, condition_status, print_speed, paper_size, connectivity, functions, market_price, original_price, discounted_price, description, image_path, is_featured, status) VALUES
('HP LaserJet Pro MFP M236sdw', 'HP', 'M236sdw', 'Laser', 'Black & White', 'New', '29 ppm', 'A4', 'USB, WiFi, Ethernet', 'Print, Scan, Copy', 85000.00, 78000.00, 72000.00, 'The HP LaserJet Pro MFP M236sdw delivers fast, reliable printing with wireless connectivity. Features auto duplex printing, flatbed scanning, and mobile print support. Ideal for small offices and home use in Pakistan.', 'uploads/printers/hp-laserjet-m236sdw.jpg', 1, 'active'),
('HP LaserJet Pro M404dn', 'HP', 'M404dn', 'Laser', 'Black & White', 'New', '38 ppm', 'A4', 'USB, Ethernet', 'Print', 95000.00, 88000.00, 82000.00, 'High-speed mono laser printer with automatic duplex and network ready. Built for heavy-duty office printing with up to 80,000 pages monthly duty cycle.', 'uploads/printers/hp-laserjet-m404dn.jpg', 1, 'active'),
('HP LaserJet 1020', 'HP', '1020', 'Laser', 'Black & White', 'Refurbished', '14 ppm', 'A4', 'USB', 'Print', 25000.00, 18000.00, 15000.00, 'The legendary HP LaserJet 1020 — compact, reliable, and budget-friendly. Refurbished to excellent condition with new drum and toner. Perfect for basic home and office printing.', 'uploads/printers/hp-laserjet-1020.jpg', 1, 'active'),
('HP LaserJet 1022', 'HP', '1022', 'Laser', 'Black & White', 'Refurbished', '18 ppm', 'A4', 'USB', 'Print', 28000.00, 20000.00, 17000.00, 'Reliable refurbished HP LaserJet 1022 with faster speed than 1020. Compact design, quiet operation. Fully serviced with new cartridge included.', 'uploads/printers/hp-laserjet-1022.jpg', 0, 'active'),
('HP LaserJet Pro MFP M428fdw', 'HP', 'M428fdw', 'Laser', 'Black & White', 'New', '38 ppm', 'A4', 'USB, WiFi, Ethernet', 'Print, Scan, Copy, Fax', 145000.00, 135000.00, 125000.00, 'Premium multifunction laser printer with fax. Auto duplex, ADF, touchscreen, WiFi Direct. Best choice for busy offices in Pakistan.', 'uploads/printers/hp-laserjet-m428fdw.jpg', 1, 'active'),
('Epson EcoTank L3250', 'Epson', 'L3250', 'InkTank', 'Color', 'New', '33 ppm', 'A4', 'USB, WiFi', 'Print, Scan, Copy', 72000.00, 65000.00, 59000.00, 'Epson EcoTank L3250 with built-in ink tank system. Ultra-low cost color printing with WiFi. Includes enough ink to print up to 4,500 pages black and 7,500 pages color.', 'uploads/printers/epson-l3250.jpg', 1, 'active'),
('Epson EcoTank L3210', 'Epson', 'L3210', 'InkTank', 'Color', 'New', '33 ppm', 'A4', 'USB', 'Print, Scan, Copy', 58000.00, 52000.00, 48000.00, 'Budget-friendly ink tank color printer. USB only but delivers same high-quality prints as L3250. Perfect for students and home users.', 'uploads/printers/epson-l3210.jpg', 0, 'active'),
('Canon PIXMA G3010', 'Canon', 'G3010', 'InkTank', 'Color', 'New', '8.8 ipm', 'A4', 'USB, WiFi', 'Print, Scan, Copy', 65000.00, 58000.00, 52000.00, 'Canon PIXMA G3010 MegaTank printer with wireless. High-volume color printing at extremely low cost per page. Ideal for home and small office use.', 'uploads/printers/canon-g3010.jpg', 1, 'active'),
('Canon PIXMA G2010', 'Canon', 'G2010', 'InkTank', 'Color', 'New', '8.8 ipm', 'A4', 'USB', 'Print, Scan, Copy', 52000.00, 46000.00, 42000.00, 'Affordable Canon ink tank multifunction printer. USB connectivity, compact design. Great for budget-conscious users who need color printing.', 'uploads/printers/canon-g2010.jpg', 0, 'active'),
('Brother DCP-L2540DW', 'Brother', 'DCP-L2540DW', 'Laser', 'Black & White', 'New', '30 ppm', 'A4', 'USB, WiFi, Ethernet', 'Print, Scan, Copy', 78000.00, 72000.00, 65000.00, 'Brother DCP-L2540DW wireless mono laser multifunction printer. Auto duplex, ADF, and mobile printing support. Very popular in Pakistani offices.', 'uploads/printers/brother-dcp-l2540dw.jpg', 1, 'active'),
('Brother HL-L2365DW', 'Brother', 'HL-L2365DW', 'Laser', 'Black & White', 'New', '30 ppm', 'A4', 'USB, WiFi', 'Print', 55000.00, 49000.00, 44000.00, 'Fast mono laser printer from Brother with wireless and auto duplex. Quiet mode for office environment. High yield toner available for lower cost per page.', 'uploads/printers/brother-hl-l2365dw.jpg', 0, 'active'),
('Ricoh SP 210', 'Ricoh', 'SP210', 'Laser', 'Black & White', 'Refurbished', '22 ppm', 'A4', 'USB', 'Print', 22000.00, 16000.00, 13500.00, 'Compact refurbished Ricoh laser printer. Reliable performance with low operating cost. Fully serviced and tested. Ideal for basic printing tasks.', 'uploads/printers/ricoh-sp210.jpg', 0, 'active'),
('HP Color LaserJet Pro MFP M283fdw', 'HP', 'M283fdw', 'Laser', 'Color', 'New', '21 ppm', 'A4', 'USB, WiFi, Ethernet', 'Print, Scan, Copy, Fax', 165000.00, 155000.00, 145000.00, 'Premium HP color laser multifunction with fax. Vibrant color output, auto duplex, ADF, mobile printing. Best color laser printer available in Pakistan market.', 'uploads/printers/hp-color-m283fdw.jpg', 1, 'active'),
('HP LaserJet Pro M15w', 'HP', 'M15w', 'Laser', 'Black & White', 'New', '18 ppm', 'A4', 'USB, WiFi', 'Print', 35000.00, 30000.00, 27000.00, 'World''s smallest laser printer. WiFi enabled, compact design fits anywhere. Perfect for personal use and small spaces.', 'uploads/printers/hp-laserjet-m15w.jpg', 0, 'active'),
('Epson L805', 'Epson', 'L805', 'InkTank', 'Color', 'New', '37 ppm', 'A4', 'USB, WiFi', 'Print', 82000.00, 75000.00, 68000.00, 'Epson L805 photo printer with 6-color ink tank. WiFi enabled. Prints stunning borderless photos up to A4 size. Very popular with photo studios in Pakistan.', 'uploads/printers/epson-l805.jpg', 0, 'active'),
('Samsung Xpress M2020W', 'Samsung', 'M2020W', 'Laser', 'Black & White', 'Used', '20 ppm', 'A4', 'USB, WiFi, NFC', 'Print', 35000.00, 22000.00, 18000.00, 'Samsung wireless mono laser printer in good used condition. NFC tap-to-print feature. Compact and energy efficient. Tested and working perfectly.', 'uploads/printers/samsung-m2020w.jpg', 0, 'active');
