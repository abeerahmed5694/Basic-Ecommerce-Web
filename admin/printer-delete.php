<?php
require_once __DIR__ . '/includes/auth.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Optionally delete image file from server
    $result = $conn->query("SELECT image_path FROM printers WHERE id = $id");
    if ($result->num_rows > 0) {
        $printer = $result->fetch_assoc();
        if (!empty($printer['image_path']) && file_exists(__DIR__ . '/../' . $printer['image_path'])) {
            unlink(__DIR__ . '/../' . $printer['image_path']);
        }
    }

    if ($conn->query("DELETE FROM printers WHERE id = $id")) {
        setFlash('success', 'Printer deleted successfully.');
    } else {
        setFlash('danger', 'Error deleting printer.');
    }
}

redirect('printers.php');
?>
