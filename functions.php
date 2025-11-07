<?php
// functions.php

// Sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Format full name
function fullName($first, $last) {
    return ucfirst($first) . " " . ucfirst($last);
}

// Upload file (images/documents)
function uploadFile($file, $target_dir) {
    $filename = time() . '_' . basename($file["name"]);
    if (move_uploaded_file($file["tmp_name"], $target_dir . $filename)) {
        return $filename;
    } else {
        return "";
    }
}
?>
