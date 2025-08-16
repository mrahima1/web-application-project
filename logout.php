
<?php
session_start();
session_enset();
session_destroy();
exit();

 
<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>
</head>
<body>
    <h2>You have been logged out</h2>
    <p>Click <a href="index.php">here</a> to log in again.</p>
</body>
</html>
