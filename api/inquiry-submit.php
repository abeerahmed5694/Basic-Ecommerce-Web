<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('../index.php'); }

$brand = sanitize($conn, isset($_POST['brand']) ? $_POST['brand'] : '');
$printer_type = sanitize($conn, isset($_POST['printer_type']) ? $_POST['printer_type'] : '');
$condition = sanitize($conn, isset($_POST['condition']) ? $_POST['condition'] : '');
$customer_name = sanitize($conn, isset($_POST['customer_name']) ? $_POST['customer_name'] : '');
$customer_phone = sanitize($conn, isset($_POST['customer_phone']) ? $_POST['customer_phone'] : '');
$customer_city = sanitize($conn, isset($_POST['customer_city']) ? $_POST['customer_city'] : '');
$message = sanitize($conn, isset($_POST['message']) ? $_POST['message'] : '');

if (empty($customer_name) || empty($customer_phone)) {
    setFlash('danger', 'Please provide your name and phone number.');
    redirect('../index.php');
}

$printer_name = "Inquiry: $brand $printer_type ($condition)";
$fullMessage = "Brand: $brand\nType: $printer_type\nCondition: $condition\nCity: $customer_city\n\nCustomer Message:\n$message";

$sql = "INSERT INTO orders (printer_id, printer_name, customer_name, customer_email, customer_phone, customer_city, customer_address, quantity, message, order_status, total_amount, created_at) 
        VALUES (0, '$printer_name', '$customer_name', '', '$customer_phone', '$customer_city', '', 1, '$fullMessage', 'pending', 0, NOW())";

if ($conn->query($sql)) {
    setFlash('success', 'Your inquiry has been submitted! We will contact you shortly.');
} else {
    setFlash('danger', 'Something went wrong. Please try again.');
}

redirect('../index.php');
