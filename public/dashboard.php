<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></h1>
    <p>Simple Login System</p>
    <p>System Integration and Architecture 1</p>
    <a href="logout.php">Logout</a>
</body>
</html>