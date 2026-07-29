<?php
session_start();

// Destroy all session data
$_SESSION = array();

// Delete the session cookie if it exists
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logout - Simple Login System</title>
    <!-- Automatically redirects back to index.php after 1.5 seconds -->
    <meta http-equiv="refresh" content="1.5;url=index.php">
</head>
<body style="font-family: Arial, sans-serif; text-align: center; margin-top: 50px;">
    <h3 style="color: green;">You have successfully logged out!</h3>
    <p>Redirecting to login page...</p>
</body>
</html>