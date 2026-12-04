
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";
$error = "";

// Tambah data kerusakan
if (isset($_POST['tambah'])) {
    $id = trim($_POST['id_kerusakan']);
    $nama = trim($_POST['nama_kerusakan']);
    $deskripsi = trim($_POST['deskripsi']);

    $stmt = mysqli_prepare($conn, 
        "INSERT INTO kerusakan (id_kerusakan, nama_kerusakan, deskripsi) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $id, $nama, $deskripsi);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: data_kerusakan.php?pesan=tambah");
        exit;
    } else {
        $error = "Gagal menambahkan data. Pastikan ID kerusakan belum digunakan.";
    }
}

// Edit data kerusakan
if (isset($_POST['edit'])) {
    $id = trim($_POST['id_kerusakan']);
    $nama = trim($_POST['nama_kerusakan']);
    $deskripsi = trim($_POST['deskripsi']);

    $stmt = mysqli_prepare($conn,
        "UPDATE kerusakan SET nama_kerusakan=?, deskripsi=? WHERE id_kerusakan=?");
    mysqli_stmt_bind_param($stmt, "sss", $nama, $deskripsi, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: data_kerusakan.php?pesan=edit");
        exit;
    } else {
        $error = "Gagal memperbarui data kerusakan.";
    }
}

// Hapus data kerusakan
if (isset($_POST['hapus'])) {
    $id = trim($_POST['id_kerusakan']);

    $stmt = mysqli_prepare($conn,
        "DELETE FROM kerusakan WHERE id_kerusakan=?");
    mysqli_stmt_bind_param($stmt, "s", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: data_kerusakan.php?pesan=hapus");
        exit;
    } else {
        $error = "Data tidak dapat dihapus karena mungkin masih digunakan oleh aturan diagnosis.";
    }
}

// Ambil data untuk diedit
$data_edit = null;

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM kerusakan WHERE id_kerusakan=?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);

    $hasil_edit = mysqli_stmt_get_result($stmt);
    $data_edit = mysqli_fetch_assoc($hasil_edit);
}

// Ambil semua data kerusakan
$data = mysqli_query($conn,
    "SELECT * FROM kerusakan ORDER BY id_kerusakan ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Kerusakan - SmartFan Expert</title>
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
    box-shadow: 0 5px 20px rgba(30, 55, 90, 0.06);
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

input, textarea {
    width: 100%;
    padding: 13px 15px;
    margin-bottom: 20px;
    border: 1px solid #dce4ee;
    border-radius: 8px;
    background: #f9fbfd;
    font-size: 14px;
    font-family: inherit;
    outline: none;
}

input:focus, textarea:focus {
    border-color: #1597ad;
    background: white;
    box-shadow: 0 0 0 3px rgba(21,151,173,0.12);
}

input[readonly] {
    background: #edf1f6;
    color: #78889b;
}

textarea {
    min-height: 100px;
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

.box table {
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
}

tr:hover td {
    background: #f8fbfd;
}

.edit {
    background: #e9a23b;
    text-decoration: none;
    margin-right: 5px;
}

.hapus {
    background: #e05252;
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

@media(max-width: 650px) {
    .container {
        width: 94%;
    }

    .box {
        padding: 18px;
        overflow-x: auto;
    }

    .box table {
        min-width: 700px;
    }
}
</style>
</head>

<body>

<header>
    <h2>SmartFan Expert - Data Kerusakan</h2>
    <p>Pengelolaan Jenis Kerusakan Kipas Angin</p>
</header>

<div class="container">

    <a href="dashboard_admin.php" class="btn">← Kembali ke Dashboard</a>

    <div class="box">
        <h3><?php echo $data_edit ? "Edit Data Kerusakan" : "Tambah Data Kerusakan"; ?></h3>

        <?php if ($error != ""): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST">

            <label>ID Kerusakan</label>
            <input type="text" name="id_kerusakan"
                value="<?php echo htmlspecialchars($data_edit['id_kerusakan'] ?? ''); ?>"
                placeholder="Contoh: K07"
                maxlength="5"
                <?php echo $data_edit ? 'readonly' : ''; ?>
                required>

            <label>Nama Kerusakan</label>
            <input type="text" name="nama_kerusakan"
                value="<?php echo htmlspecialchars($data_edit['nama_kerusakan'] ?? ''); ?>"
                placeholder="Masukkan nama kerusakan"
                required>

            <label>Deskripsi Kerusakan</label>
            <textarea name="deskripsi"
                placeholder="Jelaskan penyebab atau ciri-ciri kerusakan..."
                required><?php echo htmlspecialchars($data_edit['deskripsi'] ?? ''); ?></textarea>

            <?php if ($data_edit): ?>
                <button type="submit" name="edit">Simpan Perubahan</button>
                <a href="data_kerusakan.php" class="btn">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah">+ Tambah Kerusakan</button>
            <?php endif; ?>

        </form>
    </div>

    <div class="box">
        <h3>Daftar Jenis Kerusakan</h3>

        <?php if (isset($_GET['pesan'])): ?>
            <p class="pesan">
                <?php
                if ($_GET['pesan'] == 'tambah') echo "Data berhasil ditambahkan!";
                if ($_GET['pesan'] == 'edit') echo "Data berhasil diperbarui!";
                if ($_GET['pesan'] == 'hapus') echo "Data berhasil dihapus!";
                ?>
            </p>
        <?php endif; ?>

        <table>
            <tr>
                <th>No</th>
                <th>ID Kerusakan</th>
                <th>Nama Kerusakan</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['id_kerusakan']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_kerusakan']); ?></td>
                <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                <td>
                    <a class="btn edit"
                       href="data_kerusakan.php?edit=<?php echo urlencode($row['id_kerusakan']); ?>">
                       Edit
                    </a>

                    <form method="POST" style="display:inline;"
                        onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id_kerusakan"
                            value="<?php echo htmlspecialchars($row['id_kerusakan']); ?>">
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
