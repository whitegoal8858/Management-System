<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - LEMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .about-hero {
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 20px;
            margin: 20px;
            color: var(--text-primary);
            padding: 60px 20px;
            text-align: center;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }
        
        .about-section {
            padding: 60px 20px;
        }
        
        .about-content {
            max-width: 900px;
            margin: 0 auto;
            line-height: 1.8;
        }
        
        .about-content h2 {
            color: var(--primary-color);
            margin: 30px 0 15px;
            font-size: 2rem;
        }
        
        .about-content p {
            margin-bottom: 20px;
            font-size: 1.1rem;
            color: var(--text-secondary);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        
        .feature-box {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            text-align: center;
            transition: all 0.3s;
        }
        
        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 48px 0 rgba(31, 38, 135, 0.25);
            background: rgba(255, 255, 255, 0.7);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .team-section {
            background: var(--light-bg);
            padding: 60px 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        
        .stat-box {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: var(--text-secondary);
            font-size: 1.1rem;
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
                <li><a href="comparison.php">Compare</a></li>
                <li><a href="about.php" class="active">About</a></li>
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

    <!-- About Hero -->
    <section class="about-hero">
        <div class="container">
            <h1 style="font-size: 3rem; margin-bottom: 20px;">About LEMS</h1>
            <p style="font-size: 1.3rem; max-width: 800px; margin: 0 auto;">
                Laboratory Equipment Management System - Revolutionizing the way educational institutions procure and manage laboratory equipment
            </p>
        </div>
    </section>

    <!-- About Content -->
    <section class="about-section">
        <div class="about-content">
            <h2>🎯 Our Mission</h2>
            <p>
                At LEMS, our mission is to simplify and streamline the laboratory equipment procurement process for educational institutions. 
                We bridge the gap between schools, colleges, universities, and verified vendors to ensure that quality laboratory equipment 
                is accessible, affordable, and delivered efficiently.
            </p>

            <h2>🔬 What We Do</h2>
            <p>
                LEMS is a comprehensive platform that connects educational institutions with verified vendors offering a wide range of 
                laboratory equipment across Chemistry, Physics, Biology, and Computer Science disciplines. Our platform enables:
            </p>
            
            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon">🔍</div>
                    <h3>Easy Product Discovery</h3>
                    <p>Search and filter through thousands of laboratory equipment from multiple categories</p>
                </div>
                
                <div class="feature-box">
                    <div class="feature-icon">⚖️</div>
                    <h3>Price Comparison</h3>
                    <p>Compare prices, specifications, and reviews side-by-side to make informed decisions</p>
                </div>
                
                <div class="feature-box">
                    <div class="feature-icon">📋</div>
                    <h3>Quick Quotations</h3>
                    <p>Generate and request quotations from multiple vendors with just a few clicks</p>
                </div>
                
                <div class="feature-box">
                    <div class="feature-icon">✅</div>
                    <h3>Verified Vendors</h3>
                    <p>All vendors are thoroughly vetted to ensure quality and reliability</p>
                </div>
                
                <div class="feature-box">
                    <div class="feature-icon">💰</div>
                    <h3>Best Prices</h3>
                    <p>Competitive pricing with transparent cost breakdowns including taxes and delivery</p>
                </div>
                
                <div class="feature-box">
                    <div class="feature-icon">⚡</div>
                    <h3>Fast Processing</h3>
                    <p>Streamlined ordering process with quick approval and delivery timelines</p>
                </div>
            </div>

            <h2>💡 Why Choose LEMS?</h2>
            <p>
                Traditional laboratory equipment procurement is often time-consuming, involves multiple vendors, 
                lacks transparency, and requires extensive paperwork. LEMS transforms this experience by providing:
            </p>
            <ul style="font-size: 1.1rem; color: var(--text-secondary); margin-left: 40px;">
                <li>Centralized marketplace for all laboratory equipment needs</li>
                <li>Transparent pricing with no hidden costs</li>
                <li>Quality assurance through vendor verification</li>
                <li>User reviews and ratings for informed decision-making</li>
                <li>Secure payment processing and order tracking</li>
                <li>Dedicated customer support for institutions and vendors</li>
            </ul>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="team-section">
        <div class="container">
            <div class="section-title">
                <h2>Our Impact</h2>
                <p>Numbers that speak for themselves</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Products Listed</div>
                </div>
                
                <div class="stat-box">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Verified Vendors</div>
                </div>
                
                <div class="stat-box">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Institutions Served</div>
                </div>
                
                <div class="stat-box">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Satisfaction Rate</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="about-section">
        <div class="about-content" style="text-align: center;">
            <h2>Ready to Transform Your Lab Equipment Procurement?</h2>
            <p style="font-size: 1.2rem; margin-bottom: 30px;">
                Join hundreds of educational institutions that trust LEMS for their laboratory equipment needs.
            </p>
            <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <a href="products.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">Browse Products</a>
                <a href="vendor/register.php" class="btn btn-secondary" style="padding: 15px 40px; font-size: 1.1rem; background: var(--secondary-color); color: white;">Register as Vendor</a>
            </div>
        </div>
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
