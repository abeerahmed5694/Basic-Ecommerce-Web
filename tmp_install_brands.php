<?php
require_once __DIR__ . '/config/db.php';

$conn->query("CREATE TABLE IF NOT EXISTS printer_brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$brands = array('HP', 'Canon', 'Epson', 'Brother', 'Ricoh', 'Konica', 'Samsung', 'Kyocera');
foreach ($brands as $b) {
    $b = $conn->real_escape_string($b);
    $conn->query("INSERT IGNORE INTO printer_brands (name) VALUES ('$b')");
}

$res = $conn->query("SELECT DISTINCT brand FROM printers WHERE brand != ''");
if ($res) {
    while($row = $res->fetch_assoc()) {
        $b = $conn->real_escape_string($row['brand']);
        $conn->query("INSERT IGNORE INTO printer_brands (name) VALUES ('$b')");
    }
}
echo "Brands created.";
