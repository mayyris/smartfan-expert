
<?php
session_start();
include 'config/koneksi.php';

// Memastikan admin sudah login
if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

// Menambahkan data gejala
if (isset($_POST['tambah'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id_gejala']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_gejala']);

    $query = mysqli_query($conn, "INSERT INTO gejala (id_gejala, nama_gejala)
                                  VALUES ('$id', '$nama')");

    if ($query) {
        header("Location: data_gejala.php?pesan=tambah");
        exit;
    } else {
        $error = "Gagal menambahkan data. Periksa ID gejala agar tidak duplikat.";
    }
}

// Mengubah data gejala
if (isset($_POST['edit'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id_gejala']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_gejala']);

    $query = mysqli_query($conn, "UPDATE gejala SET nama_gejala='$nama'
                                  WHERE id_gejala='$id'");

    if ($query) {
        header("Location: data_gejala.php?pesan=edit");
        exit;
    } else {
        $error = "Gagal mengubah data gejala.";
    }
}

// Menghapus data gejala
if (isset($_POST['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id_gejala']);

    $query = mysqli_query($conn, "DELETE FROM gejala WHERE id_gejala='$id'");

    if ($query) {
        header("Location: data_gejala.php?pesan=hapus");
        exit;
    } else {
        $error = "Gagal menghapus data. Gejala mungkin masih digunakan dalam aturan.";
    }
}

// Mengambil data untuk diedit
$data_edit = null;

if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $hasil_edit = mysqli_query($conn, "SELECT * FROM gejala WHERE id_gejala='$id'");
    $data_edit = mysqli_fetch_assoc($hasil_edit);
}

// Mengambil seluruh data gejala
$data = mysqli_query($conn, "SELECT * FROM gejala ORDER BY id_gejala ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Gejala - SmartFan Expert</title>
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

    /* Header */
    header {
        background: linear-gradient(120deg, #102a43, #176b87, #1597ad);
        color: white;
        padding: 30px 6%;
        box-shadow: 0 5px 20px rgba(16, 42, 67, 0.15);
    }

    header h2 {
        margin: 0 0 8px;
        font-size: 25px;
        letter-spacing: 0.3px;
    }

    header p {
        margin: 0;
        color: #d8f3fa;
        font-size: 14px;
    }

    /* Konten utama */
    .container {
        width: 90%;
        max-width: 1150px;
        margin: 35px auto;
    }

    /* Tombol kembali */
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
        transition: 0.2s;
    }

    .btn:hover {
        background: #10536c;
        transform: translateY(-2px);
    }

    /* Kartu */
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

    /* Form */
    label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #40536b;
        margin-bottom: 8px;
    }

    input[type="text"] {
        width: 100%;
        padding: 13px 15px;
        margin-bottom: 20px;
        border: 1px solid #dce4ee;
        border-radius: 8px;
        background: #f9fbfd;
        font-size: 14px;
        outline: none;
        transition: 0.2s;
    }

    input[type="text"]:focus {
        border-color: #1597ad;
        background: white;
        box-shadow: 0 0 0 3px rgba(21, 151, 173, 0.12);
    }

    input[readonly] {
        background: #edf1f6;
        color: #78889b;
    }

    button {
        padding: 10px 16px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        color: white;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }

    button[name="tambah"],
    button[name="edit"] {
        background: #176b87;
    }

    button[name="tambah"]:hover,
    button[name="edit"]:hover {
        background: #10536c;
    }

    /* Tabel */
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
        font-weight: 700;
        border-bottom: 1px solid #dce7ef;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #edf1f5;
        font-size: 13px;
        color: #526174;
    }

    tr:hover td {
        background: #f8fbfd;
    }

    /* Tombol edit dan hapus */
    .edit {
        background: #e9a23b;
        margin-right: 5px;
    }

    .edit:hover {
        background: #ce851d;
    }

    .hapus {
        background: #e05252;
    }

    .hapus:hover {
        background: #c73737;
    }

    /* Pesan */
    .pesan {
        background: #e5f7ed;
        color: #21834c;
        padding: 13px 16px;
        border-radius: 8px;
        border: 1px solid #c8ebd6;
        font-size: 13px;
    }

    .error {
        color: #d13b3b;
        background: #fff0f0;
        padding: 12px;
        border-radius: 7px;
        font-size: 13px;
    }

    /* Tampilan HP */
    @media (max-width: 650px) {
        header {
            padding: 25px 5%;
        }

        .container {
            width: 94%;
        }

        .box {
            padding: 18px;
            overflow-x: auto;
        }

        .box table {
            min-width: 600px;
        }
    }
</style>

</head>

<body>

<header>
    <h2>SmartFan Expert - Data Gejala</h2>
    <p>Pengelolaan Data Gejala Kerusakan Kipas Angin</p>
</header>

<div class="container">

    <a href="dashboard_admin.php" class="btn">Kembali ke Dashboard</a>

    <div class="box">
        <h3><?php echo $data_edit ? "Edit Gejala" : "Tambah Gejala"; ?></h3>

        <?php if (isset($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST">

            <label>ID Gejala</label>
            <input type="text" name="id_gejala"
                value="<?php echo htmlspecialchars($data_edit['id_gejala'] ?? ''); ?>"
                placeholder="Contoh: G09"
                <?php echo $data_edit ? 'readonly' : ''; ?>
                required>

            <label>Nama Gejala</label>
            <input type="text" name="nama_gejala"
                value="<?php echo htmlspecialchars($data_edit['nama_gejala'] ?? ''); ?>"
                placeholder="Masukkan nama gejala"
                required>

            <?php if ($data_edit): ?>
                <button type="submit" name="edit">Simpan Perubahan</button>
                <a href="data_gejala.php" class="btn">Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah">Tambah Gejala</button>
            <?php endif; ?>

        </form>
    </div>

    <div class="box">
        <h3>Daftar Data Gejala</h3>

        <?php if (isset($_GET['pesan'])): ?>
            <p class="pesan">
                <?php
                if ($_GET['pesan'] == 'tambah') echo "Data gejala berhasil ditambahkan!";
                if ($_GET['pesan'] == 'edit') echo "Data gejala berhasil diperbarui!";
                if ($_GET['pesan'] == 'hapus') echo "Data gejala berhasil dihapus!";
                ?>
            </p>
        <?php endif; ?>

        <table>
            <tr>
                <th>No</th>
                <th>ID Gejala</th>
                <th>Nama Gejala</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['id_gejala']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_gejala']); ?></td>
                    <td>
                        <a class="btn edit"
                           href="data_gejala.php?edit=<?php echo urlencode($row['id_gejala']); ?>">
                           Edit
                        </a>

                        <form method="POST" style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus gejala ini?');">
                            <input type="hidden" name="id_gejala"
                                   value="<?php echo htmlspecialchars($row['id_gejala']); ?>">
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
