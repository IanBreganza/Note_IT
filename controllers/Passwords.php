<?php
session_start();
require '../config/connection.php';

if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if no user is logged in
    header("Location: ../LogIn.php");
    exit();
}

// Define encryption key and functions
define('ENCRYPTION_KEY', 'your-secret-key-here'); // Use a strong secret key

// Retrieve the user's information
$user_id = $_SESSION['user_id'];

function encrypt_password($password) {
    $iv = random_bytes(16); // Generate IV
    $encrypted = openssl_encrypt($password, 'AES-256-CBC', ENCRYPTION_KEY, 0, $iv);
    return base64_encode($iv . $encrypted); // Return IV + encrypted password
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['password_id']) && !empty($_POST['password_id'])) {
        // Update existing password
        $password_id = $_POST['password_id'];
        $title = $_POST['title'];
        $username = $_POST['username'];
        $password = encrypt_password($_POST['password']);

        $query = "UPDATE passwords SET name = ?, email = ?, password = ? WHERE id = ? AND user_id = ?";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('sssii', $title, $username, $password,  $password_id, $user_id);
        if ($stmt->execute()) {
            $_SESSION['toast_message'] = "Password updated successfully!";
        } else {
            $_SESSION['error_message'] = "Failed to update password.";
        }
        $stmt->close();
    } else {
        // Add new password
        $title = $_POST['title'];
        $username = $_POST['username'];
        $password = encrypt_password($_POST['password']);
        $url = $_POST['url'];

        $query = "INSERT INTO passwords (user_id, name, email, password) VALUES (?, ?, ?, ?)";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('isss', $user_id, $title, $username, $password);
        if ($stmt->execute()) {
            $_SESSION['toast_message'] = "Password added successfully!";
        } else {
            $_SESSION['error_message'] = "Failed to add password.";
        }
        $stmt->close();
    }

    header("Location: ../Passwords.php");
    exit();
}
?>