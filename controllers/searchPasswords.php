<?php
session_start();
require '../config/connection.php';

if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if no user is logged in
    header("Location: ../LogIn.php");
    exit();
}


// Retrieve the user's information
$user_id = $_SESSION['user_id'];

// Define encryption key and functions
define('ENCRYPTION_KEY', 'your-secret-key-here'); // Use a strong secret key

// Function to decrypt password (assuming you have a function like this)
function decrypt_password($encrypted_password) {
    $data = base64_decode($encrypted_password);
    $iv = substr($data, 0, 16);
    $encrypted = substr($data, 16);
    return openssl_decrypt($encrypted, 'AES-256-CBC', ENCRYPTION_KEY, 0, $iv);
}

// Fetching the user's passwords based on the search query
$searchTerm = $_GET['search'] ?? '';
$searchTermWildcard = '%' . $searchTerm . '%';

if ($searchTerm === '') {
    // Fetch all passwords if search term is empty
    $query = "SELECT * FROM passwords WHERE user_id = ? ORDER BY id ASC";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $user_id);
} else {
    // Fetch filtered passwords
    $query = "SELECT * FROM passwords WHERE user_id = ? AND (name LIKE ? OR email LIKE ?) ORDER BY id ASC";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('iss', $user_id, $searchTermWildcard, $searchTermWildcard);
}
$stmt->execute();
$result = $stmt->get_result();
$passwords = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();


// Return the filtered passwords as HTML
foreach ($passwords as $password) {
    echo '<div class="task-container" id="task' . $password['id'] . '" data-password-id="' . $password['id'] . '" data-password-title="' . htmlspecialchars($password['name']) . '" data-password-username="' . htmlspecialchars($password['email']) . '" data-password-password="' . htmlspecialchars($password['password']) . '">';
    echo '<div class="task-title">';
    echo '<h3>' . htmlspecialchars($password['name']) . '</h3>';
    echo '<img src="assets/trash-no-hover.svg" alt="delete" class="trashcan" data-task-id="' . $password['id'] . '">';
    echo '</div>';
    echo '<div class="task-content">';
    echo '<p>Username: ' . htmlspecialchars($password['email']) . '</p>';
    echo '<p>Password: <span id="password-' . $password['id'] . '">********</span></p>';
    echo '</div>';
    echo '<hr>';
    echo '<div class="task-done">';
    echo '<button class="password-show" onclick="togglePassword(this, \'password-' . $password['id'] . '\')" data-password="' . htmlspecialchars(decrypt_password($password['password'])) . '">Show</button>';
    echo '</div>';
    echo '</div>';
}
?>