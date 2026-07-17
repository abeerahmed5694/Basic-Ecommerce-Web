<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('../contact.php'); }

$name = sanitize($conn, isset($_POST['name']) ? $_POST['name'] : '');
$email = sanitize($conn, isset($_POST['email']) ? $_POST['email'] : '');
$phone = sanitize($conn, isset($_POST['phone']) ? $_POST['phone'] : '');
$subject = sanitize($conn, isset($_POST['subject']) ? $_POST['subject'] : '');
$message = sanitize($conn, isset($_POST['message']) ? $_POST['message'] : '');

if (empty($name) || empty($phone) || empty($message)) {
    setFlash('danger', 'Please fill in all required fields (Name, Phone, Message).');
    redirect('../contact.php');
}

$sql = "INSERT INTO contacts (name, email, phone, subject, message, is_read, created_at) 
        VALUES ('$name', '$email', '$phone', '$subject', '$message', 0, NOW())";

if ($conn->query($sql)) {
    setFlash('success', 'Thank you! Your message has been sent. We will get back to you soon.');
} else {
    setFlash('danger', 'Something went wrong. Please try again.');
}

redirect('../contact.php');
