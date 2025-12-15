<?php
session_start();
include '../db/config.php';

if(isset($_POST['login'])){
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = md5($_POST['password']); // demo only
    if($user == 'admin' && $pass == md5('admin123')){ // hardcoded admin
        $_SESSION['admin'] = $user;
        header("location:dashboard.php");
        exit;
    } else {
        $error = "Invalid Credentials";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="image/image.png" type="image/png">
<title>Admin Login - Digital Nepal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light">




<div class="container d-flex justify-content-center align-items-center vh-100">
<div class="card p-4 shadow login-card">
<h3 class="text-center mb-3">Admin Login</h3>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
<form method="POST">
    <input class="form-control mb-3" name="username" placeholder="Username" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-primary w-100" name="login">Login</button>
</form>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/main.js" defer></script>
</body>
</html>
