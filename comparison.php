<?php
session_start();
require_once 'config/database.php';

$conn = getDBConnection();

// Get comparison products from localStorage (will be handled via JavaScript)
$comparison_ids = [];
if (isset($_GET['ids'])) {
    $comparison_ids = explode(',', $_GET['ids']);
    $comparison_ids = array_filter($comparison_ids, 'is_numeric');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Comparison - LEMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .comparison-hero {
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 20px;
            margin: 20px;
            color: var(--text-primary);
            padding: 40px 20px;
            text-align: center;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }
        
        .comparison-container {
            padding: 40px 20px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .comparison-empty {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
        }
        
        .comparison-empty-icon {
            font-size: 5rem;
            margin-bottom: 20px;
        }
        
        .comparison-table-wrapper {
            overflow-x: auto;
            background: white;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            padding: 20px;
        }
        
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        
        .comparison-table th {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(5px);
            color: var(--text-primary);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            position: sticky;
            left: 0;
            z-index: 10;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .comparison-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: top;
        }
        
        .comparison-table tr:last-child td {
            border-bottom: none;
        }
        
        .comparison-table tbody tr:nth-child(even) {
            background: var(--light-bg);
        }
        
        .comparison-product-cell {
            text-align: center;
            min-width: 250px;
        }
        
        .comparison-product-image {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        
        .comparison-product-name {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .comparison-product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .remove-comparison-btn {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        
        .remove-comparison-btn:hover {
            background: #dc2626;
            transform: scale(1.05);
        }
        
        .spec-label {
            font-weight: 600;
            color: var(--text-primary);
            position: sticky;
            left: 0;
            background: white;
            z-index: 5;
        }
        
        .comparison-table tbody tr:nth-child(even) .spec-label {
            background: var(--light-bg);
        }
        
        .spec-value {
            color: var(--text-secondary);
        }
        
        .add-to-cart-btn {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(5px);
            color: var(--text-primary);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            margin-top: 10px;
        }
        
        .add-to-cart-btn:hover {
            background: rgba(255, 255, 255, 1);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .comparison-actions {
            margin-top: 30px;
            text-align: center;
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="top-bar">
            <div class="container">
                <div class="top-bar-info">
                    <span>📧 info@lems.com</span>
                    <span>📞 +91-1234567890</span>
                </div>
                <div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <?php else: ?>
                        <span>Welcome to LEMS</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <nav class="navbar">
            <a href="index.php" class="logo">
                <span>🔬</span> LEMS
            </a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="comparison.php" class="active">Compare</a></li>
                <li><a href="about.php">About</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn btn-primary">Login</a></li>
                    <li><a href="vendor/login.php" class="btn btn-secondary">Vendor Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Comparison Hero -->
    <section class="comparison-hero">
        <div class="container">
            <h1 style="font-size: 2.5rem; margin-bottom: 10px;">⚖️ Product Comparison</h1>
            <p style="font-size: 1.2rem;">
                Compare laboratory equipment side-by-side to make the best choice
            </p>
        </div>
    </section>

    <!-- Comparison Content -->
    <div class="comparison-container">
        <div id="comparisonContent">
            <!-- Content will be loaded via JavaScript -->
            <div class="comparison-empty">
                <div class="comparison-empty-icon">⚖️</div>
                <h2 style="margin-bottom: 15px; color: var(--text-primary);">No Products to Compare</h2>
                <p style="color: var(--text-secondary); margin-bottom: 25px;">
                    Start adding products to your comparison list to see detailed side-by-side comparisons
                </p>
                <a href="products.php" class="btn btn-primary" style="padding: 12px 30px;">Browse Products</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>🔬 LEMS</h3>
                <p>Lab Equipment Management System</p>
                <p style="margin-top: 20px;">© 2025 LEMS. All rights reserved.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="categories.php">Categories</a></li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>For Vendors</h3>
                <ul>
                    <li><a href="vendor/register.php">Register as Vendor</a></li>
                    <li><a href="vendor/login.php">Vendor Login</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <ul>
                    <li>📧 info@lems.com</li>
                    <li>📞 +91-1234567890</li>
                    <li>📍 New Delhi, India</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>Developed with ❤️ for Educational Institutions</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/comparison.js"></script>
</body>
</html>
