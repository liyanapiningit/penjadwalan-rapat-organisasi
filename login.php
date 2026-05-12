<?php
session_start();

require_once 'config/database.php';
require_once 'classes/User.php';

$db = new Database();
$conn = $db->connect();

$user = new User($conn);

if(isset($_POST['login'])){

    $user->setUsername($_POST['username']);
    $user->setPassword($_POST['password']);

    $result = $user->login();

    if($result->num_rows > 0){

        $_SESSION['login'] = true;

        header("Location: dashboard.php");

    } else {
        $error = "Username atau Password salah";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#4f46e5,#9333ea);
}

.login-box{
    width:400px;
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<div class="login-box">

<h2 class="text-center mb-4">
Meeting Organization
</h2>

<?php if(isset($error)){ ?>

<div class="alert alert-danger">
<?= $error ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Username</label>

<input type="text"
name="username"
class="form-control">
</div>

<div class="mb-3">
<label>Password</label>

<input type="password"
name="password"
class="form-control">
</div>

<button class="btn btn-primary w-100"
name="login">

Login

</button>

</form>

</div>

</body>
</html>