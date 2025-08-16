<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'connectdb.php';
 
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
 
    if (empty($username) || empty($password) || empty($email)){
        $error = "Username, password and email are required";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
        $stmt->execute([$username, $hashed_password, $email]);
        $success = "Registration successful! Your ID is: " . $db->lastInsertId();
    }
}

?>
 
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <title>User Registration</title>
    <link rel="stylesheet" type="text/css"href="styles.css">
</head>
<body>
    <h2>User Registration</h2>
    <?php
    if (isset($error)) echo "<p style='color: red;'>$error</p>";
    if (isset($success)) echo "<p style='color: green;'>$success</p>";
    ?>
    <form action="register.php" method="post">
        <input type="hidden" name="submit" value="1">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required><br><br>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required><br><br>
        <small>Password must be at least 12 characters and include uppercase, lowercase, number, and special character.</small><br><br>
        <button type="submit">Register</button>
        <input type="submit" value="Register">
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>
 
