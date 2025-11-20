<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/database.php';

if (!isset($_SESSION['vendor_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$product_id = $data['product_id'] ?? 0;
$vendor_id = $_SESSION['vendor_id'];

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit();
}

$conn = getDBConnection();

// Verify product belongs to vendor
$check_query = "SELECT * FROM products WHERE product_id = ? AND vendor_id = ?";
$stmt = $conn->prepare($check_query);
$stmt->bind_param("ii", $product_id, $vendor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'Product not found or unauthorized']);
    exit();
}

// Delete product
$delete_query = "DELETE FROM products WHERE product_id = ? AND vendor_id = ?";
$stmt = $conn->prepare($delete_query);
$stmt->bind_param("ii", $product_id, $vendor_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error deleting product']);
}

$conn->close();
?>
