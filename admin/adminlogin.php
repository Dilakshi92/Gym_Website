<?php

// MySQL credentials
$host = "localhost";
$user = "root";
$password = ""; // leave blank if there's no password
$dbname = "fitzone";

// Connect to MySQL
$conn = mysql_connect($host, $user, $password);
if (!$conn) {
    die("Could not connect to MySQL: " . mysql_error());
}

// Select the database
$db_selected = mysql_select_db($dbname, $conn);
if (!$db_selected) {
    die("Can't use database $dbname: " . mysql_error());
}

// Get the input from the form
$username = isset($_POST['username']) ? mysql_real_escape_string($_POST['username']) : '';
$password = isset($_POST['password']) ? md5($_POST['password']) : '';

// Check login
$query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
$result = mysql_query($query);

if (!$result) {
    die("Query failed: " . mysql_error());
}

if (mysql_num_rows($result) == 1) {
    echo "<h2 style='color: green; text-align: center;'>Login successful. Welcome, $username!</h2>";
    // Optional: Redirect to dashboard.php
    header("Location: dashboard.php"); exit;
} else {
    echo "<h2 style='color: red; text-align: center;'>Invalid username or password.</h2>";
}
?>
