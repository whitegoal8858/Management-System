<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$conn = getDBConnection();

// Get filter parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$subject = $_GET['subject'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$min_price = $_GET['min_price'] ?? 0;
$max_price = $_GET['max_price'] ?? 999999999;
$page = $_GET['page'] ?? 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Build query
$query = "SELECT p.*, c.category_name, c.subject_area, v.company_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          LEFT JOIN vendors v ON p.vendor_id = v.vendor_id 
          WHERE p.status = 'active'";

$params = [];
$types = '';

// Apply filters
if (!empty($search)) {
    $query .= " AND (p.product_name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= 'sss';
}

if (!empty($category)) {
    $query .= " AND p.category_id = ?";
    $params[] = $category;
    $types .= 'i';
}

if (!empty($subject)) {
    $query .= " AND c.subject_area = ?";
    $params[] = $subject;
    $types .= 's';
}

if ($min_price > 0) {
    $query .= " AND p.final_price >= ?";
    $params[] = $min_price;
    $types .= 'd';
}

if ($max_price < 999999999) {
    $query .= " AND p.final_price <= ?";
    $params[] = $max_price;
    $types .= 'd';
}

// Apply sorting
switch ($sort) {
    case 'price_low':
        $query .= " ORDER BY p.final_price ASC";
        break;
    case 'price_high':
        $query .= " ORDER BY p.final_price DESC";
        break;
    case 'popular':
        $query .= " ORDER BY p.views_count DESC";
        break;
    case 'rating':
        $query .= " ORDER BY p.average_rating DESC";
        break;
    default:
        $query .= " ORDER BY p.created_at DESC";
}

$query .= " LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= 'ii';

// Execute query
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

// Get total count for pagination
$count_query = str_replace("SELECT p.*, c.category_name, c.subject_area, v.company_name", "SELECT COUNT(*) as total", 
                           str_replace(" LIMIT ? OFFSET ?", "", $query));

echo json_encode([
    'success' => true,
    'products' => $products,
    'total' => count($products)
]);

$conn->close();
?>
