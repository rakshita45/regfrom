<?php
// edit.php
include 'dbconnect.php';
include 'includes/functions.php';

if(!isset($_GET['id'])) {
    die("ID not provided.");
}

$id = intval($_GET['id']);

// Fetch existing data
$sql = "SELECT * FROM registrations WHERE id=$id";
$result = $conn->query($sql);
if($result->num_rows == 0) {
    die("Record not found.");
}
$row = $result->fetch_assoc();

// Handle form submission
if(isset($_POST['update'])){
    $first_name = sanitizeInput($_POST['first_name']);
    $last_name = sanitizeInput($_POST['last_name']);
    $email = sanitizeInput($_POST['email']);

    $sql_update = "UPDATE registrations SET first_name='$first_name', last_name='$last_name', email='$email' WHERE id=$id";
    if($conn->query($sql_update) === TRUE){
        echo "<p>Record updated successfully!</p>";
        echo "<a href='view.php'>Back to List</a>";
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main>
    <h1>Edit Registration</h1>
    <form action="" method="post">
        First Name: <input type="text" name="first_name" value="<?= $row['first_name']; ?>" required><br>
        Last Name: <input type="text" name="last_name" value="<?= $row['last_name']; ?>" required><br>
        Email: <input type="email" name="email" value="<?= $row['email']; ?>" required><br>
        <button type="submit" name="update">Update</button>
    </form>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
