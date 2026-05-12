<?php

require_once 'config/database.php';

$db = new Database();
$conn = $db->connect();

$query = "SELECT meetings.*, departments.nama_departemen

FROM meetings

JOIN departments

ON meetings.departemen_id = departments.id";

$data = $conn->query($query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Daftar Rapat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
}

.card{
    border:none;
}

.table{
    border-radius:10px;
    overflow:hidden;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4 rounded-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
Daftar Jadwal Rapat
</h2>

<a href="tambah_rapat.php"
class="btn btn-primary">

+ Tambah Rapat

</a>

</div>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>
<th>No</th>
<th>Judul</th>
<th>Tanggal</th>
<th>Waktu</th>
<th>Tempat</th>
<th>Departemen</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php
$no = 1;

while($row = $data->fetch_assoc()){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['judul_rapat'] ?></td>

<td><?= $row['tanggal'] ?></td>

<td><?= $row['waktu'] ?></td>

<td><?= $row['tempat'] ?></td>

<td><?= $row['nama_departemen'] ?></td>

<td>

<a href="hapus_rapat.php?id=<?= $row['id'] ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Yakin ingin menghapus jadwal rapat ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>