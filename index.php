<?php
require 'koneksi.php';
require 'crypto.php';

// --- PROSES CREATE (TAMBAH DATA) ---
if (isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $isi_rahasia = encryptData($_POST['isi_rahasia']); // Enkripsi sebelum simpan

    $stmt = mysqli_prepare($conn, "INSERT INTO catatan (judul, isi_rahasia) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $judul, $isi_rahasia);
    mysqli_stmt_execute($stmt);
    header("Location: index.php");
    exit;
}

// --- PROSES UPDATE (UBAH DATA) ---
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $judul = $_POST['judul'];
    $isi_rahasia = encryptData($_POST['isi_rahasia']); // Enkripsi ulang data baru

    $stmt = mysqli_prepare($conn, "UPDATE catatan SET judul = ?, isi_rahasia = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $judul, $isi_rahasia, $id);
    mysqli_stmt_execute($stmt);
    header("Location: index.php");
    exit;
}

// --- PROSES DELETE (HAPUS DATA) ---
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM catatan WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: index.php");
    exit;
}

// --- AMBIL DATA UNTUK FORM EDIT ---
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM catatan WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($result);
    if ($editData) {
        // Dekripsi agar bisa dibaca & diubah di form
        $editData['isi_dekripsi'] = decryptData($editData['isi_rahasia']);
    }
}

// --- PROSES READ (AMBIL SEMUA DATA) ---
$query = mysqli_query($conn, "SELECT * FROM catatan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD MySQL + Kriptografi Stream XOR</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; background: #f9f9f9; }
        h2 { color: #333; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        input[type="text"], textarea { width: 100%; padding: 8px; margin: 8px 0 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button, .btn { padding: 8px 14px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #007bff; color: #fff; }
        .btn-warning { background: #ffc107; color: #000; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-secondary { background: #6c757d; color: #fff; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: top; }
        th { background: #f1f1f1; }
        code { background: #eee; padding: 2px 5px; border-radius: 3px; word-break: break-all; font-size: 12px; color: #c7254e; }
    </style>
</head>
<body>

    <h2>Simulasi CRUD MySQL dengan Kriptografi Stream XOR</h2>

    <div class="card">
        <h3><?= $editData ? 'Edit Catatan Rahasia' : 'Tambah Catatan Rahasia' ?></h3>
        <form method="POST" action="">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <?php endif; ?>

            <label>Judul (Disimpan Normal):</label>
            <input type="text" name="judul" required value="<?= $editData ? htmlspecialchars($editData['judul']) : '' ?>" placeholder="Contoh: Akun Bank / Catatan Pribadi">

            <label>Isi Rahasia (Akan Dienkripsi dengan Stream XOR):</label>
            <textarea name="isi_rahasia" rows="3" required placeholder="Masukkan teks rahasia..."><?= $editData ? htmlspecialchars($editData['isi_dekripsi']) : '' ?></textarea>

            <?php if ($editData): ?>
                <button type="submit" name="update" class="btn-warning">Update Data</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah" class="btn-primary">Simpan & Enkripsi</button>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Catatan</h3>
        <table>
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="20%">Judul</th>
                    <th width="30%">Ciphertext (Tersimpan di MySQL)</th>
                    <th width="30%">Plaintext (Hasil Dekripsi XOR)</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['judul']) ?></td>
                            <td><code><?= htmlspecialchars($row['isi_rahasia']) ?></code></td>
                            <td><?= nl2br(htmlspecialchars(decryptData($row['isi_rahasia']))) ?></td>
                            <td>
                                <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
                                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">Belum ada data. Silakan tambahkan catatan baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>