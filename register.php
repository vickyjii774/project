<?php
include 'db/config.php';

// Handle registration
if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); // Demo only; use bcrypt in production
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM citizens WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $error = "Email already registered";
    } else {
        $insert = mysqli_query($conn,"INSERT INTO citizens(name,email,password,address)
            VALUES('$name','$email','$password','$address')");
        if($insert){
            $success = "Registration successful. <a href='login.php'>Click here to login</a>.";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Citizen Registration - Digital Nepal</title>
<link rel="icon" href="image/image.png" type="image/png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<style>
/* Live validation */
.is-invalid { border-color: #dc3545 !important; box-shadow: 0 0 0 0.2rem rgba(220,53,69,.25); }
.is-valid { border-color: #198754 !important; box-shadow: 0 0 0 0.2rem rgba(25,135,84,.25); }

/* Button hover effect */
button[type="submit"]{
    transition:0.3s;
}
button[type="submit"]:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 15px rgba(0,0,0,.2);
}
</style>
</head>
<body class="bg-light">

<?php include 'includes/navbar.php'; ?>

<main class="flex-grow-1 d-flex justify-content-center align-items-center">
    <div class="card p-4 shadow login-card" style="width:400px;">
        <h3 class="text-center mb-3">Citizen Registration</h3>

        <!-- Display errors or success messages -->
        <?php 
        if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; 
        if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; 
        ?>

        <form id="registerForm" method="POST" novalidate>
            <input class="form-control mb-3" name="name" placeholder="Full Name" required>

            <input class="form-control mb-3" type="email" name="email" placeholder="Email" 
                   pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" 
                   title="Enter a valid email, e.g., abc1@gmail.com" required>

            <input class="form-control mb-3" type="password" name="password" placeholder="Password" 
                   pattern="(?=.*\d).{8,}" 
                   title="Password must be at least 8 characters long and contain at least 1 number" 
                   required>

            <input class="form-control mb-3" name="address" placeholder="Address" required>

            <button class="btn btn-success w-100" name="register" type="submit">Register</button>
        </form>

        <p class="text-center mt-3">Already registered? <a href="login.php">Login here</a></p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Live validation for red/green borders
document.addEventListener('DOMContentLoaded', function(){
    const form = document.getElementById('registerForm');
    const inputs = form.querySelectorAll('input');

    inputs.forEach(input => {
        input.addEventListener('input', () => {
            if(!input.checkValidity()){
                input.classList.add('is-invalid');
                input.classList.remove('is-valid');
            } else {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            }
        });
    });

    form.addEventListener('submit', (e) => {
        let valid = true;
        inputs.forEach(input => {
            if(!input.checkValidity()){
                input.classList.add('is-invalid');
                input.classList.remove('is-valid');
                valid = false;
            }
        });
        if(!valid) e.preventDefault();
    });
});
</script>

</body>
</html>
