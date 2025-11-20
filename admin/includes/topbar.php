<div class="admin-topbar">
    <div class="topbar-left">
        <h2><?php echo ucfirst(str_replace('.php', '', basename($_SERVER['PHP_SELF']))); ?></h2>
    </div>
    <div class="topbar-right">
        <div class="admin-user-info">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
            <div>
                <div class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
    </div>
</div>
