<?php
session_start();
require_once 'db.php'; // Bring in our database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user inputs to prevent malicious code injections
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepare a secure SQL statement to find the user
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Securely compare the typed password against the hashed password in DB
        if (password_verify($password, $user['password'])) {
            // Success! Store user data in the session cookie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            header("Location: jarvis.php");
            exit();
        }
    }
    
    // If we reach this point, something went wrong
    $_SESSION['error'] = "Invalid username or password.";
    header("Location: index.php");
    exit();
}
?>