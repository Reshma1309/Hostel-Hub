<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "online_hostel");

if (!$conn) {
    // Use an alert box to display the error message
    echo "<script>alert('Database not connected: " . mysqli_error($conn) . "');</script>";
    exit(); // Stop the script if the connection fails
} 
?>
