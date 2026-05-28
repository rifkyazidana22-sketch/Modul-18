<?php
// Ambil jumlah data untuk statistik
$total_user   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$total_berita = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM news"))[0];
$total_admin  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE level='admin'"))[0];

// Ambil 5 berita terbaru
$berita_terbaru = mysqli_query($conn, "SELECT * FROM news ORDER BY tanggal DESC LIMIT 5");
?>

<div class="container-fluid">
    <h3>📊 Dashboard</h3>
    <hr>

    <!-- Kartu Statistik -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="fas fa-newspaper fa-2x"></i>
                    <div>
                        <div class="fs-4 fw-bold"><?= $total_berita ?></div>
                        <div class="small">Total Berita</div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center small">
                    <a href="index.php?page=berita" class="text-white text-decoration-none">Lihat semua berita</a>
                    <i class="fas fa-arrow-circle-right"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="fas fa-users fa-2x"></i>
                    <div>
                        <div class="fs-4 fw-bold"><?= $total_user ?></div>
                        <div class="small">Total User</div>
                    </div>
                </div>
                <?php if ($_SESSION['level'] == 'admin'): ?>
                <div class="card-footer d-flex justify-content-between align-items-center small">
                    <a href="index.php?page=user" class="text-white text-decoration-none">Lihat semua user</a>
                    <i class="fas fa-arrow-circle-right"></i>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card text-white bg-danger">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="fas fa-user-shield fa-2x"></i>
                    <div>
                        <div class="fs-4 fw-bold"><?= $total_admin ?></div>
                        <div class="small">Total Admin</div>
                    </div>
                </div>
                <div class="card-footer small text-white">
                    <i class="fas fa-info-circle"></i> Akun dengan level admin
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Berita Terbaru -->
    <div class="card">
        <div class="card-header">📰 5 Berita Terbaru</div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($berita_terbaru)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><?= $row['tanggal'] ?></td>
                        <td>
                            <a href="index.php?page=berita&detail=<?= $row['id'] ?>"
                               class="btn btn-info btn-sm">👁️ Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Login -->
    <div class="card mt-4">
        <div class="card-body">
            <h5>👤 Informasi Akun</h5>
            <p class="mb-1">Login sebagai: <strong><?= $_SESSION['username'] ?></strong></p>
            <p class="mb-0">Level:
                <span class="badge <?= $_SESSION['level']=='admin' ? 'bg-danger' : 'bg-primary' ?>">
                    <?= $_SESSION['level'] ?>
                </span>
            </p>
        </div>
    </div>
</div>
