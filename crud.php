<?php
session_start();
if (!isset($_SESSION['loggedin']) && (!isset($_COOKIE['user']) || $_COOKIE['user'] != 'admin')) {
    header('Location: login.php'); exit;
}

$conn = new mysqli('localhost', 'root', '', 'siswa_db');
if ($conn->connect_error) die('Koneksi gagal');

// CREATE
if (isset($_POST['simpan'])) {
    $nama = $conn->real_escape_string($_POST['nama']);
    $kelas = $conn->real_escape_string($_POST['kelas']);
    $nilai = $_POST['nilai'];
    $conn->query("INSERT INTO siswa (nama, kelas, nilai) VALUES ('$nama', '$kelas', $nilai)");
    header('Location: crud.php'); exit;
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $conn->real_escape_string($_POST['nama']);
    $kelas = $conn->real_escape_string($_POST['kelas']);
    $nilai = $_POST['nilai'];
    $conn->query("UPDATE siswa SET nama='$nama', kelas='$kelas', nilai=$nilai WHERE id=$id");
    header('Location: crud.php'); exit;
}

// DELETE
if (isset($_GET['hapus'])) {
    $conn->query("DELETE FROM siswa WHERE id={$_GET['hapus']}");
    header('Location: crud.php'); exit;
}

$result = $conn->query("SELECT * FROM siswa ORDER BY id DESC");
$edit = null;
if (isset($_GET['edit'])) {
    $edit_result = $conn->query("SELECT * FROM siswa WHERE id={$_GET['edit']}");
    $edit = $edit_result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Data Siswa</h2>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>

        <!-- Form Tambah/Edit -->
        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">
                <h5><?= $edit ? 'Edit Siswa' : 'Tambah Siswa Baru' ?></h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="nama" value="<?= $edit['nama'] ?? '' ?>" placeholder="Nama Siswa" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="kelas" value="<?= $edit['kelas'] ?? '' ?>" placeholder="Kelas" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control" name="nilai" value="<?= $edit['nilai'] ?? '' ?>" placeholder="Nilai" min="0" max="100" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <?php if ($edit): ?>
                                <button type="submit" name="update" class="btn btn-success me-2">Update</button>
                                <a href="crud.php" class="btn btn-secondary">Batal</a>
                            <?php else: ?>
                                <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5>Daftar Siswa (<?= $result->num_rows ?>)</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Nilai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['kelas']) ?></td>
                                <td><span class="badge <?= $row['nilai'] >= 70 ? 'bg-success' : 'bg-warning' ?>"><?= $row['nilai'] ?></span></td>
                                <td>
                                    <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus <?= $row['nama'] ?>?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
