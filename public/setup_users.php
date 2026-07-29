<?php
require_once '../config/database.php';

// Set password for all users: "password123"
$raw_password = "password123";
$hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);

$users = [
    ['juan', $hashed_password, 'Juan Dela Cruz'],
    ['maria', $hashed_password, 'Maria Clara'],
    ['pedro', $hashed_password, 'Pedro Penduko']
];

try {
    // Clear the table first
    $pdo->exec("DELETE FROM users");

    $stmt = $pdo->prepare("INSERT INTO users (username, password, fullname) VALUES (?, ?, ?)");
    
    foreach ($users as $user) {
        $stmt->execute($user);
    }

    echo "<h3>Great! Users have been set up and passwords are correctly hashed!</h3>";
    echo "<p>You can now log in using username: <b>juan</b> and password: <b>password123</b></p>";
    echo "<a href='index.php'>Back to Login Page</a>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>