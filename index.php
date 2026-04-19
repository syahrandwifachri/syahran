<?php
$conn = new mysqli("localhost", "root", "", "db_perpustakaan");

// ===== CRUD =====
if (isset($_POST['save'])) {
    $id = $_POST['id'];
    $k = $_POST['kode_buku'];
    $j = $_POST['judul'];
    $p = $_POST['penulis'];
    $kat = $_POST['kategori'];
    $s = $_POST['stok'];

    if ($id) {
        $conn->query("UPDATE buku SET judul='$j', penulis='$p', kategori='$kat', stok='$s' WHERE id=$id");
    } else {
        $conn->query("INSERT INTO buku (kode_buku,judul,penulis,penerbit,tahun_terbit,kategori,stok) 
        VALUES ('$k','$j','$p','RobotAI',2026,'$kat','$s')");
    }
    header("Location: index.php");
    exit;
}

// ===== HAPUS =====
if (isset($_GET['hapus'])) {
    $conn->query("DELETE FROM buku WHERE id=".$_GET['hapus']);
    header("Location: index.php");
    exit;
}

// ===== SEARCH =====
$q = $_GET['q'] ?? '';
$sql = "SELECT * FROM buku WHERE 1=1";

if ($q != '') {
    $sql .= " AND (judul LIKE '%$q%' OR penulis LIKE '%$q%' OR kategori LIKE '%$q%' OR kode_buku LIKE '%$q%')";
}

$sql .= " ORDER BY id DESC";
$res = $conn->query($sql);

$data = [];
while ($r = $res->fetch_assoc()) {
    $data[] = $r;
}

// ===== EDIT =====
$edit = isset($_GET['edit']) 
    ? $conn->query("SELECT * FROM buku WHERE id=".$_GET['edit'])->fetch_assoc() 
    : null;

$categories = ["Teknologi", "Novel", "Filsafat", "Sains", "Ekonomi", "Sejarah", "Agama", "Komik"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>🤖 ROBOT LIBRARY SYSTEM</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600&display=swap" rel="stylesheet">

<style>
:root {
    --bg: #020617;
    --panel: #0f172a;
    --neon: #00f5ff;
    --neon2: #7c3aed;
    --text: #e5e7eb;
}

body {
    font-family: 'Orbitron', sans-serif;
    background: radial-gradient(circle at top, #020617, #000);
    color: var(--text);
    padding: 20px;
}

.container {
    max-width: 1000px;
    margin: auto;
}

h2 {
    text-align: center;
    color: var(--neon);
    text-shadow: 0 0 10px var(--neon);
}

.card {
    background: rgba(15, 23, 42, 0.7);
    border: 1px solid var(--neon);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 0 15px var(--neon);
}

.search-bar {
    width: 100%;
    padding: 12px;
    background: black;
    border: 1px solid var(--neon);
    color: var(--neon);
    border-radius: 8px;
    margin-bottom: 20px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 10px;
}

input, select {
    background: #020617;
    border: 1px solid #334155;
    color: white;
    padding: 10px;
    border-radius: 6px;
}

.btn {
    background: linear-gradient(45deg, var(--neon), var(--neon2));
    border: none;
    color: black;
    font-weight: bold;
    cursor: pointer;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(2, 6, 23, 0.9);
    border: 1px solid var(--neon);
}

th {
    background: #020617;
    color: var(--neon);
    padding: 12px;
}

td {
    padding: 12px;
    border-top: 1px solid #1e293b;
}

.badge {
    border: 1px solid var(--neon2);
    color: var(--neon2);
    padding: 3px 10px;
    border-radius: 20px;
}

pre {
    background: black;
    color: #00ff9f;
    padding: 15px;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="container">
<h2>🤖 PERPUSTAKAAN SYAHRAN DWI FACHRI</h2>

<!-- SEARCH -->
<form method="GET">
<input type="text" name="q" class="search-bar"
placeholder="🔍 Scan Buku..." value="<?= $q ?>" onchange="this.form.submit()">
</form>

<!-- FORM -->
<div class="card">
<form method="POST" class="grid">

<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<input type="text" name="kode_buku" placeholder="Kode"
value="<?= $edit['kode_buku'] ?? '' ?>" required <?= $edit ? 'readonly' : '' ?>>

<input type="text" name="judul" placeholder="Judul"
value="<?= $edit['judul'] ?? '' ?>" required>

<input type="text" name="penulis" placeholder="Penulis"
value="<?= $edit['penulis'] ?? '' ?>" required>

<select name="kategori">
<?php foreach($categories as $cat): ?>
<option value="<?= $cat ?>" <?= ($edit && $edit['kategori']==$cat)?'selected':'' ?>>
<?= $cat ?>
</option>
<?php endforeach; ?>
</select>

<input type="number" name="stok" value="<?= $edit['stok'] ?? 1 ?>">

<button type="submit" name="save" class="btn">
<?= $edit ? "UPDATE" : "SAVE" ?>
</button>

</form>
</div>

<!-- TABLE -->
<table>
<thead>
<tr>
<th>Kode</th>
<th>Judul</th>
<th>Penulis</th>
<th>Kategori</th>
<th>Stok</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php foreach($data as $r): ?>
<tr>
<td><?= $r['kode_buku'] ?></td>
<td><?= $r['judul'] ?></td>
<td><?= $r['penulis'] ?></td>
<td><span class="badge"><?= $r['kategori'] ?></span></td>
<td><?= $r['stok'] ?></td>
<td>
<a href="?edit=<?= $r['id'] ?>" style="color:cyan">Edit</a> |
<a href="?hapus=<?= $r['id'] ?>" style="color:red"
onclick="return confirm('Hapus data?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<h4>📡 DATA JSON</h4>
<pre><?= json_encode($data, JSON_PRETTY_PRINT); ?></pre>

</div>

</body>
</html>