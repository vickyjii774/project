<?php
session_start();
include '../db/config.php';
if(!isset($_SESSION['admin'])){
    header("location:admin_login.php");
    exit;
}

// Approve or Reject
if(isset($_GET['approve'])){
    $id = (int)$_GET['approve'];
    mysqli_query($conn, "UPDATE applications SET status='Approved' WHERE app_id=$id");
}
if(isset($_GET['reject'])){
    $id = (int)$_GET['reject'];
    mysqli_query($conn, "UPDATE applications SET status='Rejected' WHERE app_id=$id");
}

$apps = mysqli_query($conn, "SELECT applications.*, citizens.name FROM applications JOIN citizens ON applications.citizen_id=citizens.id ORDER BY applied_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Digital Nepal</title>
<link rel="icon" href="image/image.png" type="image/png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container my-5">
<h3>Admin Dashboard</h3>
<a href="admin_login.php" class="btn btn-danger mb-3">Logout</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Application ID</th>
            <th>Citizen Name</th>
            <th>Service</th>
            <th>Status</th>
            <th>Applied Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($apps)){ ?>
        <tr>
            <td><?php echo $row['app_id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['service_type']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['applied_date']; ?></td>
            <td>
                <?php if($row['status']=='Pending'){ ?>
                <a href="?approve=<?php echo $row['app_id']; ?>" class="btn btn-success btn-sm">Approve</a>
                <a href="?reject=<?php echo $row['app_id']; ?>" class="btn btn-danger btn-sm">Reject</a>
                <?php } else echo '-'; ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/main.js" defer></script>
</body>
</html>
