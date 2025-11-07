<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Registration - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main>
    <h1>Welcome to Our Online Registration</h1>
    <p>This web application allows users to register, upload files, and manage their profiles.</p>
    
    <div class="nav-buttons">
        <a href="register.php" class="btn">Register Now</a>
        <a href="view.php" class="btn">View Registrations</a>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="script.js"></script>
</body>
</html>
