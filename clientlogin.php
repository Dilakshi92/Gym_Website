<?php
session_start(); // Start session to store client data
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = mysqli_connect("localhost", "root", "", "fitzone");

    if (!$conn) {
        die("Database connection failed");
    }

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "SELECT * FROM clients WHERE name = '$name' AND email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Store client info in session
        $_SESSION['client_name'] = $name;
        $_SESSION['client_email'] = $email;

        // Redirect to client panel
        header("Location: clientpanel.php");
        exit();
    } else {
        $message = "❌ Login failed. Please check your name and email.";
    }

    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Login</title>
    <style>
    body {
    background-color: #e8f5e9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    font-family: 'Poppins', sans-serif;
    margin: 0;
}

.login-card {
    background: linear-gradient(145deg, #ffffff, #f5f5f5);
    padding: 3rem;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(46, 125, 50, 0.15);
    width: 100%;
    max-width: 400px;
    transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
}

.login-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(46, 125, 50, 0.25);
}

h2 {
    margin-bottom: 2.25rem;
    text-align: center;
    color: #2e7d32;
    font-size: 2rem;
    font-weight: 600;
}

.form-group {
    margin-bottom: 1.75rem;
}

label {
    display: block;
    margin-bottom: 0.75rem;
    color: #4a5568;
    font-size: 0.9rem;
    font-weight: 500;
    letter-spacing: 0.5px;
}

input[type="text"],
input[type="email"] {
    width: 100%;
    padding: 0.9rem 1.2rem;
    border: 2px solid #d1d9e6;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f9f9f9;
}

input[type="text"]:focus,
input[type="email"]:focus {
    border-color: #2e7d32;
    box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
    outline: none;
    background: #ffffff;
}

button {
    width: 100%;
    padding: 0.9rem;
    background-color: #2e7d32;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1.05rem;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    cursor: pointer;
    box-shadow: 0 4px 6px rgba(46, 125, 50, 0.2);
}

button:hover {
    background-color: #388e3c;
    box-shadow: 0 6px 12px rgba(46, 125, 50, 0.25);
    transform: translateY(-2px);
}

button:active {
    transform: translateY(1px);
    box-shadow: 0 2px 4px rgba(46, 125, 50, 0.2);
}

.message {
    margin-top: 1.75rem;
    text-align: center;
    font-weight: 500;
    color: #2e7d32;
    font-size: 0.9rem;
    opacity: 0.9;
}
</style>
</head>
<body>
    <form action="clientlogin.php" method="POST" class="login-card">
        <h2>Client Login</h2>
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" required />
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" required />
        </div>
        <button type="submit">Login</button>
        <?php if (!empty($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
    </form>
</body>
</html>