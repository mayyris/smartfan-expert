
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

$error = "";

// Tambah solusi
if (isset($_POST['tambah'])) {
    $id_kerusakan = $_POST['id_kerusakan'];
    $deskripsi = trim($_POST['deskripsi_solusi']);
    $panduan = trim($_POST['panduan_pembersihan']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO solusi (id_kerusakan, deskripsi_solusi, panduan_pembersihan)
         VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss",
        $id_kerusakan, $deskripsi, $panduan);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: data_solusi.php?pesan=tambah");
        exit;
    } else {
        $error = "Gagal menambahkan solusi. Periksa kembali data.";
    }
}

// Edit solusi
if (isset($_POST['edit'])) {
    $id_solusi = (int) $_POST['id_solusi'];
    $id_kerusakan = $_POST['id_kerusakan'];
    $deskripsi = trim($_POST['deskripsi_solusi']);
    $panduan = trim($_POST['panduan_pembersihan']);

    $stmt = mysqli_prepare($conn,
        "UPDATE solusi SET id_kerusakan=?, deskripsi_solusi=?,
         panduan_pembersihan=? WHERE id_solusi=?");

    mysqli_stmt_bind_param($stmt, "sssi",
        $id_kerusakan, $deskripsi, $panduan, $id_solusi);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: data_solusi.php?pesan=edit");
        exit;
    } else {
        $error = "Gagal memperbarui solusi.";
    }
}

// Hapus solusi
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id_solusi'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM solusi WHERE id_solusi=?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: data_solusi.php?pesan=hapus");
        exit;
    } else {
        $error = "Gagal menghapus solusi.";
    }
}

// Ambil data untuk diedit
$data_edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM solusi WHERE id_solusi=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $data_edit = mysqli_fetch_assoc($hasil);
}

// Ambil daftar kerusakan
$data_kerusakan = mysqli_query($conn,
    "SELECT * FROM kerusakan ORDER BY id_kerusakan ASC");

// Ambil seluruh solusi
$data = mysqli_query($conn, "
    SELECT s.*, k.nama_kerusakan
    FROM solusi s
    LEFT JOIN kerusakan k ON s.id_kerusakan = k.id_kerusakan
    ORDER BY s.id_solusi ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Solusi - SmartFan Expert</title>
<link rel="stylesheet" href="assets/css/pastel-theme.css?v=1">

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f3f6fc;
    color: #243247;
}

header {
    background: linear-gradient(120deg, #102a43, #176b87, #1597ad);
    color: white;
    padding: 30px 6%;
}

header h2 {
    margin: 0 0 8px;
    font-size: 25px;
}

header p {
    margin: 0;
    color: #d8f3fa;
    font-size: 14px;
}

.container {
    width: 90%;
    max-width: 1150px;
    margin: 35px auto;
}

.btn {
    display: inline-block;
    padding: 11px 18px;
    background: #176b87;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

.btn:hover {
    background: #10536c;
}

.box {
    background: white;
    padding: 27px;
    border-radius: 14px;
    margin-top: 25px;
    margin-bottom: 25px;
    box-shadow: 0 5px 20px rgba(30,55,90,0.06);
    border: 1px solid #e8edf5;
}

.box h3 {
    margin-top: 0;
    margin-bottom: 22px;
    color: #173b59;
    font-size: 19px;
    padding-bottom: 15px;
    border-bottom: 1px solid #edf1f6;
}

label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #40536b;
    margin-bottom: 8px;
}

input, select, textarea {
    width: 100%;
    padding: 13px 15px;
    margin-bottom: 20px;
    border: 1px solid #dce4ee;
    border-radius: 8px;
    background: #f9fbfd;
    font-size: 14px;
    font-family: inherit;
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: #1597ad;
}

textarea {
    min-height: 110px;
    resize: vertical;
}

button {
    padding: 10px 16px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    color: white;
    font-size: 13px;
    font-weight: 600;
}

button[name="tambah"],
button[name="edit"] {
    background: #176b87;
}

.edit {
    background: #e9a23b;
    text-decoration: none;
    margin-right: 5px;
}

.hapus {
    background: #e05252;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th {
    background: #edf5f9;
    color: #244b66;
    padding: 15px;
    text-align: left;
    font-size: 13px;
    border-bottom: 1px solid #dce7ef;
}

td {
    padding: 15px;
    border-bottom: 1px solid #edf1f5;
    font-size: 13px;
    color: #526174;
    vertical-align: top;
    line-height: 1.6;
}

tr:hover td {
    background: #f8fbfd;
}

.pesan {
    background: #e5f7ed;
    color: #21834c;
    padding: 13px 16px;
    border-radius: 8px;
}

.error {
    background: #fff0f0;
    color: #d13b3b;
    padding: 13px 16px;
    border-radius: 8px;
}

@media(max-width: 700px) {
    .container {
        width: 94%;
    }

    .box {
        padding: 18px;
        overflow-x: auto;
    }

    table {
        min-width: 800px;
    }
}
</style>
</head>

<body>

<header>
    <h2>SmartFan Expert - Data Solusi</h2>
    <p>Pengelolaan Solusi dan Panduan Perbaikan Kipas Angin</p>
</header>

<div class="container">

    <a href="dashboard_admin.php" class="btn">← Kembali ke Dashboard</a>

    <div class="box">
        <h3>
            <?php echo $data_edit ? "Edit Data Solusi" : "Tambah Data Solusi"; ?>
        </h3>

        <?php if ($error != ""): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST">

            <?php if ($data_edit): ?>
                <input type="hidden" name="id_solusi"
                    value="<?php echo (int)$data_edit['id_solusi']; ?>">
            <?php endif; ?>

            <label>Jenis Kerusakan</label>
            <select name="id_kerusakan" required>
                <option value="">-- Pilih Kerusakan --</option>

                <?php while ($k = mysqli_fetch_assoc($data_kerusakan)): ?>
                    <option value="<?php echo htmlspecialchars($k['id_kerusakan']); ?>"
                        <?php echo (($data_edit['id_kerusakan'] ?? '') == $k['id_kerusakan']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($k['id_kerusakan'] . ' - ' . $k['nama_kerusakan']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Deskripsi Solusi</label>
            <textarea name="deskripsi_solusi"
                placeholder="Masukkan solusi untuk mengatasi kerusakan..."
                required><?php echo htmlspecialchars($data_edit['deskripsi_solusi'] ?? ''); ?></textarea>

            <label>Panduan Pembersihan</label>
            <textarea name="panduan_pembersihan"
                placeholder="Masukkan panduan pembersihan atau perawatan..."
                required><?php echo htmlspecialchars($data_edit['panduan_pembersihan'] ?? ''); ?></textarea>

            <?php if ($data_edit): ?>
                <button type="submit" name="edit">Simpan Perubahan</button>
                <a href="data_solusi.php" class="btn">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah">+ Tambah Solusi</button>
            <?php endif; ?>

        </form>
    </div>

    <div class="box">
        <h3>Daftar Solusi Kerusakan</h3>

        <?php if (isset($_GET['pesan'])): ?>
            <p class="pesan">
                <?php
                if ($_GET['pesan'] == 'tambah') echo "Solusi berhasil ditambahkan!";
                if ($_GET['pesan'] == 'edit') echo "Solusi berhasil diperbarui!";
                if ($_GET['pesan'] == 'hapus') echo "Solusi berhasil dihapus!";
                ?>
            </p>
        <?php endif; ?>

        <table>
            <tr>
                <th>No</th>
                <th>Jenis Kerusakan</th>
                <th>Deskripsi Solusi</th>
                <th>Panduan Pembersihan</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>
                    <?php echo htmlspecialchars($row['id_kerusakan'] . ' - ' . $row['nama_kerusakan']); ?>
                </td>
                <td><?php echo nl2br(htmlspecialchars($row['deskripsi_solusi'])); ?></td>
                <td><?php echo nl2br(htmlspecialchars($row['panduan_pembersihan'])); ?></td>
                <td>
                    <a class="btn edit"
                       href="data_solusi.php?edit=<?php echo (int)$row['id_solusi']; ?>">
                       Edit
                    </a>

                    <form method="POST" style="display:inline;"
                        onsubmit="return confirm('Yakin ingin menghapus solusi ini?');">
                        <input type="hidden" name="id_solusi"
                            value="<?php echo (int)$row['id_solusi']; ?>">
                        <button type="submit" name="hapus" class="hapus">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>

</div>

</body>
</html>
