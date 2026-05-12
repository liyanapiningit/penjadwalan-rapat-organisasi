<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
}

.sidebar{
    width:250px;
    height:100vh;
    background:#111827;
    position:fixed;
    padding:20px;
}

.sidebar h2{
    color:white;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    margin:20px 0;
}

.content{
    margin-left:270px;
    padding:40px;
}

.card-custom{
    border-radius:20px;
    border:none;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="sidebar">

<h2>Meeting App</h2>

<a href="dashboard.php">Dashboard</a>

<a href="tambah_rapat.php">
Tambah Rapat
</a>

<a href="daftar_rapat.php">
Daftar Rapat
</a>

<a href="logout.php">
Logout
</a>

</div>

<div class="content">

<h1>Dashboard Admin</h1>

<div class="row mt-4">

<div class="col-md-4">

<div class="card card-custom p-4">

<h4>Total Departemen</h4>

<h1>4</h1>

</div>

</div>

<div class="col-md-4">

<div class="card card-custom p-4">

<h4>Total Jadwal</h4>

<h1>12</h1>

</div>

</div>

</div>

</div>

</body>
</html>