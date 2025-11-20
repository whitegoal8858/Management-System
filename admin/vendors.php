<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../admin-login.php');
    exit();
}

require_once '../config/database.php';
$conn = getDBConnection();

$message = '';
$error = '';

// Handle vendor actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $vendor_id = $_POST['vendor_id'] ?? 0;
    
    if ($vendor_id > 0) {
        switch ($action) {
            case 'approve':
                $stmt = $conn->prepare("UPDATE vendors SET status = 'active' WHERE vendor_id = ?");
                $stmt->bind_param("i", $vendor_id);
                if ($stmt->execute()) {
                    $message = "Vendor approved successfully!";
                }
                break;
                
            case 'suspend':
                $stmt = $conn->prepare("UPDATE vendors SET status = 'suspended' WHERE vendor_id = ?");
                $stmt->bind_param("i", $vendor_id);
                if ($stmt->execute()) {
                    $message = "Vendor suspended successfully!";
                }
                break;
                
            case 'delete':
                $stmt = $conn->prepare("DELETE FROM vendors WHERE vendor_id = ?");
                $stmt->bind_param("i", $vendor_id);
                if ($stmt->execute()) {
                    $message = "Vendor deleted successfully!";
                } else {
                    $error = "Error deleting vendor. They may have associated products.";
                }
                break;
        }
    }
}

// Get filter
$status_filter = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

// Build query
$query = "SELECT * FROM vendors WHERE 1=1";
$params = [];
$types = '';

if ($status_filter !== 'all') {
    $query .= " AND status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

if (!empty($search)) {
    $query .= " AND (company_name LIKE ? OR email LIKE ? OR contact_person LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= 'sss';
}

$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$vendors = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vendors - LEMS Admin</title>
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
            
            <!-- Content -->
            <div class="admin-content">
                <div class="page-header">
                    <h1>🏢 Manage Vendors</h1>
                    <p>Approve, suspend, or remove vendor accounts</p>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        ✅ <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error" style="margin-bottom: 20px;">
                        ❌ <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Filters -->
                <div class="content-card" style="margin-bottom: 25px;">
                    <div class="card-body" style="padding: 20px;">
                        <form method="GET" action="" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 250px;">
                                <input type="text" name="search" placeholder="Search vendors..." 
                                       value="<?php echo htmlspecialchars($search); ?>"
                                       style="width: 100%; padding: 10px 15px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.5);">
                            </div>
                            <select name="status" style="padding: 10px 15px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.5);">
                                <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Status</option>
                                <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="suspended" <?php echo $status_filter === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                            </select>
                            <button type="submit" class="btn-action" style="background: rgba(255,255,255,0.8); padding: 10px 20px;">
                                🔍 Search
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Vendors Table -->
                <div class="content-card">
                    <div class="card-body">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Company Name</th>
                                    <th>Contact Person</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($vendor = $vendors->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong>#<?php echo $vendor['vendor_id']; ?></strong></td>
                                        <td><strong><?php echo htmlspecialchars($vendor['company_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($vendor['contact_person']); ?></td>
                                        <td><?php echo htmlspecialchars($vendor['email']); ?></td>
                                        <td><?php echo htmlspecialchars($vendor['phone']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $vendor['status']; ?>">
                                                <?php echo ucfirst($vendor['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($vendor['created_at'])); ?></td>
                                        <td>
                                            <?php if ($vendor['status'] === 'pending'): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="vendor_id" value="<?php echo $vendor['vendor_id']; ?>">
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="btn-action btn-approve" onclick="return confirm('Approve this vendor?')">
                                                        ✅ Approve
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            
                                            <?php if ($vendor['status'] === 'active'): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="vendor_id" value="<?php echo $vendor['vendor_id']; ?>">
                                                    <input type="hidden" name="action" value="suspend">
                                                    <button type="submit" class="btn-action btn-suspend" onclick="return confirm('Suspend this vendor?')">
                                                        ⏸️ Suspend
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            
                                            <?php if ($vendor['status'] === 'suspended'): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="vendor_id" value="<?php echo $vendor['vendor_id']; ?>">
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="btn-action btn-approve" onclick="return confirm('Activate this vendor?')">
                                                        ✅ Activate
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="vendor_id" value="<?php echo $vendor['vendor_id']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="btn-action btn-reject" onclick="return confirm('Delete this vendor permanently?')">
                                                    🗑️ Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
