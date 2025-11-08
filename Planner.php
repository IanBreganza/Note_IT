<?php
session_start();
require 'config/connection.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $displayname = $_SESSION['displayname'];

    // Generate the table name based on user ID
    $table_name = "User_" . $user_id . "_events_table";

    $query = "CREATE TABLE IF NOT EXISTS `$table_name` (
        `event_id` INT AUTO_INCREMENT PRIMARY KEY,
        `event_date` DATE NOT NULL,
        `event_time` TIME NOT NULL,
        `event_title` VARCHAR(255) NOT NULL,
        `event_desc` TEXT NOT NULL,
        `event_status` ENUM('NORMAL', 'URGENT') DEFAULT 'NORMAL'
    )";


    if ($connection->query($query) === TRUE) {
        // echo "<br> Table `$table_name` exists or has been created successfully."; // Pakiayos nalang din nito for debugging purposes lang naman to
    } else {
        echo "Error creating table: " . $connection->error;
    }
} else {
    echo "Session user_id is not set!";
    header("Location: LogIn.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planner</title>
    <link rel="icon" href="assets/Favicon.png" type="image/png">
    <link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>
    <link rel="stylesheet" href="styles/style-cd.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <script src="script/CalendarScript.js" defer></script>
</head>

<body>
    <nav class="up">
        <div class="logo">
            <a href="Dashboard.html">
                <img src="assets/Logo.svg" alt="Logo">
            </a>
            <a href="Dashboard.html">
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
            <br><br>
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
            <li><a href="#"><img src="assets/F.A.Q.svg" alt="dashboard">FAQ</a></li>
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

        <div class="content-container">
            <div class="greeting-container">
            <h1>Good Day, <?php echo htmlspecialchars($displayname); ?> :)</h1>
            </div>

            <div class="contents">

                <div class="Event-box">
                    <div class="Urgent-Box">
                        <h1>Urgent Matters</h1>
                        <div class="urgent-plans-container" id="urgent-plans-container">
                            <!-- Urgent events will be dynamically inserted here -->
                        </div>
                    </div>

                    <div class="bg-box">
                        <h1>Future Events</h1>
                        <div class="future-plans-content" id="future-plans-container">
                            <!-- Future events will be dynamically inserted here -->
                        </div>
                    </div>
                </div>

                <div class="planner-container">
                    <div class="first-wrapper">
                        <div class="wrapper">
                            <header>
                                <p class="current-date">October 2024</p>
                                <div class="icons">
                                    <span id="prev" class="material-symbols-rounded">chevron_left</span>
                                    <span id="next" class="material-symbols-rounded">chevron_right</span>
                                </div>
                            </header>
                            <div class="calendar">
                                <ul class="weeks">
                                    <li>Sun</li>
                                    <li>Mon</li>
                                    <li>Tue</li>
                                    <li>Wed</li>
                                    <li>Thu</li>
                                    <li>Fri</li>
                                    <li>Sat</li>
                                </ul>
                                <ul class="days"></ul>
                            </div>
                        </div>
                    </div>

                    <h1>Plans for <span id="selected-date-text"></span>:</h1>
                    <div class="current-plans-container" id="plans-container">
                        <!-- Plans will be dynamically inserted here -->
                    </div>

                    <!-- Event Form -->
                    <div class="event-form">
                        <h2>Add New Event</h2>
                        <form id="event-form" method="POST" action="">
                            <label for="event-title">Event Title:</label>
                            <input type="text" id="event-title" name="event-title" required>

                            <label for="event-desc">Event Description:</label>
                            <textarea id="event-desc" name="event-desc"
                                required="max-height: 10%; max-width: 10%;"></textarea>

                            <label for="event-time">Time:</label>
                            <input type="time" id="event-time" name="event-time" required>

                            <button type="submit">Add Event</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>