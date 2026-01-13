<?php
// MySQL credentials
$host = "localhost";
$user = "root";
$password = "";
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

// Get form data and escape it
$name = isset($_POST['name']) ? mysql_real_escape_string($_POST['name']) : '';
$age = isset($_POST['age']) ? (int)$_POST['age'] : 0;
$email = isset($_POST['email']) ? mysql_real_escape_string($_POST['email']) : '';
$phone = isset($_POST['phone']) ? mysql_real_escape_string($_POST['phone']) : '';
$address = isset($_POST['address']) ? mysql_real_escape_string($_POST['address']) : '';

// Insert into database
$query = "INSERT INTO clients (name, age, email, phone, address)
          VALUES ('$name', $age, '$email', '$phone', '$address')";

if (mysql_query($query)) {
    // ✅ Redirect to client login page after successful registration
    header("Location: clientlogin.php?status=success");

    exit;
} else {
    echo "<h2 style='color: red; text-align: center;'>Error: " . mysql_error() . "</h2>";
}

// Close connection
mysql_close($conn);
?>
