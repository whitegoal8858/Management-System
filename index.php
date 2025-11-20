<?php
session_start();
require_once 'config/database.php';

// Get categories for display
$conn = getDBConnection();
$categories_query = "SELECT * FROM categories WHERE status = 'active' ORDER BY subject_area, display_order LIMIT 8";
$categories_result = $conn->query($categories_query);

// Get featured/trending products - Limited to 20 for slider
$products_query = "SELECT p.*, c.category_name, v.company_name 
                   FROM products p 
                   LEFT JOIN categories c ON p.category_id = c.category_id 
                   LEFT JOIN vendors v ON p.vendor_id = v.vendor_id 
                   WHERE p.status = 'active' AND (p.is_featured = 1 OR p.is_trending = 1)
                   ORDER BY p.is_trending DESC, p.views_count DESC 
                   LIMIT 20";
$products_result = $conn->query($products_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LEMS - Lab Equipment Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/slider.css">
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
                <li><a href="comparison.php">Compare</a></li>
                <li><a href="about.php">About</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="admin/dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                <?php else: ?>
                    <li><a href="admin-login.php" class="btn btn-primary">Login</a></li>
                    <li><a href="vendor/login.php" class="btn btn-secondary">Vendor Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>🔬 Lab Equipment Management System</h1>
            <p>Find the best laboratory equipment for Chemistry, Physics, Biology, and Computer Science at the most competitive prices</p>
            <div class="hero-search">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search for beakers, microscopes, computers...">
                    <button id="searchBtn">🔍 Search</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="container">
        <div class="section-title">
            <h2>Browse by Category</h2>
            <p>Explore equipment across different scientific disciplines</p>
        </div>
        <div class="categories-grid">
            <?php 
            $subject_icons = [
                'Chemistry' => '🧪',
                'Physics' => '⚛️',
                'Biology' => '🔬',
                'Computer Science' => '💻',
                'General' => '🛠️'
            ];
            
            while ($category = $categories_result->fetch_assoc()): 
                $icon = $subject_icons[$category['subject_area']] ?? '📦';
            ?>
                <div class="category-card" onclick="filterByCategory(<?php echo $category['category_id']; ?>)">
                    <div class="category-icon"><?php echo $icon; ?></div>
                    <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['subject_area']); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="container">
        <div class="section-title">
            <h2>Featured & Trending Products</h2>
            <p>Discover the most popular laboratory equipment</p>
        </div>
        
        <div class="slider-container">
            <button class="slider-btn prev" onclick="slideProducts(-1)">❮</button>
            <div class="slider-wrapper">
                <div class="products-slider" id="productsSlider">
                    <?php while ($product = $products_result->fetch_assoc()): ?>
                        <div class="product-card-small">
                            <?php if ($product['is_trending']): ?>
                                <span class="product-badge trending">🔥 Trending</span>
                            <?php elseif ($product['is_featured']): ?>
                                <span class="product-badge">⭐ Featured</span>
                            <?php endif; ?>
                            
                            <img src="<?php echo htmlspecialchars($product['primary_image'] ?: 'assets/images/placeholder.jpg'); ?>" 
                                 alt="<?php echo htmlspecialchars($product['product_name']); ?>" 
                                 class="product-image-small"
                                 onerror="this.src='assets/images/placeholder.jpg'">
                            
                            <div class="product-info-small">
                                <div class="product-category-small"><?php echo htmlspecialchars($product['category_name']); ?></div>
                                <h3 class="product-title-small"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                                
                                <?php if ($product['processor']): ?>
                                    <div class="product-specs-small">
                                        <?php echo htmlspecialchars($product['processor']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="product-rating-small">
                                    <div class="stars-small">
                                        <?php
                                        $rating = $product['average_rating'] ?: 0;
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo $i <= $rating ? '⭐' : '☆';
                                        }
                                        ?>
                                    </div>
                                    <span class="rating-count-small">(<?php echo $product['total_reviews']; ?>)</span>
                                </div>
                                
                                <div class="product-footer-small">
                                    <div class="product-price-small">₹<?php echo number_format($product['final_price'], 2); ?></div>
                                    <div class="product-actions-small">
                                        <button class="icon-btn-small" onclick="addToWishlist(<?php echo $product['product_id']; ?>)" title="Add to Wishlist">❤️</button>
                                        <button class="icon-btn-small" onclick="addToComparison(<?php echo $product['product_id']; ?>)" title="Add to Compare">⚖️</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <button class="slider-btn next" onclick="slideProducts(1)">❯</button>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="products.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 15px 40px;">View All Products →</a>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="container" style="background: rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18); padding: 60px 40px; border-radius: 20px; color: var(--text-primary); margin: 60px auto; box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);">
        <div class="section-title" style="color: var(--text-primary);">
            <h2>Why Choose LEMS?</h2>
            <p style="color: var(--text-secondary);">Your trusted partner for laboratory equipment procurement</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-top: 40px;">
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 15px;">💰</div>
                <h3 style="margin-bottom: 10px;">Best Prices</h3>
                <p style="opacity: 0.9;">Compare prices from multiple vendors and get the best deals</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 15px;">✅</div>
                <h3 style="margin-bottom: 10px;">Quality Assured</h3>
                <p style="opacity: 0.9;">All vendors are verified and products are quality checked</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 15px;">⚡</div>
                <h3 style="margin-bottom: 10px;">Fast Processing</h3>
                <p style="opacity: 0.9;">Quick quotation generation and order fulfillment</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 15px;">🎯</div>
                <h3 style="margin-bottom: 10px;">Easy Comparison</h3>
                <p style="opacity: 0.9;">Compare equipment specifications and prices side by side</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>🔬 LEMS</h3>
                <p>Lab Equipment Management System - Your one-stop solution for all laboratory equipment needs.</p>
                <p style="margin-top: 20px;">© 2025 LEMS. All rights reserved.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="categories.php">Categories</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>For Vendors</h3>
                <ul>
                    <li><a href="vendor/register.php">Register as Vendor</a></li>
                    <li><a href="vendor/login.php">Vendor Login</a></li>
                    <li><a href="vendor-benefits.php">Vendor Benefits</a></li>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <ul>
                    <li>📧 info@lems.com</li>
                    <li>📞 +91-1234567890</li>
                    <li>📍 New Delhi, India</li>
                    <li style="margin-top: 15px;">
                        <a href="#" style="font-size: 1.5rem; margin-right: 10px;">📘</a>
                        <a href="#" style="font-size: 1.5rem; margin-right: 10px;">🐦</a>
                        <a href="#" style="font-size: 1.5rem; margin-right: 10px;">📷</a>
                        <a href="#" style="font-size: 1.5rem;">💼</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>Developed with ❤️ for Educational Institutions | Powered by PHP, MySQL, HTML5, CSS3, JavaScript</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/slider.js"></script>
</body>
</html>
<?php $conn->close(); ?>
