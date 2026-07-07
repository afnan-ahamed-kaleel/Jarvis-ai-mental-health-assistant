<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: signup.php");
        exit();
    }

    // Check if username is already taken
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $_SESSION['error'] = "Username is already taken.";
        header("Location: signup.php");
        exit();
    }

    // INDUSTRIAL SECURITY: Hash the password using modern BCRYPT
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Save user to database
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Account created! You can now sign in.";
        header("Location: signup.php");
    } else {
        $_SESSION['error'] = "Something went wrong. Try again.";
        header("Location: signup.php");
    }
    exit();
}
?>