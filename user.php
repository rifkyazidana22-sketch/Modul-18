<?php
include 'koneksi.php';

// Cek kalau bukan admin, tendang!
if ($_SESSION['level'] != 'admin') {
    header('Location: index.php?page=dashboard');
    exit();
}

// Proses DELETE
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    // Cegah admin hapus dirinya sendiri
    $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT username FROM users WHERE id=$id"));
    if ($cek && $cek['username'] == $_SESSION['username']) {
        header('Location: index.php?page=user&msg=self_delete');
        exit();
    }
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    header('Location: index.php?page=user&msg=hapus');
    exit();
}

// Proses INSERT
if (isset($_POST['tambah'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = MD5($_POST['password']);
    $level    = mysqli_real_escape_string($conn, $_POST['level']);

    // Cek username sudah ada
    $cek = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE username='$username'"));
    if ($cek > 0) {
        header('Location: index.php?page=user&msg=duplikat');
    } else {
        mysqli_query($conn, "INSERT INTO users (username, password, level) VALUES ('$username', '$password', '$level')");
        header('Location: index.php?page=user&msg=tambah');
    }
    exit();
}

// Proses EDIT - ambil data lama
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}

// Proses UPDATE
if (isset($_POST['update'])) {
    $id       = (int)$_POST['id'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $level    = mysqli_real_escape_string($conn, $_POST['level']);

    // Cek username duplikat (kecuali id sendiri)
    $cek = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE username='$username' AND id!=$id"));
    if ($cek > 0) {
        header('Location: index.php?page=user&msg=duplikat');
        exit();
    }

    if (!empty($_POST['password'])) {
        $password = MD5($_POST['password']);
        mysqli_query($conn, "UPDATE users SET username='$username', password='$password', level='$level' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE users SET username='$username', level='$level' WHERE id=$id");
    }
    header('Location: index.php?page=user&msg=update');
    exit();
}

// Ambil semua data user
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY level ASC, username ASC");
?>

<div class="container-fluid">
    <h3>👤 Manajemen User</h3>
    <hr>

    <!-- Notifikasi -->
    <?php if (isset($_GET['msg'])): ?>
        <?php $msgs = [
            'tambah'      => ['success', '✅ User berhasil ditambahkan!'],
            'update'      => ['success', '✅ User berhasil diperbarui!'],
            'hapus'       => ['success', '✅ User berhasil dihapus!'],
            'duplikat'    => ['warning', '⚠️ Username sudah digunakan, coba username lain!'],
            'self_delete' => ['danger',  '❌ Tidak bisa menghapus akun yang sedang digunakan!'],
        ]; ?>
        <?php if (isset($msgs[$_GET['msg']])): ?>
        <div class="alert alert-<?= $msgs[$_GET['msg']][0] ?> alert-dismissible fade show" role="alert">
            <?= $msgs[$_GET['msg']][1] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Form Tambah / Edit -->
    <div class="card mb-4">
        <div class="card-header">
            <?= $edit_data ? '✏️ Edit User' : '➕ Tambah User' ?>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" class="form-control"
                               value="<?= $edit_data ? htmlspecialchars($edit_data['username']) : '' ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">
                            Password <?= $edit_data ? '<small class="text-muted fw-normal">(kosongkan jika tidak diubah)</small>' : '' ?>
                        </label>
                        <input type="password" name="password" class="form-control"
                               placeholder="<?= $edit_data ? 'Isi untuk mengubah password' : 'Masukkan password' ?>"
                               <?= $edit_data ? '' : 'required' ?>>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Level</label>
                        <select name="level" class="form-select">
                            <option value="admin" <?= ($edit_data && $edit_data['level']=='admin') ? 'selected' : '' ?>>Admin</option>
                            <option value="user"  <?= ($edit_data && $edit_data['level']=='user')  ? 'selected' : '' ?>>User</option>
                        </select>
                    </div>
                </div>

                <?php if ($edit_data): ?>
                    <button type="submit" name="update" class="btn btn-warning">💾 Update</button>
                    <a href="index.php?page=user" class="btn btn-secondary">❌ Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-primary">➕ Tambah User</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Tabel Data User -->
    <div class="card">
        <div class="card-header">📋 Data User (<?= mysqli_num_rows($result) ?> user)</div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Level</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?= htmlspecialchars($row['username']) ?>
                            <?php if ($row['username'] == $_SESSION['username']): ?>
                                <span class="badge bg-secondary">Anda</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $row['level']=='admin' ? 'bg-danger' : 'bg-primary' ?>">
                                <?= $row['level'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="index.php?page=user&edit=<?= $row['id'] ?>"
                               class="btn btn-warning btn-sm">✏️ Edit</a>
                            <?php if ($row['username'] != $_SESSION['username']): ?>
                            <a href="index.php?page=user&hapus=<?= $row['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($row['username']) ?>?')">🗑️ Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
