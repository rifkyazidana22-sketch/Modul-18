<?php
session_start();
include 'koneksi.php';

// Cek kalau belum login, tendang ke halaman login
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Tentukan halaman yang mau ditampilkan
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Whitelist halaman yang boleh diakses
if ($_SESSION['level'] == 'admin') {
    $allowed = ['dashboard', 'user', 'berita'];
} else {
    $allowed = ['dashboard', 'berita'];
}

// Kalau halamannya ga ada di whitelist, balik ke dashboard
if (!in_array($page, $allowed)) {
    $page = 'dashboard';
}
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <span class="page-title">
            <?php
            $titles = [
                'dashboard' => '📊 Dashboard',
                'user'      => '👤 Manajemen User',
                'berita'    => '📰 Berita'
            ];
            echo $titles[$page] ?? 'Dashboard';
            ?>
        </span>
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <?= htmlspecialchars($_SESSION['username']) ?>
            <span class="badge <?= $_SESSION['level']=='admin' ? 'bg-danger' : 'bg-primary' ?>">
                <?= $_SESSION['level'] ?>
            </span>
        </div>
    </div>
    <div class="content">
        <?php include "pages/{$page}.php"; ?>
    </div>
    <?php include 'templates/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
