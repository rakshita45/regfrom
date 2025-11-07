<?php
// delete.php
include 'dbconnect.php';

if(!isset($_GET['id'])) {
    die("ID not provided.");
}

$id = intval($_GET['id']);

// Delete the record
$sql = "DELETE FROM registrations WHERE id=$id";
if($conn->query($sql) === TRUE){
    header("Location: view.php");
    exit;
} else {
    echo "Error deleting record: " . $conn->error;
}
?>
