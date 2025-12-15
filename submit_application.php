<?php
include 'db/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Handle file uploads
    $uploadedFiles = [];
    foreach ($_FILES['docs']['tmp_name'] as $key => $tmp_name) {
        $file_name = time() . "_" . basename($_FILES['docs']['name'][$key]); // unique file name
        $file_tmp = $_FILES['docs']['tmp_name'][$key];

        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true); // create folder if not exists
        }

        if (move_uploaded_file($file_tmp, "uploads/" . $file_name)) {
            $uploadedFiles[] = $file_name;
        }
    }

    // Convert uploaded file names to JSON to store in DB
    $filesJSON = json_encode($uploadedFiles);

    // Save to database
    $sql = "INSERT INTO applications (service, name, email, documents) VALUES ('$service', '$name', '$email', '$filesJSON')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>Application submitted successfully!</h3>";
        echo "<p><a href='index.php'>Go back to services</a></p>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
