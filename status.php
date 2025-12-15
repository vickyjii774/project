<?php
session_start();
include 'db/config.php';
if(!isset($_SESSION['cid'])){
    header("location:login.php");
    exit;
}
$cid = $_SESSION['cid'];
$apps = mysqli_query($conn, "SELECT * FROM applications WHERE citizen_id=$cid ORDER BY applied_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Application Status - Digital Nepal</title>
<link rel="icon" href="image/image.png" type="image/png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container my-5">
<h3>Your Application Status</h3>
<table class="table table-striped mt-3">
    <thead>
        <tr>
            <th>Application ID</th>
            <th>Service</th>
            <th>Status</th>
            <th>Applied Date</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($apps)){ ?>
        <tr>
            <td><?php echo $row['app_id']; ?></td>
            <td><?php echo $row['service_type']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['applied_date']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<a href="apply.php" class="btn btn-primary">Apply New Service</a>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js" defer></script>
</body>
</html>
