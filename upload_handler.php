<?php
// upload_handler.php
include 'dbconnect.php';
include 'includes/functions.php';

if(isset($_POST['submit'])) {

    // Sanitize input fields
    $first_name = sanitizeInput($_POST['first_name']);
    $last_name = sanitizeInput($_POST['last_name']);
    $username = sanitizeInput($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $gender = sanitizeInput($_POST['gender']);
    $dob = $_POST['dob'];
    $nationality = sanitizeInput($_POST['nationality']);
    $bio = sanitizeInput($_POST['bio']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $alt_phone = sanitizeInput($_POST['alt_phone']);
    $website = sanitizeInput($_POST['website']);
    $address1 = sanitizeInput($_POST['address1']);
    $address2 = sanitizeInput($_POST['address2']);
    $city = sanitizeInput($_POST['city']);
    $state = sanitizeInput($_POST['state']);
    $postal_code = sanitizeInput($_POST['postal_code']);
    $security_question = sanitizeInput($_POST['security_question']);
    $security_answer = sanitizeInput($_POST['security_answer']);
    $two_factor = isset($_POST['two_factor']) ? 1 : 0;
    $terms = isset($_POST['terms']) ? 1 : 0;
    $subscribe = isset($_POST['subscribe']) ? 1 : 0;
    $contact_method = sanitizeInput($_POST['contact_method']);
    $color_theme = sanitizeInput($_POST['color_theme']);
    $meeting_time = $_POST['meeting_time'];
    $availability_date = $_POST['availability_date'];
    $skill_level = intval($_POST['skill_level']);

    // Upload profile image
    $profile_image = "";
    if(isset($_FILES['profile_image']) && $_FILES['profile_image']['name'] != ""){
        $profile_image = uploadFile($_FILES['profile_image'], "uploads/images/");
    }

    // Upload document file
    $document_file = "";
    if(isset($_FILES['document_file']) && $_FILES['document_file']['name'] != ""){
        $document_file = uploadFile($_FILES['document_file'], "uploads/documents/");
    }

    // Insert into database
    $sql = "INSERT INTO registrations 
        (first_name, last_name, username, password, gender, dob, profile_image, nationality, bio, email, phone, alt_phone, website, address1, address2, city, state, postal_code, security_question, security_answer, two_factor, terms, subscribe, contact_method, color_theme, meeting_time, availability_date, skill_level, document_file)
        VALUES 
        ('$first_name', '$last_name', '$username', '$password', '$gender', '$dob', '$profile_image', '$nationality', '$bio', '$email', '$phone', '$alt_phone', '$website', '$address1', '$address2', '$city', '$state', '$postal_code', '$security_question', '$security_answer', $two_factor, $terms, $subscribe, '$contact_method', '$color_theme', '$meeting_time', '$availability_date', $skill_level, '$document_file')";

    if($conn->query($sql) === TRUE){
        echo "<p>Registration successful!</p>";
        echo "<a href='view.php'>View Registrations</a>";
    } else {
        echo "Error: " . $conn->error;
    }

}
?>
