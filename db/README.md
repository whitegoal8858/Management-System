# Database Setup Instructions

## Lab Equipment Management System (LEMS) - Database Schema

### Installation Steps:

1. **Open phpMyAdmin** in your browser (usually http://localhost/phpmyadmin)

2. **Execute SQL files in order:**
   - Click on "SQL" tab in phpMyAdmin
   - Copy and paste the content from each file in this order:
   
   ```
   01_create_database.sql     - Creates the main database
   02_users_table.sql         - Creates users table
   03_vendors_table.sql       - Creates vendors/sellers table
   04_categories_table.sql    - Creates categories with default data
   05_products_table.sql      - Creates products table
   06_quotations_table.sql    - Creates quotations and quotation_items tables
   07_comparison_wishlist_tables.sql - Creates comparison, wishlist, reviews tables
   ```

3. **Verify Installation:**
   - Check if `lems_db` database is created
   - Verify all 11 tables are present:
     * users
     * vendors
     * categories
     * products
     * quotations
     * quotation_items
     * product_comparisons
     * wishlist
     * product_reviews

### Default Admin Login:
- **Email:** admin@lems.com
- **Password:** admin123

### Database Configuration:
- Edit `config/database.php` if you need to change:
  - Database host (default: localhost)
  - Database username (default: root)
  - Database password (default: empty)
  - Database name (default: lems_db)

### Table Structure:

#### Users Table
- Stores university procurement officers and admin users
- Fields: user credentials, university info, role, status

#### Vendors Table
- Stores lab equipment vendor/seller information
- Fields: company details, contact info, business credentials, ratings

#### Categories Table
- Equipment categories by subject (Chemistry, Physics, Biology, Computer Science)
- Pre-populated with 27 default categories

#### Products Table
- All lab equipment products with complete details
- Supports computer system specifications (processor, RAM, storage, GPU)
- Includes pricing, stock, images, ratings

#### Quotations Tables
- quotations: Main quotation requests
- quotation_items: Individual products in each quotation

#### Additional Tables
- product_comparisons: Save product comparisons
- wishlist: User wishlists
- product_reviews: Product ratings and reviews
