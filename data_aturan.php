
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

$error = "";

// Menyimpan aturan baru atau perubahan aturan
if (isset($_POST['simpan'])) {
    $id_kerusakan = $_POST['id_kerusakan'];
    $nama_aturan = trim($_POST['nama_aturan']);
    $gejala = $_POST['gejala'] ?? [];
    $id_aturan = $_POST['id_aturan'] ?? '';

    if (empty($gejala) || empty($nama_aturan) || empty($id_kerusakan)) {
        $error = "Semua data harus diisi dan minimal pilih satu gejala.";
    } else {
        mysqli_begin_transaction($conn);

        try {
            if ($id_aturan != '') {
                // Memperbarui aturan lama
                $stmt = mysqli_prepare($conn,
                    "UPDATE aturan SET id_kerusakan=?, nama_aturan=? WHERE id_aturan=?");
                mysqli_stmt_bind_param($stmt, "ssi",
                    $id_kerusakan, $nama_aturan, $id_aturan);
                mysqli_stmt_execute($stmt);

                // Menghapus detail gejala lama
                $stmt = mysqli_prepare($conn,
                    "DELETE FROM detail_aturan WHERE id_aturan=?");
                mysqli_stmt_bind_param($stmt, "i", $id_aturan);
                mysqli_stmt_execute($stmt);

                $id_baru = $id_aturan;

            } else {
                // Menambahkan aturan baru
                $stmt = mysqli_prepare($conn,
                    "INSERT INTO aturan (id_kerusakan, nama_aturan) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt, "ss",
                    $id_kerusakan, $nama_aturan);
                mysqli_stmt_execute($stmt);

                $id_baru = mysqli_insert_id($conn);
            }

            // Menyimpan gejala yang dipilih
            $stmt = mysqli_prepare($conn,
                "INSERT INTO detail_aturan (id_aturan, id_gejala) VALUES (?, ?)");

            foreach ($gejala as $id_gejala) {
                mysqli_stmt_bind_param($stmt, "is",
                    $id_baru, $id_gejala);
                mysqli_stmt_execute($stmt);
            }

            mysqli_commit($conn);

            header("Location: data_aturan.php?pesan=berhasil");
            exit;

        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $error = "Gagal menyimpan aturan. Silakan periksa kembali database.";
        }
    }
}

// Menghapus aturan
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id_aturan'];

    mysqli_begin_transaction($conn);

    try {
        $stmt = mysqli_prepare($conn,
            "DELETE FROM detail_aturan WHERE id_aturan=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $stmt = mysqli_prepare($conn,
            "DELETE FROM aturan WHERE id_aturan=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        mysqli_commit($conn);

        header("Location: data_aturan.php?pesan=hapus");
        exit;

    } catch (Throwable $e) {
        mysqli_rollback($conn);
        $error = "Aturan gagal dihapus.";
    }
}

// Mengambil data aturan untuk diedit
$data_edit = null;
$gejala_terpilih = [];

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM aturan WHERE id_aturan=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $data_edit = mysqli_fetch_assoc($hasil);

    if ($data_edit) {
        $stmt = mysqli_prepare($conn,
            "SELECT id_gejala FROM detail_aturan WHERE id_aturan=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $hasil_gejala = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($hasil_gejala)) {
            $gejala_terpilih[] = $row['id_gejala'];
        }
    }
}

// Mengambil daftar gejala
$data_gejala = mysqli_query($conn,
    "SELECT * FROM gejala ORDER BY id_gejala ASC");

// Mengambil daftar kerusakan
$data_kerusakan = mysqli_query($conn,
    "SELECT * FROM kerusakan ORDER BY id_kerusakan ASC");

// Mengambil daftar aturan
$data_aturan = mysqli_query($conn, "
    SELECT a.id_aturan, a.id_kerusakan, a.nama_aturan,
           k.nama_kerusakan,
           GROUP_CONCAT(
               CONCAT(g.id_gejala, ' - ', g.nama_gejala)
               ORDER BY g.id_gejala SEPARATOR ', '
           ) AS daftar_gejala
    FROM aturan a
    LEFT JOIN kerusakan k ON a.id_kerusakan = k.id_kerusakan
    LEFT JOIN detail_aturan d ON a.id_aturan = d.id_aturan
    LEFT JOIN gejala g ON d.id_gejala = g.id_gejala
    GROUP BY a.id_aturan, a.id_kerusakan, a.nama_aturan, k.nama_kerusakan
    ORDER BY a.id_aturan ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Aturan - SmartFan Expert</title>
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

input[type="text"], select {
    width: 100%;
    padding: 13px 15px;
    margin-bottom: 20px;
    border: 1px solid #dce4ee;
    border-radius: 8px;
    background: #f9fbfd;
    font-size: 14px;
}

select:focus, input:focus {
    outline: none;
    border-color: #1597ad;
}

.gejala-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-bottom: 22px;
}

.gejala-item {
    background: #f6f9fc;
    border: 1px solid #e3eaf2;
    padding: 13px;
    border-radius: 8px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 13px;
    cursor: pointer;
}

.gejala-item input {
    margin-top: 3px;
    accent-color: #176b87;
}

.gejala-item label {
    margin: 0;
    cursor: pointer;
    line-height: 1.5;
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

button[name="simpan"] {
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

    .gejala-list {
        grid-template-columns: 1fr;
    }

    table {
        min-width: 750px;
    }
}
</style>

</head>

<body>

<header>
    <h2>SmartFan Expert - Data Aturan</h2>
    <p>Pengelolaan Aturan Diagnosis Forward Chaining</p>
</header>

<div class="container">

    <a href="dashboard_admin.php" class="btn">← Kembali ke Dashboard</a>

    <div class="box">
        <h3>
            <?php echo $data_edit ? "Edit Aturan Diagnosis" : "Tambah Aturan Diagnosis"; ?>
        </h3>

        <?php if ($error != ""): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST">

            <?php if ($data_edit): ?>
                <input type="hidden" name="id_aturan"
                       value="<?php echo (int)$data_edit['id_aturan']; ?>">
            <?php endif; ?>

            <label>Nama Aturan</label>
            <input type="text" name="nama_aturan"
                placeholder="Contoh: Kapasitor bermasalah"
                value="<?php echo htmlspecialchars($data_edit['nama_aturan'] ?? ''); ?>"
                required>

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

            <label>Pilih Gejala yang Sesuai</label>

            <div class="gejala-list">
                <?php while ($g = mysqli_fetch_assoc($data_gejala)): ?>
                    <div class="gejala-item">
                        <input type="checkbox"
                            id="<?php echo htmlspecialchars($g['id_gejala']); ?>"
                            name="gejala[]"
                            value="<?php echo htmlspecialchars($g['id_gejala']); ?>"
                            <?php echo in_array($g['id_gejala'], $gejala_terpilih) ? 'checked' : ''; ?>>

                        <label for="<?php echo htmlspecialchars($g['id_gejala']); ?>">
                            <strong><?php echo htmlspecialchars($g['id_gejala']); ?></strong><br>
                            <?php echo htmlspecialchars($g['nama_gejala']); ?>
                        </label>
                    </div>
                <?php endwhile; ?>
            </div>

            <?php if ($data_edit): ?>
                <button type="submit" name="simpan">Simpan Perubahan</button>
                <a href="data_aturan.php" class="btn">Batal</a>
            <?php else: ?>
                <button type="submit" name="simpan">+ Simpan Aturan</button>
            <?php endif; ?>

        </form>
    </div>

    <div class="box">
        <h3>Daftar Aturan Diagnosis</h3>

        <?php if (isset($_GET['pesan'])): ?>
            <p class="pesan">
                <?php
                if ($_GET['pesan'] == 'berhasil') echo "Aturan berhasil disimpan!";
                if ($_GET['pesan'] == 'hapus') echo "Aturan berhasil dihapus!";
                ?>
            </p>
        <?php endif; ?>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Aturan</th>
                <th>Jenis Kerusakan</th>
                <th>Gejala</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($data_aturan)): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['nama_aturan']); ?></td>
                <td>
                    <?php echo htmlspecialchars($row['id_kerusakan'] . ' - ' . $row['nama_kerusakan']); ?>
                </td>
                <td><?php echo htmlspecialchars($row['daftar_gejala'] ?? '-'); ?></td>
                <td>
                    <a class="btn edit"
                       href="data_aturan.php?edit=<?php echo (int)$row['id_aturan']; ?>">
                       Edit
                    </a>

                    <form method="POST" style="display:inline;"
                        onsubmit="return confirm('Yakin ingin menghapus aturan ini?');">
                        <input type="hidden" name="id_aturan"
                               value="<?php echo (int)$row['id_aturan']; ?>">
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
