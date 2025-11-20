<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../admin-login.php');
    exit();
}

require_once '../config/database.php';
$conn = getDBConnection();

// Get statistics
$stats = [];

// Total vendors
$result = $conn->query("SELECT COUNT(*) as count FROM vendors");
$stats['total_vendors'] = $result->fetch_assoc()['count'];

// Active vendors
$result = $conn->query("SELECT COUNT(*) as count FROM vendors WHERE status = 'active'");
$stats['active_vendors'] = $result->fetch_assoc()['count'];

// Pending vendors
$result = $conn->query("SELECT COUNT(*) as count FROM vendors WHERE status = 'pending'");
$stats['pending_vendors'] = $result->fetch_assoc()['count'];

// Total products
$result = $conn->query("SELECT COUNT(*) as count FROM products");
$stats['total_products'] = $result->fetch_assoc()['count'];

// Pending products
$result = $conn->query("SELECT COUNT(*) as count FROM products WHERE status = 'pending'");
$stats['pending_products'] = $result->fetch_assoc()['count'];

// Active products
$result = $conn->query("SELECT COUNT(*) as count FROM products WHERE status = 'active'");
$stats['active_products'] = $result->fetch_assoc()['count'];

// Recent vendors
$recent_vendors = $conn->query("SELECT * FROM vendors ORDER BY created_at DESC LIMIT 5");

// Recent products
$recent_products = $conn->query("SELECT p.*, v.company_name FROM products p LEFT JOIN vendors v ON p.vendor_id = v.vendor_id ORDER BY p.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - LEMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="admin-main">
            <!-- Top Bar -->
            <?php include 'includes/topbar.php'; ?>
            
            <!-- Dashboard Content -->
            <div class="admin-content">
                <div class="page-header">
                    <h1>📊 Dashboard Overview</h1>
                    <p>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
                </div>
                
                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(40, 167, 69, 0.2);">
                            <span style="font-size: 2rem;">👥</span>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['total_vendors']; ?></h3>
                            <p>Total Vendors</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(13, 110, 253, 0.2);">
                            <span style="font-size: 2rem;">✅</span>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['active_vendors']; ?></h3>
                            <p>Active Vendors</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(255, 193, 7, 0.2);">
                            <span style="font-size: 2rem;">⏳</span>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['pending_vendors']; ?></h3>
                            <p>Pending Vendors</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(111, 66, 193, 0.2);">
                            <span style="font-size: 2rem;">📦</span>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['total_products']; ?></h3>
                            <p>Total Products</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(32, 201, 151, 0.2);">
                            <span style="font-size: 2rem;">✔️</span>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['active_products']; ?></h3>
                            <p>Active Products</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(220, 53, 69, 0.2);">
                            <span style="font-size: 2rem;">⚠️</span>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['pending_products']; ?></h3>
                            <p>Pending Products</p>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="content-grid">
                    <!-- Recent Vendors -->
                    <div class="content-card">
                        <div class="card-header">
                            <h2>🏢 Recent Vendors</h2>
                            <a href="vendors.php" class="btn-link">View All →</a>
                        </div>
                        <div class="card-body">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Company</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Registered</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($vendor = $recent_vendors->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($vendor['company_name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($vendor['email']); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $vendor['status']; ?>">
                                                    <?php echo ucfirst($vendor['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($vendor['created_at'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Recent Products -->
                    <div class="content-card">
                        <div class="card-header">
                            <h2>📦 Recent Products</h2>
                            <a href="products.php" class="btn-link">View All →</a>
                        </div>
                        <div class="card-body">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Vendor</th>
                                        <th>Status</th>
                                        <th>Added</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($product = $recent_products->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($product['product_name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($product['company_name']); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $product['status']; ?>">
                                                    <?php echo ucfirst($product['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
