<?php
session_start();
require_once 'config/database.php';

$conn = getDBConnection();

// Get all categories grouped by subject
$categories_query = "SELECT * FROM categories WHERE status = 'active' ORDER BY subject_area, display_order";
$categories_result = $conn->query($categories_query);

// Group categories by subject
$categories_by_subject = [];
while ($category = $categories_result->fetch_assoc()) {
    $categories_by_subject[$category['subject_area']][] = $category;
}

// Get subject icons
$subject_icons = [
    'Chemistry' => '🧪',
    'Physics' => '⚛️',
    'Biology' => '🔬',
    'Computer Science' => '💻',
    'General' => '🛠️'
];

// Get filters from URL
$selected_subject = $_GET['subject'] ?? '';
$selected_category = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$search = $_GET['search'] ?? '';

// Build products query
$query = "SELECT p.*, c.category_name, c.subject_area, v.company_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          LEFT JOIN vendors v ON p.vendor_id = v.vendor_id 
          WHERE p.status = 'active'";

$params = [];
$types = '';

if (!empty($search)) {
    $query .= " AND (p.product_name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= 'sss';
}

if (!empty($selected_category)) {
    $query .= " AND p.category_id = ?";
    $params[] = $selected_category;
    $types .= 'i';
}

if (!empty($selected_subject)) {
    $query .= " AND c.subject_area = ?";
    $params[] = $selected_subject;
    $types .= 's';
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

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - LEMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn btn-primary">Login</a></li>
                    <li><a href="vendor/login.php" class="btn btn-secondary">Vendor Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Products Section -->
    <section class="container">
        <div class="section-title" style="margin-top: 20px;">
            <h2>All Laboratory Equipment</h2>
            <p>Browse through our comprehensive catalog</p>
        </div>

        <!-- Filters -->
        <div class="filters">
            <div class="filters-header">
                <div class="filter-group">
                    <select id="subjectFilter" onchange="applyFilters()">
                        <option value="">All Subjects</option>
                        <?php foreach ($subject_icons as $subject => $icon): ?>
                            <option value="<?php echo $subject; ?>" <?php echo $selected_subject == $subject ? 'selected' : ''; ?>>
                                <?php echo $icon . ' ' . $subject; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select id="categoryFilter" onchange="applyFilters()">
                        <option value="">All Categories</option>
                        <?php
                        $categories_result->data_seek(0);
                        while ($category = $categories_result->fetch_assoc()):
                        ?>
                            <option value="<?php echo $category['category_id']; ?>" 
                                    <?php echo $selected_category == $category['category_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['category_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <select id="sortFilter" onchange="applyFilters()">
                        <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                        <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="popular" <?php echo $sort == 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                        <option value="rating" <?php echo $sort == 'rating' ? 'selected' : ''; ?>>Highest Rated</option>
                    </select>
                </div>

                <div style="font-weight: 600; color: var(--text-secondary);">
                    <?php echo $products_result->num_rows; ?> Products Found
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="products-grid">
            <?php while ($product = $products_result->fetch_assoc()): ?>
                <div class="product-card fade-in-up">
                    <?php if ($product['is_trending']): ?>
                        <span class="product-badge trending">🔥 Trending</span>
                    <?php elseif ($product['is_featured']): ?>
                        <span class="product-badge">⭐ Featured</span>
                    <?php endif; ?>
                    
                    <img src="<?php echo htmlspecialchars($product['primary_image'] ?: 'assets/images/placeholder.jpg'); ?>" 
                         alt="<?php echo htmlspecialchars($product['product_name']); ?>" 
                         class="product-image"
                         onerror="this.src='assets/images/placeholder.jpg'">
                    
                    <div class="product-info">
                        <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
                        <h3 class="product-title"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                        
                        <?php if ($product['processor']): ?>
                            <div class="product-specs">
                                <?php echo htmlspecialchars($product['processor']); ?> | <?php echo htmlspecialchars($product['ram']); ?> RAM
                            </div>
                        <?php endif; ?>
                        
                        <div class="product-rating">
                            <div class="stars">
                                <?php
                                $rating = $product['average_rating'] ?: 0;
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= $rating ? '⭐' : '☆';
                                }
                                ?>
                            </div>
                            <span class="rating-count">(<?php echo $product['total_reviews']; ?>)</span>
                        </div>
                        
                        <div class="product-footer">
                            <div class="product-price">₹<?php echo number_format($product['final_price'], 2); ?></div>
                            <div class="product-actions">
                                <button class="icon-btn" onclick="addToWishlist(<?php echo $product['product_id']; ?>)" title="Add to Wishlist">❤️</button>
                                <button class="icon-btn" onclick="addToComparison(<?php echo $product['product_id']; ?>)" title="Add to Compare">⚖️</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <?php if ($products_result->num_rows == 0): ?>
            <div style="text-align: center; padding: 60px 20px;">
                <p style="font-size: 4rem; margin-bottom: 20px;">🔍</p>
                <h2 style="color: var(--text-secondary); margin-bottom: 10px;">No Products Found</h2>
                <p style="color: var(--text-secondary);">Try adjusting your filters or search terms</p>
                <a href="products.php" class="btn btn-primary" style="margin-top: 20px;">Clear All Filters</a>
            </div>
        <?php endif; ?>
    </section>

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
</body>
</html>
<?php $conn->close(); ?>
