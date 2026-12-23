# Lab Equipment Management System (LEMS)

## 🔬 Project Overview

LEMS is a comprehensive web-based platform designed to streamline laboratory equipment procurement for educational institutions. The system connects universities with lab equipment vendors, enabling price comparison, quotation generation, and efficient procurement management.

## ✨ Features

### For Universities/Procurement Officers:
- 🔍 Search and browse lab equipment across multiple categories
- 💰 Compare prices from different vendors
- ⚖️ Side-by-side product comparison
- 📊 Generate consolidated quotations
- ❤️ Wishlist functionality
- 🎯 Filter by subject (Chemistry, Physics, Biology, Computer Science)
- ⭐ View product ratings and reviews

### For Vendors/Sellers:
- 🏢 Vendor registration and profile management
- ➕ Add and manage products
- 📦 Inventory management
- 📈 Dashboard with statistics
- 🛒 Order tracking
- 💼 Product listing with detailed specifications
- 🖼️ Image upload support

### Admin Features:
- ✅ Approve/reject vendor registrations
- 📋 Manage categories and products
- 👥 User management
- 📊 System analytics

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Server**: XAMPP/WAMP (Apache + MySQL)
- **Design**: Responsive, Modern UI with Gradient Themes

## 📋 Installation Guide

### Prerequisites:
- XAMPP/WAMP Server installed
- Web browser (Chrome, Firefox, Edge)
- Text editor (VS Code recommended)

### Step 1: Setup Files
1. Copy the entire project folder to your `htdocs` directory
   ```
   C:\xampp\htdocs\Laboraty Management Systems\
   ```

### Step 2: Database Setup
1. Start XAMPP Control Panel
2. Start **Apache** and **MySQL** services
3. Open phpMyAdmin: `http://localhost/phpmyadmin`
4. Execute SQL files in order from the `db` folder:
   - `01_create_database.sql`
   - `02_users_table.sql`
   - `03_vendors_table.sql`
   - `04_categories_table.sql`
   - `05_products_table.sql`
   - `06_quotations_table.sql`
   - `07_comparison_wishlist_tables.sql`

### Step 3: Configuration
1. Check `config/database.php` for database settings:
   - Host: `localhost`
   - Username: `root`
   - Password: `` (empty by default)
   - Database: `lems_db`

### Step 4: Access the System
1. Open browser and navigate to:
   ```
   http://localhost/Laboraty Management Systems/
   ```

## 👥 Default Login Credentials

### Admin:
- Email: `admin@lems.com`
- Password: `admin123`

### Test Vendor:
Register a new vendor account through: `http://localhost/Laboraty Management Systems/vendor/register.php`

## 📁 Project Structure

```
Laboraty Management Systems/
│
├── assets/
│   ├── css/
│   │   ├── style.css          # Main stylesheet
│   │   └── vendor.css         # Vendor panel styles
│   ├── js/
│   │   └── main.js            # JavaScript functions
│   └── images/                # Image assets
│
├── config/
│   └── database.php           # Database configuration
│
├── db/
│   ├── 01_create_database.sql
│   ├── 02_users_table.sql
│   ├── 03_vendors_table.sql
│   ├── 04_categories_table.sql
│   ├── 05_products_table.sql
│   ├── 06_quotations_table.sql
│   ├── 07_comparison_wishlist_tables.sql
│   └── README.md
│
├── vendor/
│   ├── dashboard.php          # Vendor dashboard
│   ├── add-product.php        # Add new product
│   ├── login.php              # Vendor login
│   ├── register.php           # Vendor registration
│   └── logout.php             # Logout
│
├── api/
│   ├── get_products.php       # Fetch products API
│   ├── add_to_wishlist.php    # Wishlist API
│   └── vendor/
│       └── delete_product.php # Delete product API
│
├── index.php                  # Homepage
├── products.php               # Products listing page
└── README.md                  # This file
```

## 🎯 Key Functionalities

### 1. Product Catalog
- Comprehensive listing of lab equipment
- Category-wise organization
- Search and filter capabilities
- Detailed product specifications

### 2. Vendor Management
- Self-registration system
- Admin approval workflow
- Product management dashboard
- Real-time inventory updates

### 3. Comparison Engine
- Compare up to 4 products simultaneously
- Side-by-side specification comparison
- Price comparison across vendors

### 4. Quotation System
- Automatic quotation generation
- Multi-product quotations
- Vendor selection
- Order tracking

## 🔧 Database Schema

### Main Tables:
1. **users** - University procurement officers and admin users
2. **vendors** - Lab equipment sellers/vendors
3. **categories** - Equipment categories (27 pre-populated)
4. **products** - All lab equipment products
5. **quotations** - Quotation requests
6. **quotation_items** - Individual products in quotations
7. **wishlist** - User wishlists
8. **product_comparisons** - Saved comparisons
9. **product_reviews** - Product ratings and reviews

## 🎨 UI Features

- **Responsive Design**: Works on desktop, tablet, and mobile
- **Modern Gradients**: Beautiful purple and blue gradient themes
- **Interactive Elements**: Hover effects, animations, transitions
- **Icon-based Navigation**: Emoji icons for better UX
- **Card-based Layout**: Clean and organized product display
- **Dashboard Analytics**: Visual statistics and charts

## 📱 Pages Included

### Public Pages:
- Homepage with featured products
- Products listing with filters
- Product details (to be implemented)
- Categories page (to be implemented)
- About/Contact pages (to be implemented)

### Vendor Panel:
- Dashboard with statistics
- Product management
- Add/Edit products
- Profile settings
- Order management

### Admin Panel:
- (To be implemented)
- Vendor approval
- Product moderation
- User management
- System settings

## 🚀 Future Enhancements

1. Payment gateway integration
2. Email notifications
3. Advanced analytics
4. Bulk product upload (CSV)
5. Mobile app
6. Delivery tracking
7. Vendor ratings
8. Product recommendations (AI/ML)

## 📞 Support

For issues or questions:
- Email: info@lems.com
- Phone: +91-1234567890

## 📄 License

This project is developed for educational purposes as part of college project work.

## 👨‍💻 Development Team

College Project - Lab Equipment Management System
Developed with ❤️ using PHP, MySQL, HTML, CSS, and JavaScript

---

## ⚠️ Important Notes

1. Change default admin password after first login
2. Configure email settings for notifications
3. Set up proper file upload permissions
4. Implement security measures for production use
5. Regular database backups recommended
6. Update vendor registration approval workflow

## 🎓 Project Requirements Met

✅ Centralized online platform for lab equipment.
✅ Price and technology comparison features.
✅ Quotation generation system.
✅ Vendor management.
✅ Category-wise equipment listing.
✅ Search and filter functionalities.
✅ Responsive web design.
✅ Database with comprehensive schema.
✅ User registration and authentication.
✅ Modern, professional UI/UX.

---

**Last Updated**: November 2026
**Version**: 1.0.1
