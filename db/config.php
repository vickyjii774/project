<?php
$conn = mysqli_connect("localhost", "root", "", "e_governance_db");
if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>
