<?php
session_start();
require_once '../config/database.php';

if (isset($_SESSION['vendor_id'])) {
    header('Location: dashboard.php');
    exit();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company_name = $_POST['company_name'];
    $contact_person = $_POST['contact_person'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];
    $gst_number = $_POST['gst_number'] ?? null;
    
    $conn = getDBConnection();
    
    // Check if email already exists
    $check_query = "SELECT * FROM vendors WHERE email = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $error = "Email already registered";
    } else {
        $insert_query = "INSERT INTO vendors (company_name, contact_person, email, password, phone, 
                         address, city, state, pincode, gst_number, status) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("ssssssssss", $company_name, $contact_person, $email, $password, $phone, 
                         $address, $city, $state, $pincode, $gst_number);
        
        if ($stmt->execute()) {
            $message = "Registration successful! Please wait for admin approval.";
            header("refresh:3;url=login.php");
        } else {
            $error = "Registration failed: " . $conn->error;
        }
    }
    
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Registration - LEMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .register-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 20px;
        }
        
        .register-box {
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .register-logo {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .register-header h1 {
            font-size: 2rem;
            color: var(--text-primary);
            margin-bottom: 10px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }
        
        .btn-register {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .section-title {
            font-size: 1.3rem;
            color: #7c3aed;
            margin: 30px 0 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border-color);
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-box">
            <div class="register-header">
                <div class="register-logo">🏢</div>
                <h1>Vendor Registration</h1>
                <p style="color: var(--text-secondary);">Join LEMS and start selling laboratory equipment</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success">✅ <?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error">❌ <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="section-title">🏢 Company Information</div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="company_name">Company Name *</label>
                        <input type="text" id="company_name" name="company_name" required 
                               placeholder="Enter company name">
                    </div>
                    <div class="form-group">
                        <label for="contact_person">Contact Person *</label>
                        <input type="text" id="contact_person" name="contact_person" required 
                               placeholder="Enter contact person name">
                    </div>
                </div>

                <div class="section-title">📧 Contact Information</div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required 
                               placeholder="Enter email address">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required 
                               placeholder="Enter phone number">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required minlength="6"
                           placeholder="Create a strong password (min 6 characters)">
                </div>

                <div class="section-title">📍 Address Information</div>
                
                <div class="form-group">
                    <label for="address">Address *</label>
                    <textarea id="address" name="address" required rows="3" 
                              placeholder="Enter complete address"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" required 
                               placeholder="Enter city">
                    </div>
                    <div class="form-group">
                        <label for="state">State *</label>
                        <input type="text" id="state" name="state" required 
                               placeholder="Enter state">
                    </div>
                    <div class="form-group">
                        <label for="pincode">Pincode *</label>
                        <input type="text" id="pincode" name="pincode" required 
                               placeholder="Enter pincode">
                    </div>
                </div>

                <div class="section-title">📄 Business Information (Optional)</div>
                
                <div class="form-group">
                    <label for="gst_number">GST Number</label>
                    <input type="text" id="gst_number" name="gst_number" 
                           placeholder="Enter GST number (if applicable)">
                </div>

                <button type="submit" class="btn-register">✅ Register as Vendor</button>

                <div style="text-align: center; margin-top: 25px; padding-top: 25px; border-top: 1px solid var(--border-color);">
                    <p>Already have an account? <a href="login.php" style="color: #7c3aed; font-weight: 600;">Login here</a></p>
                    <p style="margin-top: 10px;"><a href="../index.php" style="color: #7c3aed; font-weight: 600;">← Back to Home</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
