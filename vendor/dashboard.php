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

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total_products,
    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_products,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_products,
    SUM(views_count) as total_views
    FROM products 
    WHERE vendor_id = ?";
$stmt = $conn->prepare($stats_query);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();

// Get recent products
$products_query = "SELECT p.*, c.category_name 
                   FROM products p 
                   LEFT JOIN categories c ON p.category_id = c.category_id 
                   WHERE p.vendor_id = ? 
                   ORDER BY p.created_at DESC 
                   LIMIT 10";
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
    <title>Vendor Dashboard - LEMS</title>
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
                <li><a href="dashboard.php" class="active"><span class="icon">📊</span> Dashboard</a></li>
                <li><a href="products.php"><span class="icon">📦</span> My Products</a></li>
                <li><a href="add-product.php"><span class="icon">➕</span> Add Product</a></li>
                
                <li><a href="logout.php"><span class="icon">🚪</span> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <div class="top-bar">
                <div class="top-bar-left">
                    <h1>Dashboard</h1>
                </div>
                <div class="top-bar-right">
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
                <!-- Welcome Message -->
                <?php if ($vendor['status'] == 'pending'): ?>
                    <div class="alert alert-warning">
                        ⏳ Your vendor account is pending approval. You can add products, but they will be visible only after admin approval.
                    </div>
                <?php elseif ($vendor['status'] == 'approved'): ?>
                    <div class="alert alert-success">
                        ✅ Your vendor account is active! You can now list and manage your products.
                    </div>
                <?php endif; ?>

                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon purple">📦</div>
                        <div class="stat-info">
                            <h3><?php echo $stats['total_products']; ?></h3>
                            <p>Total Products</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green">✅</div>
                        <div class="stat-info">
                            <h3><?php echo $stats['active_products']; ?></h3>
                            <p>Active Products</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon orange">⏳</div>
                        <div class="stat-info">
                            <h3><?php echo $stats['pending_products']; ?></h3>
                            <p>Pending Approval</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon blue">👁️</div>
                        <div class="stat-info">
                            <h3><?php echo number_format($stats['total_views']); ?></h3>
                            <p>Total Views</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Products -->
                <div class="card">
                    <div class="card-header">
                        <h2>Recent Products</h2>
                        <a href="add-product.php" class="btn btn-vendor-primary">➕ Add New Product</a>
                    </div>
                    <div class="card-body">
                        <?php if ($products_result->num_rows > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Views</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($product = $products_result->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo $product['primary_image'] ?: '../assets/images/placeholder.jpg'; ?>" 
                                                     alt="Product" 
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($product['product_name']); ?></strong>
                                                <?php if ($product['brand']): ?>
                                                    <br><small style="color: var(--text-secondary);"><?php echo htmlspecialchars($product['brand']); ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                            <td><strong>₹<?php echo number_format($product['final_price'], 2); ?></strong></td>
                                            <td>
                                                <?php if ($product['stock_quantity'] > 0): ?>
                                                    <span class="badge badge-success"><?php echo $product['stock_quantity']; ?> units</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">Out of Stock</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $status_class = [
                                                    'active' => 'badge-success',
                                                    'pending' => 'badge-warning',
                                                    'inactive' => 'badge-info',
                                                    'rejected' => 'badge-danger'
                                                ];
                                                ?>
                                                <span class="badge <?php echo $status_class[$product['status']] ?? 'badge-info'; ?>">
                                                    <?php echo ucfirst($product['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo $product['views_count']; ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn-sm btn-view" onclick="window.location.href='edit-product.php?id=<?php echo $product['product_id']; ?>'">✏️ Edit</button>
                                                    <button class="btn-sm btn-delete" onclick="deleteProduct(<?php echo $product['product_id']; ?>)">🗑️ Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                                <p style="font-size: 3rem; margin-bottom: 15px;">📦</p>
                                <p>No products added yet. Start by adding your first product!</p>
                                <a href="add-product.php" class="btn btn-vendor-primary" style="margin-top: 20px;">➕ Add Your First Product</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function deleteProduct(productId) {
            if (confirm('Are you sure you want to delete this product?')) {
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
                        alert('Product deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error deleting product: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the product');
                });
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
