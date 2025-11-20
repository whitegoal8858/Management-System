<?php
session_start();
require_once '../config/database.php';

// Check if vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header('Location: login.php');
    exit();
}

$conn = getDBConnection();
$vendor_id = $_SESSION['vendor_id'];

// Get vendor info
$vendor_query = "SELECT * FROM vendors WHERE vendor_id = ?";
$stmt = $conn->prepare($vendor_query);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$vendor = $stmt->get_result()->fetch_assoc();

// Get all products
$products_query = "SELECT p.*, c.category_name 
                   FROM products p 
                   LEFT JOIN categories c ON p.category_id = c.category_id 
                   WHERE p.vendor_id = ? 
                   ORDER BY p.created_at DESC";
$stmt = $conn->prepare($products_query);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$products_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products - Vendor Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/vendor.css">
</head>
<body>
    <div class="vendor-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="../index.php" class="sidebar-logo">
                    <span>🔬</span> LEMS Vendor
                </a>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><span class="icon">📊</span> Dashboard</a></li>
                <li><a href="products.php" class="active"><span class="icon">📦</span> My Products</a></li>
                <li><a href="add-product.php"><span class="icon">➕</span> Add Product</a></li>
                
                <li><a href="logout.php"><span class="icon">🚪</span> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <div class="top-bar">
                <div class="top-bar-left">
                    <h1>My Products</h1>
                </div>
                <div class="top-bar-right">
                    <a href="add-product.php" class="btn btn-vendor-primary">➕ Add New Product</a>
                    <div class="user-info">
                        <div class="user-avatar"><?php echo strtoupper(substr($vendor['company_name'], 0, 1)); ?></div>
                        <div>
                            <div style="font-weight: 600;"><?php echo htmlspecialchars($vendor['company_name']); ?></div>
                            <div style="font-size: 0.85rem; color: var(--text-secondary);">Vendor Account</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-area">
                <div class="card">
                    <div class="card-header">
                        <h2>All Products (<?php echo $products_result->num_rows; ?>)</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($products_result->num_rows > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Product Details</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Views</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($product = $products_result->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo $product['primary_image'] ?: '../assets/images/placeholder.jpg'; ?>" 
                                                     alt="Product" 
                                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($product['product_name']); ?></strong>
                                                <?php if ($product['brand']): ?>
                                                    <br><small style="color: var(--text-secondary);">Brand: <?php echo htmlspecialchars($product['brand']); ?></small>
                                                <?php endif; ?>
                                                <?php if ($product['processor']): ?>
                                                    <br><small style="color: var(--text-secondary);"><?php echo htmlspecialchars($product['processor']); ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                            <td>
                                                <strong style="color: var(--primary-color);">₹<?php echo number_format($product['final_price'], 2); ?></strong>
                                                <?php if ($product['discount_percentage'] > 0): ?>
                                                    <br><small style="text-decoration: line-through; color: var(--text-secondary);">₹<?php echo number_format($product['price'], 2); ?></small>
                                                    <br><small style="color: var(--secondary-color);"><?php echo $product['discount_percentage']; ?>% OFF</small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($product['stock_quantity'] > 10): ?>
                                                    <span class="badge badge-success"><?php echo $product['stock_quantity']; ?> units</span>
                                                <?php elseif ($product['stock_quantity'] > 0): ?>
                                                    <span class="badge badge-warning"><?php echo $product['stock_quantity']; ?> units</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">Out of Stock</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $status_badges = [
                                                    'active' => ['class' => 'badge-success', 'icon' => '✅'],
                                                    'pending' => ['class' => 'badge-warning', 'icon' => '⏳'],
                                                    'inactive' => ['class' => 'badge-info', 'icon' => '💤'],
                                                    'rejected' => ['class' => 'badge-danger', 'icon' => '❌']
                                                ];
                                                $badge = $status_badges[$product['status']] ?? ['class' => 'badge-info', 'icon' => ''];
                                                ?>
                                                <span class="badge <?php echo $badge['class']; ?>">
                                                    <?php echo $badge['icon'] . ' ' . ucfirst($product['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo $product['views_count']; ?> 👁️</td>
                                            <td>
                                                <small><?php echo date('d M Y', strtotime($product['created_at'])); ?></small>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn-sm btn-view" onclick="window.location.href='edit-product.php?id=<?php echo $product['product_id']; ?>'" title="Edit Product">✏️</button>
                                                    <button class="btn-sm btn-delete" onclick="deleteProduct(<?php echo $product['product_id']; ?>)" title="Delete Product">🗑️</button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div style="text-align: center; padding: 60px 20px; color: var(--text-secondary);">
                                <p style="font-size: 4rem; margin-bottom: 20px;">📦</p>
                                <h2 style="margin-bottom: 15px;">No Products Yet</h2>
                                <p style="margin-bottom: 25px;">Start adding products to your catalog</p>
                                <a href="add-product.php" class="btn btn-vendor-primary" style="font-size: 1.1rem; padding: 15px 35px;">➕ Add Your First Product</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function deleteProduct(productId) {
            if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
                fetch('../api/vendor/delete_product.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Product deleted successfully!');
                        location.reload();
                    } else {
                        alert('❌ Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ An error occurred while deleting the product');
                });
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
