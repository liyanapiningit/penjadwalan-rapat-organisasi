<?php

require_once 'config/database.php';
require_once 'classes/Admin.php';

$db = new Database();
$conn = $db->connect();

$admin = new Admin($conn);

if(isset($_POST['simpan'])){

    $hasil = $admin->tambahRapat(
        $_POST['judul'],
        $_POST['tanggal'],
        $_POST['waktu'],
        $_POST['tempat'],
        $_POST['departemen']
    );

    // JIKA BENTROK
    if($hasil == false){

        $error = "Jadwal bentrok! Ruangan sudah dipakai pada waktu tersebut.";

    } else {

        // LANGSUNG KE DAFTAR RAPAT
        header("Location: daftar_rapat.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Rapat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
}

.card{
    border:none;
}

.btn-primary{
    border-radius:10px;
}

.form-control{
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4 rounded-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
Tambah Jadwal Rapat
</h2>

<a href="daftar_rapat.php"
class="btn btn-secondary">

Lihat Jadwal

</a>

</div>

<!-- ALERT ERROR -->
<?php if(isset($error)){ ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Judul Rapat
</label>

<input type="text"
name="judul"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Tanggal
</label>

<input type="date"
name="tanggal"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Waktu
</label>

<input type="time"
name="waktu"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Tempat
</label>

<input type="text"
name="tempat"
class="form-control"
placeholder="Contoh: Ruang Meeting A"
required>

</div>

<div class="mb-3">

<label class="form-label">
Departemen
</label>

<select name="departemen"
class="form-control"
required>

<option value="">-- Pilih Departemen --</option>

<?php

$departemen = $conn->query(
    "SELECT * FROM departments"
);

while($d = $departemen->fetch_assoc()){

?>

<option value="<?= $d['id'] ?>">

<?= $d['nama_departemen'] ?>

</option>

<?php } ?>

</select>

</div>

<button class="btn btn-primary w-100"
name="simpan">

Simpan Jadwal

</button>

</form>

</div>

</div>

</body>
</html>