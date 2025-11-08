<?php 
    session_start();
    require 'config/connection.php';
    if (!isset($_SESSION['user_id'])) {
        // Redirect to login page if no user is logged in
        header("Location: LogIn.php");
        exit();
    }

    // Retrieving the user's ID
    $user_id = $_SESSION['user_id'];
    
    $query = "SELECT notifications FROM user WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $settings = $result->fetch_assoc();
    $allowNotifications = $settings['notifications'];
    $stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <link rel="icon" href="assets/Favicon.png" type="image/png">
    <link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/style_Tablet.css">
    <link rel="stylesheet" href="styles/style_Phone.css">
    <link rel="stylesheet" href="script/settings.js">

    </head>
    <body>
        <!-- script for the clicky thingy -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    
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
    function showSidebar(){
      const sidebar = document.querySelector('.sidebar')
      sidebar.style.display = 'flex'
    }
    function hideSidebar(){
      const sidebar = document.querySelector('.sidebar')
      sidebar.style.display = 'none'
    }
</script>

        <!-- Navigation Bar Section -->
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

            <div class="contents">
                <div id="settings-section" class="Settings">
                    <h1>Settings</h1>
                </div>
                <div class="Settings">
                    <div class="settings-container">
                        <div class="settings-title">
                            <h3>Allow Notifications</h3>
                            <div class = "button-container">
                                <input type="checkbox" id="check-notifications" <?php echo $allowNotifications ? 'checked' : ''; ?>>
                                <label for="check-notifications" class="button"></label>
                            </div>
                        </div>
                    </div>
                    <!-- for clickable tas may lalabas sa ilalim na about -->
                        <div class="settings-about-window" onclick="toggleAboutText('.settings-about-text')">   
                        <div class="settings-title">
                            <h3>About NoteIt</h3>
                        </div>
                        <p class="settings-about-text">NoteIt is a collaborative project made by third-year Computer Science students from National University Laguna. NoteIt offers tools for note-taking, task management, event planning, and password security in one accessible space.</p>
                    </div>
                    
                    <div class="settings-container">
                        <div class="settings-title">
                            <h3>Version</h3>
                            <p>v100392.22</p>
                        </div>
                    </div>
                    <!-- clickble part 2 -->
                    <div class="settings-privacy-window" onclick="toggleAboutText('.settings-privacy-text')">
                        <div class="settings-title">
                            <h3>Privacy</h3>
                        </div>
                        <p class="settings-privacy-text">At NoteIt, your privacy is important to us. This Privacy Policy outlines how we collect, use, disclose, and safeguard your information when you use our website and services. NoteIt collects basic user information, and the data collected is solely to improve our services. We do not share, sell, or distribute your information without your consent. For data security, we implement measures to protect your information from unauthorized access, alteration, or disclosure. The passwords and sensitive information stored in the password manager are also encrypted and can only be accessed by you. We may update this Privacy Policy periodically to reflect changes in our practices or legal requirements. Any changes will be posted on this page, and your continued use of NoteIt signifies your acceptance of these updates.</p>
                    </div>


                    <!-- sabi ni dave ganto daw i was held hostage ;-; skill issue daw pagnag misclick -->
                    <a href="controllers/logout.php">
                        <div class="settings-container">
                        <div class="settings-title">
                            <h3>LogOut</h3>
                           <img src="assets/logout.svg" alt="SeeYah">
                        </div>
                    </div>
                    </a>
                    

                </div>
            </div>
        </div>
    </div>
</body>
<script>
    function toggleAboutText(paragraphClass) {
        const textElement = document.querySelector(paragraphClass);
        
        // Toggle between hiding and showing the paragraph
        if (textElement.style.display === 'none' || textElement.style.display === '') {
            textElement.style.display = 'block';
        } else {
            textElement.style.display = 'none';
        }
    }

    document.getElementById('check-notifications').addEventListener('change', function() {
    const allowNotifications = this.checked ? 1 : 0;
    fetch('controllers/update_settings.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `allow_notifications=${allowNotifications}&user_id=<?php echo $user_id; ?>`
    });
    });
</script>
</html>