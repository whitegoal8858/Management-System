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

// Get categories
$categories_query = "SELECT * FROM categories WHERE status = 'active' ORDER BY subject_area, category_name";
$categories_result = $conn->query($categories_query);

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $_POST['product_name'];
    $category_id = $_POST['category_id'];
    $brand = $_POST['brand'];
    $model_number = $_POST['model_number'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $discount_percentage = $_POST['discount_percentage'] ?? 0;
    $tax_percentage = $_POST['tax_percentage'] ?? 18;
    $stock_quantity = $_POST['stock_quantity'];
    $minimum_order_quantity = $_POST['minimum_order_quantity'] ?? 1;
    
    // Computer system specific fields
    $processor = $_POST['processor'] ?? null;
    $ram = $_POST['ram'] ?? null;
    $storage = $_POST['storage'] ?? null;
    $graphics_card = $_POST['graphics_card'] ?? null;
    
    $warranty_period = $_POST['warranty_period'] ?? null;
    $delivery_time = $_POST['delivery_time'] ?? null;
    
    // Handle image upload
    $primary_image = null;
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $upload_dir = '../assets/images/products/';
        
        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'product_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $upload_path)) {
                $primary_image = 'assets/images/products/' . $new_filename;
            }
        }
    }
    
    // Determine stock status
    $stock_status = 'out_of_stock';
    if ($stock_quantity > 10) {
        $stock_status = 'in_stock';
    } elseif ($stock_quantity > 0) {
        $stock_status = 'limited_stock';
    }
    
    // Insert product
    $insert_query = "INSERT INTO products (vendor_id, category_id, product_name, brand, model_number, 
                     description, price, discount_percentage, tax_percentage, stock_quantity, 
                     minimum_order_quantity, stock_status, primary_image, processor, ram, storage, graphics_card, 
                     warranty_period, delivery_time, status) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
    
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("iissssdddiissssssss", 
        $vendor_id, $category_id, $product_name, $brand, $model_number, 
        $description, $price, $discount_percentage, $tax_percentage, 
        $stock_quantity, $minimum_order_quantity, $stock_status, $primary_image,
        $processor, $ram, $storage, $graphics_card, 
        $warranty_period, $delivery_time
    );
    
    if ($stmt->execute()) {
        $message = "Product added successfully! Waiting for admin approval.";
        // Redirect after 2 seconds
        header("refresh:2;url=products.php");
    } else {
        $error = "Error adding product: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Vendor Panel</title>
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
                <li><a href="products.php"><span class="icon">📦</span> My Products</a></li>
                <li><a href="add-product.php" class="active"><span class="icon">➕</span> Add Product</a></li>
               
                <li><a href="logout.php"><span class="icon">🚪</span> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <div class="top-bar">
                <div class="top-bar-left">
                    <h1>Add New Product</h1>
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
                <?php if ($message): ?>
                    <div class="alert alert-success">✅ <?php echo $message; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-error">❌ <?php echo $error; ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h2>Product Information</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <!-- Basic Information -->
                            <h3 style="margin-bottom: 20px; color: var(--vendor-primary);">📋 Basic Information</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="product_name">Product Name *</label>
                                    <input type="text" id="product_name" name="product_name" required 
                                           placeholder="e.g., Digital Microscope 1000X">
                                </div>
                                <div class="form-group">
                                    <label for="category_id">Category *</label>
                                    <select id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        <?php 
                                        $current_subject = '';
                                        while ($category = $categories_result->fetch_assoc()): 
                                            if ($current_subject != $category['subject_area']) {
                                                if ($current_subject != '') echo '</optgroup>';
                                                echo '<optgroup label="' . htmlspecialchars($category['subject_area']) . '">';
                                                $current_subject = $category['subject_area'];
                                            }
                                        ?>
                                            <option value="<?php echo $category['category_id']; ?>">
                                                <?php echo htmlspecialchars($category['category_name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                        <?php if ($current_subject != '') echo '</optgroup>'; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="brand">Brand</label>
                                    <input type="text" id="brand" name="brand" 
                                           placeholder="e.g., Nikon, Olympus, Dell">
                                </div>
                                <div class="form-group">
                                    <label for="model_number">Model Number</label>
                                    <input type="text" id="model_number" name="model_number" 
                                           placeholder="e.g., M-1000X">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" rows="5" 
                                          placeholder="Detailed description of the product, features, specifications..."></textarea>
                            </div>

                            <div class="form-group">
                                <label for="product_image">Product Image</label>
                                <input type="file" id="product_image" name="product_image" 
                                       accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                                       onchange="previewImage(event)">
                                <small style="color: var(--text-secondary); display: block; margin-top: 5px;">
                                    Supported formats: JPG, JPEG, PNG, GIF, WEBP (Max 5MB)
                                </small>
                                <div id="imagePreview" style="margin-top: 15px; display: none;">
                                    <img id="preview" src="" alt="Preview" style="max-width: 300px; max-height: 300px; border-radius: 8px; border: 2px solid var(--border-color);">
                                </div>
                            </div>

                            <!-- Computer System Specifications (Optional) -->
                            <h3 style="margin: 30px 0 20px; color: var(--vendor-primary);">💻 Computer System Specifications (If Applicable)</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="processor">Processor</label>
                                    <input type="text" id="processor" name="processor" 
                                           placeholder="e.g., Intel Core i5 12th Gen">
                                </div>
                                <div class="form-group">
                                    <label for="ram">RAM</label>
                                    <input type="text" id="ram" name="ram" 
                                           placeholder="e.g., 8GB DDR4">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="storage">Storage</label>
                                    <input type="text" id="storage" name="storage" 
                                           placeholder="e.g., 512GB SSD">
                                </div>
                                <div class="form-group">
                                    <label for="graphics_card">Graphics Card</label>
                                    <input type="text" id="graphics_card" name="graphics_card" 
                                           placeholder="e.g., NVIDIA GTX 1650">
                                </div>
                            </div>

                            <!-- Pricing Information -->
                            <h3 style="margin: 30px 0 20px; color: var(--vendor-primary);">💰 Pricing Information</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="price">Price (₹) *</label>
                                    <input type="number" id="price" name="price" required step="0.01" min="0"
                                           placeholder="e.g., 15000.00">
                                </div>
                                <div class="form-group">
                                    <label for="discount_percentage">Discount (%)</label>
                                    <input type="number" id="discount_percentage" name="discount_percentage" 
                                           step="0.01" min="0" max="100" value="0"
                                           placeholder="e.g., 10">
                                </div>
                                <div class="form-group">
                                    <label for="tax_percentage">Tax/GST (%)</label>
                                    <input type="number" id="tax_percentage" name="tax_percentage" 
                                           step="0.01" min="0" max="100" value="18"
                                           placeholder="e.g., 18">
                                </div>
                            </div>

                            <!-- Stock Information -->
                            <h3 style="margin: 30px 0 20px; color: var(--vendor-primary);">📦 Stock Information</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="stock_quantity">Stock Quantity *</label>
                                    <input type="number" id="stock_quantity" name="stock_quantity" required min="0"
                                           placeholder="e.g., 50">
                                </div>
                                <div class="form-group">
                                    <label for="minimum_order_quantity">Minimum Order Quantity</label>
                                    <input type="number" id="minimum_order_quantity" name="minimum_order_quantity" 
                                           min="1" value="1"
                                           placeholder="e.g., 1">
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <h3 style="margin: 30px 0 20px; color: var(--vendor-primary);">ℹ️ Additional Information</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="warranty_period">Warranty Period</label>
                                    <input type="text" id="warranty_period" name="warranty_period" 
                                           placeholder="e.g., 1 Year, 2 Years">
                                </div>
                                <div class="form-group">
                                    <label for="delivery_time">Delivery Time</label>
                                    <input type="text" id="delivery_time" name="delivery_time" 
                                           placeholder="e.g., 3-5 Business Days">
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div style="margin-top: 30px; display: flex; gap: 15px;">
                                <button type="submit" class="btn btn-vendor-primary" style="padding: 15px 40px; font-size: 1.1rem;">
                                    ✅ Add Product
                                </button>
                                <a href="products.php" class="btn btn-secondary" style="padding: 15px 40px; font-size: 1.1rem;">
                                    ❌ Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-calculate final price
        document.getElementById('price').addEventListener('input', calculateFinalPrice);
        document.getElementById('discount_percentage').addEventListener('input', calculateFinalPrice);

        function calculateFinalPrice() {
            const price = parseFloat(document.getElementById('price').value) || 0;
            const discount = parseFloat(document.getElementById('discount_percentage').value) || 0;
            const finalPrice = price - (price * discount / 100);
            
            // You can display this in a preview section if needed
            console.log('Final Price:', finalPrice);
        }

        // Image preview function
        function previewImage(event) {
            const file = event.target.files[0];
            const previewDiv = document.getElementById('imagePreview');
            const preview = document.getElementById('preview');
            
            if (file) {
                // Check file size (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB');
                    event.target.value = '';
                    previewDiv.style.display = 'none';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewDiv.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                previewDiv.style.display = 'none';
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
