<?php

require_once 'config/database.php';
require_once 'classes/Admin.php';

$db = new Database();
$conn = $db->connect();

$admin = new Admin($conn);

$id = $_GET['id'];

$admin->hapusRapat($id);

header("Location: daftar_rapat.php");
?>