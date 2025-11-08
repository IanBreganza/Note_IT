<?php
session_start();
require 'config/connection.php';

if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if no user is logged in
    header("Location: LogIn.php");
    exit();
}

// Define encryption key and functions
define('ENCRYPTION_KEY', 'your-secret-key-here'); // Use a strong secret key

// Retrieve the user's information
$user_id = $_SESSION['user_id'];
$displayname = $_SESSION['displayname'] ?? 'Guest';

// Fetching the user's passwords
$query = "SELECT * FROM passwords WHERE user_id = ? ORDER BY id ASC";
$stmt = $connection->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$passwords = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$toastMessage = '';
if (isset($_SESSION['toast_message'])) {
    $toastMessage = $_SESSION['toast_message'];
    unset($_SESSION['toast_message']);
}
$errorMessage = '';
if (isset($_SESSION['error_message'])) {
    $errorMessage = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

// Function to decrypt password (assuming you have a function like this)
function decrypt_password($encrypted_password) {
    $data = base64_decode($encrypted_password);
    $iv = substr($data, 0, 16);
    $encrypted = substr($data, 16);
    return openssl_decrypt($encrypted, 'AES-256-CBC', ENCRYPTION_KEY, 0, $iv);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Passwords</title>
<link rel="icon" href="assets/Favicon.png" type="image/png">
<link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>
<link rel="stylesheet" href="styles/style.css">
<link rel="stylesheet" href="styles/style_Tablet.css">
<link rel="stylesheet" href="styles/style_Phone.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<script src="script/notes.js" defer></script>
</head>
<body>
    <div id="toast-success" class="toast">
        <span id="toast-icon" class="icon"><i class="fas fa-check-circle"></i></span>
        <span id="toast-success-message"><?php echo htmlspecialchars($toastMessage); ?></span>
    </div>
    <div id="toast-error" class="toast">
        <span id="toast-error-icon" class="icon"><i class="fas fa-times-circle"></i></span>
        <span id="toast-error-message"><?php echo htmlspecialchars($errorMessage); ?></span>
    </div>

    <nav class="up">
        <div class="logo">
            <a href="Dashboard.php">
                <img src="assets/Logo.svg" alt="Logo">
            </a>
            <a href="Dashboard.php">
                <h3>NoteIt</h3>
            </a>


            <!-- Mobile Navigation Bar -->
            <div class="burger" onclick=showSidebar()>
                <a href="#"> <img src="assets/Burger.svg" alt="Menu"> </a>
            </div>

            <div class="user">

            </div>
        </div>
        <ul class="sidebar">
            <br>
            <li class="closesidebar" onclick=hideSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg"
                        height="38" viewBox="0 96 960 960" width="38">
                        <path
                            d="m249 849-42-42 231-231-231-231 42-42 231 231 231-231 42 42-231 231 231 231-42 42-231-231-231 231Z"
                            fill="white" />
                    </svg></a></li>
            <br><br>
            <li><a href="accountManager.php"><img src="assets/profile-user.svg" alt="Profile ">Profile</a></li>
            <br><br>
            <li><a href="Dashboard.php"><img src="assets/dashboard.svg" alt="Logo">Dashboard</a></li>
            <br><br>
            <li><a href="Notes.php"><img src="assets/notes.svg" alt="dashboard">Notes</a></li>
            <br><br>
            <li><a href="Tasks.php"><img src="assets/tasks.svg" alt="dashboard">Tasks</a></li>
            <br><br>
            <li><a href="Planner.php"><img src="assets/planner.svg" alt="dashboard">Calendar</a></li>
            <br><br>
            <li><a href="./controllers/otp-passpage.php"><img src="assets/password.svg" alt="dashboard">Passwords</a>
            </li>
            <br><br>
            <li><a href="FAQs.php"><img src="assets/F.A.Q.svg" alt="dashboard">FAQ</a></li>
            <br><br>
            <li><a href="settings.php"><img src="assets/Setting.svg" alt="dashboard">Settings</a></li>
            <br>
        </ul>
    </nav>

    <!-- hide and show sidebar -->
    <script>
        function showSidebar() {
            const sidebar = document.querySelector('.sidebar')
            sidebar.style.display = 'flex'
        }
        function hideSidebar() {
            const sidebar = document.querySelector('.sidebar')
            sidebar.style.display = 'none'
        }
    </script>

<div class="main-container">
        <div class="nav-main">
            <div class="nav-container">
                <div class="nav-content-container">
                    <div class="nav-logo">
                    <a href="accountManager.php"><img src="assets/profile-user.svg" alt="Logo"></a>
                    <a href="accountManager.php"><h3>Profile</h3></a>
                    </div>
                    <a href="Dashboard.php">
                        <div class="nav-style">
                            <img src="assets/dashboard.svg" alt="dashboard">
                            <h3>Dashboard</h3>
                        </div>
                    </a>
                    <a href="Notes.php">
                        <div class="nav-style">
                            <img src="assets/notes.svg" alt="dashboard">
                            <h3>Notes</h3>
                        </div>
                    </a>
                    <a href="Tasks.php">
                        <div class="nav-style">
                            <img src="assets/tasks.svg" alt="dashboard">
                            <h3>Tasks</h3>
                        </div>
                    </a>
                    <a href="Planner.php">
                        <div class="nav-style">
                            <img src="assets/planner.svg" alt="dashboard">
                            <h3>Planner</h3>
                        </div>
                    </a>
                    <a href="./controllers/otp-passpage.php">
                        <div class="nav-style">
                            <img src="assets/password.svg" alt="dashboard">
                            <h3>Passwords</h3>
                        </div>
                    </a>
                    <!-- Add FAQ stuff -->
                    <a href="FAQs.php">
                        <div class="nav-style">
                            <img src="assets/F.A.Q.svg" alt="dashboard">
                            <h3>F.A.Q.s</h3>
                        </div>
                    </a>
                    <a href="settings.php">
                        <div class="nav-style">
                            <img src="assets/Setting.svg" alt="dashboard">
                            <h3>Settings</h3>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div class="password-content-container">
            <div class="greeting-container">
                <h1>Good Day, <?php echo htmlspecialchars($displayname); ?> :)</h1>
            </div>
            <div class="contents">
                <div class="search">
                    <input type="text" id="searchInput" placeholder="Search....">
                </div>

                <div id="passwords-section" class="Tasks">
                    <h1 class = "password-h1">Passwords</h1>
                    <button id="createTaskButton">Add Password</button>
                </div>

                <div class="tasks" id="tasksContainer">
                    <?php foreach ($passwords as $password): ?>
                        <div class="task-container" id="task<?php echo $password['id']; ?>" data-password-id="<?php echo $password['id']; ?>" data-password-title="<?php echo htmlspecialchars($password['name']); ?>" data-password-username="<?php echo htmlspecialchars($password['email']); ?>" data-password-password="<?php echo htmlspecialchars($password['password']); ?>">
                            <div class="task-title">
                                <h3><?php echo htmlspecialchars($password['name']); ?></h3>
                                <img src="assets/trash-no-hover.svg" alt="delete" class="trashcan" data-task-id="<?php echo $password['id']; ?>">
                            </div>
                            <div class="task-content">
                                <p>Username: <?php echo htmlspecialchars($password['email']); ?></p>
                                <p>Password: <span id="password-<?php echo $password['id']; ?>">********</span>
                                </p>
                            </div>
                            <hr>
                            <div class="task-done">
                            <button class="password-show" onclick="togglePassword(this, 'password-<?php echo $password['id']; ?>')" data-password="<?php echo htmlspecialchars(decrypt_password($password['password'])); ?>">Show</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div id="passwordModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2 id="modalTitle">Create Password</h2> <br>
            <hr>
            <form id="createPasswordForm" action="controllers/Passwords.php" method="POST">
                <input type="hidden" id="passwordId" name="password_id">
                <input type="hidden" id="userId" name="user_id" value="<?php echo $user_id; ?>">
                <label for="passwordTitle">Title:</label>
                <input class="input-password-box" type="text" id="passwordTitle" name="title" required>
                <label for="passwordUsername">Email:</label>
                <input class="input-password-box" type="text" id="passwordUsername" name="username" required>
                <label for="passwordPassword">Password:</label>
                <input class="input-password-box" type="text" id="passwordPassword" name="password" required>
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="delete-modal-content">
            <span class="close" id="deleteModalClose">&times;</span>
            <div class="delete-modal-title">
                <h2 id="modalTitle">Confirm Delete?</h2> <br>
                <hr>
            </div>
            <div class="delete-modal-buttons">
                <button id="confirmDelete">Yes</button>
                <button id="cancelDelete">No</button>
            </div>
        </div>
    </div>

</body>
<script>
    function togglePassword(button, passwordId) {
    const passwordSpan = document.getElementById(passwordId);
    const decryptedPassword = button.getAttribute('data-password');

    if (passwordSpan.textContent === '********') {
        passwordSpan.textContent = decryptedPassword;
        button.textContent = 'Hide';
    } else {
        passwordSpan.textContent = '********';
        button.textContent = 'Show';
    }
}
document.addEventListener('DOMContentLoaded', function() {
    const passwordsContainer = document.getElementById('tasksContainer'); 
    const modal = document.getElementById("passwordModal");
    const deleteModal = document.getElementById('deleteModal');
    const deleteModalClose = document.getElementById('deleteModalClose');
    const confirmDelete = document.getElementById('confirmDelete');
    const cancelDelete = document.getElementById('cancelDelete');
    const closeModal = document.getElementById("closeModal");
    const userId = document.getElementById('userId').value;
    let passwordIdToDelete = null;
    let passwordContainerToDelete = null;

    // Open the "Create Password" modal
    document.getElementById("createTaskButton").onclick = function() {
        openPasswordModal("Create Password");
    };

    function openPasswordModal(title, passwordId = "", passwordTitle = "", passwordUsername = "", passwordPassword = "", passwordURL = "") {
        document.getElementById("modalTitle").innerText = title;
        document.getElementById("passwordId").value = passwordId || ""; // Password ID is only set for editing
        document.getElementById("passwordTitle").value = passwordTitle || "";
        document.getElementById("passwordUsername").value = passwordUsername || "";
        document.getElementById("passwordPassword").value = passwordPassword || "";
        modal.style.display = "block";
    }

    // Close modals
    deleteModalClose.onclick = cancelDelete.onclick = function() {
        deleteModal.style.display = "none";
    };
    closeModal.onclick = function(){
        modal.style.display="none";
    }
    window.onclick = function(event) {
        if (event.target == modal) modal.style.display = "none";
        if (event.target == deleteModal) deleteModal.style.display = "none";
    };

    // Listen for delete clicks and container clicks in a delegated way
    passwordsContainer.addEventListener('click', function(event) {
        const target = event.target;
        const passwordContainer = target.closest('.task-container');
        const passwordId = passwordContainer?.dataset.passwordId;

        // Open edit modal if clicking on password container but not delete
        if (passwordContainer && !target.classList.contains('trashcan') && !target.classList.contains('password-show')) {
            const passwordTitle = passwordContainer.dataset.passwordTitle;
            const passwordUsername = passwordContainer.dataset.passwordUsername;
            openPasswordModal("Edit Password", passwordId, passwordTitle, passwordUsername);
        }

        // Open delete modal
        if (target.classList.contains('trashcan')) {
            passwordIdToDelete = passwordId;
            passwordContainerToDelete = passwordContainer;
            deleteModal.style.display = "block";
        }
    });

    // Confirm deletion
    confirmDelete.onclick = function() {
        if (passwordIdToDelete && passwordContainerToDelete) deletePassword(passwordIdToDelete);
    };

    function deletePassword(passwordId) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'controllers/delete_password.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                passwordContainerToDelete.remove();
                showToast('success', "Password deleted successfully!");
                deleteModal.style.display = "none";
            }
        };
        xhr.send('password_id=' + passwordId);
    }

    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function() {
        const searchTerm = this.value;
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'controllers/searchPasswords.php?search=' + encodeURIComponent(searchTerm), true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                passwordsContainer.innerHTML = xhr.responseText;
            }
        };
        xhr.send();
    });

    window.addEventListener('DOMContentLoaded', (event) => {
        const successMessage = <?php echo json_encode($toastMessage); ?>;
        if (successMessage) {
            showToast('success', successMessage);
        }
    });

    function showToast(type, message) {
        console.log("Toast type:", type, "Message:", message); // Debug
        const toast = document.getElementById("toast-" + type);
        toast.querySelector('#toast-' + type + '-message').textContent = message;
        toast.classList.add("show");
        setTimeout(() => {
            toast.classList.remove("show");
        }, 3000);
    }
});
</script>
</html>