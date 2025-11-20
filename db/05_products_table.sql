-- Products Table
-- Stores all lab equipment products listed by vendors

USE lems_db;

CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    vendor_id INT NOT NULL,
    category_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_code VARCHAR(100),
    brand VARCHAR(100),
    model_number VARCHAR(100),
    description TEXT,
    specifications JSON,
    
    -- Pricing Information
    price DECIMAL(10,2) NOT NULL,
    discount_percentage DECIMAL(5,2) DEFAULT 0.00,
    final_price DECIMAL(10,2) GENERATED ALWAYS AS (price - (price * discount_percentage / 100)) STORED,
    tax_percentage DECIMAL(5,2) DEFAULT 18.00,
    
    -- Computer System Specific Fields
    processor VARCHAR(100),
    ram VARCHAR(50),
    storage VARCHAR(100),
    graphics_card VARCHAR(100),
    
    -- Stock Information
    stock_quantity INT DEFAULT 0,
    minimum_order_quantity INT DEFAULT 1,
    stock_status ENUM('in_stock', 'out_of_stock', 'limited_stock') DEFAULT 'in_stock',
    
    -- Product Images
    primary_image VARCHAR(255),
    image_gallery JSON,
    
    -- Additional Information
    warranty_period VARCHAR(50),
    delivery_time VARCHAR(50),
    return_policy TEXT,
    
    -- Ratings and Reviews
    average_rating DECIMAL(3,2) DEFAULT 0.00,
    total_reviews INT DEFAULT 0,
    
    -- Status and Trending
    is_trending BOOLEAN DEFAULT FALSE,
    is_featured BOOLEAN DEFAULT FALSE,
    views_count INT DEFAULT 0,
    
    status ENUM('active', 'inactive', 'pending', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (vendor_id) REFERENCES vendors(vendor_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE RESTRICT,
    
    INDEX idx_vendor (vendor_id),
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_price (price),
    INDEX idx_trending (is_trending),
    INDEX idx_featured (is_featured),
    FULLTEXT idx_search (product_name, brand, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
