<?php
include 'koneksi.php';

// Proses DETAIL
if (isset($_GET['detail'])) {
    $id = (int)$_GET['detail'];
    $result_detail = mysqli_query($conn, "SELECT * FROM news WHERE id=$id");
    $detail = mysqli_fetch_assoc($result_detail);
    ?>
    <div class="container-fluid">
        <h3>👁️ Detail Berita</h3>
        <hr>
        <div class="card">
            <div class="card-body">
                <h4><?= htmlspecialchars($detail['judul']) ?></h4>
                <p class="text-muted">📅 <?= $detail['tanggal'] ?></p>
                <hr>
                <p><?= nl2br(htmlspecialchars($detail['isi'])) ?></p>
                <a href="index.php?page=berita" class="btn btn-secondary">⬅️ Kembali</a>
            </div>
        </div>
    </div>
    <?php
    exit();
}

// Proses DELETE (admin only)
if (isset($_GET['hapus']) && $_SESSION['level'] == 'admin') {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM news WHERE id=$id");
    header('Location: index.php?page=berita&msg=hapus');
    exit();
}

// Proses INSERT (admin only)
if (isset($_POST['tambah']) && $_SESSION['level'] == 'admin') {
    $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi     = mysqli_real_escape_string($conn, $_POST['isi']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    mysqli_query($conn, "INSERT INTO news (judul, isi, tanggal) VALUES ('$judul', '$isi', '$tanggal')");
    header('Location: index.php?page=berita&msg=tambah');
    exit();
}

// Proses EDIT - ambil data lama
$edit_data = null;
if (isset($_GET['edit']) && $_SESSION['level'] == 'admin') {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM news WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}

// Proses UPDATE (admin only)
if (isset($_POST['update']) && $_SESSION['level'] == 'admin') {
    $id      = (int)$_POST['id'];
    $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi     = mysqli_real_escape_string($conn, $_POST['isi']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    mysqli_query($conn, "UPDATE news SET judul='$judul', isi='$isi', tanggal='$tanggal' WHERE id=$id");
    header('Location: index.php?page=berita&msg=update');
    exit();
}

// Ambil semua data berita
$result = mysqli_query($conn, "SELECT * FROM news ORDER BY tanggal DESC");
?>

<div class="container-fluid">
    <h3>📰 Halaman Berita</h3>
    <hr>

    <!-- Notifikasi -->
    <?php if (isset($_GET['msg'])): ?>
        <?php $msgs = ['tambah'=>'✅ Berita berhasil ditambahkan!','update'=>'✅ Berita berhasil diperbarui!','hapus'=>'✅ Berita berhasil dihapus!']; ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $msgs[$_GET['msg']] ?? '' ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($_SESSION['level'] == 'admin'): ?>
    <!-- Form Tambah / Edit -->
    <div class="card mb-4">
        <div class="card-header">
            <?= $edit_data ? '✏️ Edit Berita' : '➕ Tambah Berita' ?>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-bold">Judul</label>
                    <input type="text" name="judul" class="form-control"
                           value="<?= $edit_data ? htmlspecialchars($edit_data['judul']) : '' ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Isi Berita</label>
                    <textarea name="isi" class="form-control" rows="4" required><?= $edit_data ? htmlspecialchars($edit_data['isi']) : '' ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                           value="<?= $edit_data ? $edit_data['tanggal'] : date('Y-m-d') ?>" required>
                </div>

                <?php if ($edit_data): ?>
                    <button type="submit" name="update" class="btn btn-warning">💾 Update</button>
                    <a href="index.php?page=berita" class="btn btn-secondary">❌ Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-primary">➕ Tambah Berita</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tabel Data Berita -->
    <div class="card">
        <div class="card-header">📋 Data Berita (<?= mysqli_num_rows($result) ?> berita)</div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Isi (Ringkasan)</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><?= htmlspecialchars(substr($row['isi'], 0, 60)) ?>...</td>
                        <td><?= $row['tanggal'] ?></td>
                        <td>
                            <a href="index.php?page=berita&detail=<?= $row['id'] ?>"
                               class="btn btn-info btn-sm">👁️ Detail</a>

                            <?php if ($_SESSION['level'] == 'admin'): ?>
                            <a href="index.php?page=berita&edit=<?= $row['id'] ?>"
                               class="btn btn-warning btn-sm">✏️ Edit</a>
                            <a href="index.php?page=berita&hapus=<?= $row['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus berita ini?')">🗑️ Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if (mysqli_num_rows($result) == 0): ?>
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data berita.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
