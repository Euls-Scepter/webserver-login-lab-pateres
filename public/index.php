<?php
session_start();
require_once '../config/database.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['fullname'];
            $success = "Successful Login! Redirecting to dashboard...";
            
            // Mo-delay og kadiyot (1.5 seconds) aron makita ang success message sa dili pa mo-redirect
            header("refresh:1.5;url=dashboard.php");
        } else {
            $error = "Invalid username or password!";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Simple Login System</title>
</head>
<body>
    <h2>Simple Login System</h2>
    <form method="POST" action="">
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <?php if (!empty($success)) echo "<p style='color:green; font-weight:bold;'>$success</p>"; ?>
        
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Login</button>
        <button type="reset">Reset</button>
    </form>
</body>
</html>