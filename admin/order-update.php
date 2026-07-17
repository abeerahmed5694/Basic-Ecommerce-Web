<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id']);
    $status = sanitize($conn, $_POST['status']);

    $sql = "UPDATE orders SET order_status = '$status' WHERE id = $order_id";
    if ($conn->query($sql)) {
        setFlash('success', 'Order status updated successfully.');
    } else {
        setFlash('danger', 'Error updating order status.');
    }
}

redirect('orders.php');
?>
