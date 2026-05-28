<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-cog"></i>
        <span>Admin Panel</span>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Main Menu</div>

        <a href="index.php?page=dashboard" class="<?= ($page=='dashboard') ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>

        <?php if ($_SESSION['level'] == 'admin'): ?>
        <a href="index.php?page=user" class="<?= ($page=='user') ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Manajemen User
        </a>
        <?php endif; ?>

        <a href="index.php?page=berita" class="<?= ($page=='berita') ? 'active' : '' ?>">
            <i class="fas fa-newspaper"></i> Berita
        </a>

        <hr>

        <div class="menu-label">Akun</div>
        <a href="logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>