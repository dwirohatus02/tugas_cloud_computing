<?php
include 'koneksi.php';

/* =========================
   HANDLE ACTIONS
=========================*/

// TAMBAH
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $prioritas = $_POST['prioritas'];

    mysqli_query($conn, "INSERT INTO barang (nama, harga, prioritas) VALUES ('$nama','$harga','$prioritas')");
    header("Location: index.php");
}

// HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM barang WHERE id=$id");
    header("Location: index.php");
}

// EDIT
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $prioritas = $_POST['prioritas'];

    mysqli_query($conn, "UPDATE barang SET nama='$nama', harga='$harga', prioritas='$prioritas' WHERE id=$id");
    header("Location: index.php");
}

// FILTER
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$query = "SELECT * FROM barang";
if ($filter != '') {
    $query .= " WHERE prioritas='$filter'";
}

$data = mysqli_query($conn, $query);
if (!$data) {
    die("Query error: " . mysqli_error($conn));
}

// TOTAL
$total = mysqli_query($conn, "SELECT SUM(harga) as total FROM barang");
$totalData = mysqli_fetch_assoc($total);
$totalHarga = $totalData['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>🌸 Smart Wishlist</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    background: linear-gradient(to right, #fbc2eb, #a18cd1);
    color: #4b3b47;
}

/* DARK MODE */
.dark {
    background: #2c1e2f;
    color: #f8e8f0;
}

.container {
    width: 90%;
    max-width: 900px;
    margin: auto;
}

.card {
    background: #fff5f8;
    padding: 20px;
    border-radius: 20px;
    margin-top: 20px;
    box-shadow: 0 8px 20px rgba(161,140,209,0.3);
}

.dark .card {
    background: #3a2b3d;
}

/* TITLE */
h1 {
    text-align: center;
    color: #d16ba5;
}

/* INPUT */
input, select {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border-radius: 10px;
    border: 1px solid #f3c6d3;
}

/* BUTTON */
button {
    margin-top: 10px;
    padding: 10px;
    width: 100%;
    background: linear-gradient(to right, #ff9a9e, #a18cd1);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}

/* TABLE */
table {
    width: 100%;
    margin-top: 10px;
    border-collapse: collapse;
}

th {
    background: #a18cd1;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #f3c6d3;
}

/* BADGE */
.badge {
    padding: 5px 10px;
    border-radius: 10px;
    color: white;
}

.tinggi { background: #ff6b81; }
.sedang { background: #ffb347; }
.rendah { background: #6a5acd; }

/* BUTTON AKSI */
.btn {
    padding: 5px 10px;
    border-radius: 8px;
    color: white;
    text-decoration: none;
}

.edit { background: #a18cd1; }
.hapus { background: #ff6b81; }

/* FILTER */
a {
    text-decoration: none;
    color: #a18cd1;
    font-weight: bold;
}

.toggle {
    float: right;
    cursor: pointer;
}
</style>

</head>

<body>

<div class="container">

<h1>🌸 Smart Wishlist 💜 
<span class="toggle" onclick="toggleDark()">🌙</span>
</h1>

<!-- FORM -->
<div class="card">
<form method="POST">
    <input type="text" name="nama" placeholder="Nama Barang" required>
    <input type="number" name="harga" placeholder="Harga" required>

    <select name="prioritas">
        <option value="tinggi">Tinggi</option>
        <option value="sedang">Sedang</option>
        <option value="rendah">Rendah</option>
    </select>

    <button name="tambah">+ Tambah</button>
</form>
</div>

<!-- TOTAL -->
<div class="card">
    <h3>💰 Total Wishlist: Rp<?= number_format($totalHarga); ?></h3>
</div>

<!-- FILTER -->
<div class="card">
    <a href="index.php">Semua</a> |
    <a href="?filter=tinggi">Tinggi</a> |
    <a href="?filter=sedang">Sedang</a> |
    <a href="?filter=rendah">Rendah</a>
</div>

<!-- TABEL -->
<div class="card">
<table>
<tr>
    <th>Nama</th>
    <th>Harga</th>
    <th>Prioritas</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $row['nama']; ?></td>
    <td>Rp<?= number_format($row['harga']); ?></td>
    <td><span class="badge <?= $row['prioritas']; ?>"><?= ucfirst($row['prioritas']); ?></span></td>
    <td>
        <a class="btn edit" href="?edit=<?= $row['id']; ?>">Edit</a>
        <a class="btn hapus" href="?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>

</table>
</div>

<!-- EDIT -->
<?php if (isset($_GET['edit'])):
$id = $_GET['edit'];
$edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id=$id"));
?>

<div class="card">
<h3>Edit Data</h3>
<form method="POST">
    <input type="hidden" name="id" value="<?= $edit['id']; ?>">
    <input type="text" name="nama" value="<?= $edit['nama']; ?>">
    <input type="number" name="harga" value="<?= $edit['harga']; ?>">

    <select name="prioritas">
        <option value="tinggi" <?= $edit['prioritas']=='tinggi'?'selected':''; ?>>Tinggi</option>
        <option value="sedang" <?= $edit['prioritas']=='sedang'?'selected':''; ?>>Sedang</option>
        <option value="rendah" <?= $edit['prioritas']=='rendah'?'selected':''; ?>>Rendah</option>
    </select>

    <button name="update">Update</button>
</form>
</div>

<?php endif; ?>

</div>

<script>
function toggleDark() {
    document.body.classList.toggle("dark");
}
</script>

</body>
</html>