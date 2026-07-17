<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('../order.php'); }

$printer_id = isset($_POST['printer_id']) ? intval($_POST['printer_id']) : 0;
$printer_name = sanitize($conn, isset($_POST['printer_name']) ? $_POST['printer_name'] : '');
$customer_name = sanitize($conn, isset($_POST['customer_name']) ? $_POST['customer_name'] : '');
$customer_email = sanitize($conn, isset($_POST['customer_email']) ? $_POST['customer_email'] : '');
$customer_phone = sanitize($conn, isset($_POST['customer_phone']) ? $_POST['customer_phone'] : '');
$customer_city = sanitize($conn, isset($_POST['customer_city']) ? $_POST['customer_city'] : '');
$customer_address = sanitize($conn, isset($_POST['customer_address']) ? $_POST['customer_address'] : '');
$quantity = max(1, intval(isset($_POST['quantity']) ? $_POST['quantity'] : 1));
$message = sanitize($conn, isset($_POST['message']) ? $_POST['message'] : '');
$total_amount = floatval(str_replace(',', '', isset($_POST['total_amount']) ? $_POST['total_amount'] : '0'));

if (empty($customer_name) || empty($customer_phone) || empty($printer_name)) {
    setFlash('danger', 'Please fill in all required fields.');
    redirect('../order.php' . ($printer_id ? '?id=' . $printer_id : ''));
}

$sql = "INSERT INTO orders (printer_id, printer_name, customer_name, customer_email, customer_phone, customer_city, customer_address, quantity, message, order_status, total_amount, created_at) 
        VALUES ($printer_id, '$printer_name', '$customer_name', '$customer_email', '$customer_phone', '$customer_city', '$customer_address', $quantity, '$message', 'pending', $total_amount, NOW())";

if ($conn->query($sql)) {
    setFlash('success', 'Your order has been submitted successfully! We will contact you shortly to confirm.');
} else {
    setFlash('danger', 'Something went wrong. Please try again.');
}

redirect('../order.php');
