<?php
session_start();
require 'config/connection.php';
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if no user is logged in
    header("Location: LogIn.php");
    exit();
}
//User's info
$user_id = $_SESSION['user_id'];
$displayname = $_SESSION['displayname'];

$query = "SELECT * FROM user WHERE id =?";
$stmt = $connection->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Manager</title>
    <link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/style_Tablet.css">
    <link rel="stylesheet" href="styles/style_Phone.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="script/signUp.js" defer></script>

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

        <!-- Content Section -->
        <div class="content-container">
            <div class="greeting-container">
                <h1>Good Morning, <?php echo $displayname; ?></h1>
            </div>
            <div class="contents">
                <div class="manager-container">
                    <div class="manager-content">
                        <div class="pfp">
                            <img src="assets/Burger.svg" alt="manager">
                        </div>
                        <div class="info-wrapper">
                            <div class="basic-info-container">
                                <form id="user-info-form" method="post" action="controllers/save_user_info.php">
                                    <h3>Basic Information:</h3>
                                    <div class="basic-info">
                                        <label for="fname">First Name:</label>
                                        <input type="text" id="fname" name="fName"
                                            value="<?php echo $user['firstname']; ?>"><br><br>
                                        <label for="lname">Last Name:</label>
                                        <input type="text" id="lname" name="lName"
                                            value="<?php echo $user['lastname']; ?>"><br><br>
                                        <label for="bdate">Birthdate:</label>
                                        <input type="date" id="bdate" name="bDate" max="2010-12-31" min="1920-01-01"
                                            value="<?php echo $user['birthday'] ?>"><br><br>
                                        <label for="sex">Sex:</label>
                                        <select id="sex" name="sex" required>
                                            <option value="">Select your sexual orientation</option>
                                            <option value="Male" <?php echo ($user['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                            <option value="Female" <?php echo ($user['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                        </select><br><br>
                                        <button type="submit" id="save-binfo-btn" name="save-binfo">Save</button>
                                    </div>
                                </form>
                            </div>

                            <div class="account-info-container">
                                <h3>Account Information:</h3>
                                <div class="account-info">
                                    <form id="account-info-form" method="post" action="controllers/otp-changepw.php">
                                        <label for="dname">Display Name:</label>
                                        <input type="text" id="dname" name="displayname"
                                            value="<?php echo $user['displayname']; ?>" readonly><br><br>
                                        <label for="email">Email:</label>
                                        <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" readonly><br><br>
                                        <label for="password">Change Password:</label>
                                        <input type="password" id="password" name="password" required><br><br>
                                        <span id="password-error" class="error">Password must be at least 8 characters
                                            long.</span>
                                        <label for="confirm-password">Old Password:</label>
                                        <input type="password" id="confirm-password" name="old_password" required><br><br>
                                        <button type="submit" id="save-binfo-btn1" name="save-account-info">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const successMessage = <?php echo json_encode($toastMessage); ?>;
        const errorMessage = <?php echo json_encode($errorMessage); ?>;
        
        if (successMessage) {
            showToast('success', successMessage);
        } else if (errorMessage) {
            showToast('error', errorMessage);
        }

        function showToast(type, message) {
            const toastSuccess = document.getElementById("toast-success");
            const toastError = document.getElementById("toast-error");
            
            if (type === 'success') {
                toastSuccess.querySelector('#toast-success-message').textContent = message;
                toastSuccess.classList.add("show");
                setTimeout(() => {
                    toastSuccess.classList.remove("show");
                }, 3000);
            } else if (type === 'error') {
                toastError.querySelector('#toast-error-message').textContent = message;
                toastError.classList.add("show");
                setTimeout(() => {
                    toastError.classList.remove("show");
                }, 3000);
            }
        }
        //live error sa password kung lessthan 8 haracters
    document.getElementById("password").addEventListener("input", function() {
        const password = this.value;
        const passError = document.getElementById("password-error");
        
        if (password.length < 8) {
            passError.style.display = "block"; 
        } else {
            passError.style.display = "none"; 
        }
    });
    </script>
</body>

</html>