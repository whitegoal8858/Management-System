<aside class="admin-sidebar">
    <div class="sidebar-header">
        <a href="../index.php" class="sidebar-logo">
            <span>🔬</span> LEMS Admin
        </a>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <span class="icon">📊</span> Dashboard
            </a>
        </li>
        <li>
            <a href="vendors.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'vendors.php' ? 'active' : ''; ?>">
                <span class="icon">🏢</span> Manage Vendors
            </a>
        </li>
        <li>
           
        
        </li>
        <li>
            <a href="logout.php">
                <span class="icon">🚪</span> Logout
            </a>
        </li>
    </ul>
</aside>
