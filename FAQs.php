<?php
    session_start();
    if(!isset($_SESSION['user_id'])){
        header("Location: LogIn.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs</title>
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
        <div class="faq-content-container">
            <div class="faq-contents">
                <div id="faqs-section" class="faqs">
                    <h1>FAQs</h1>
                </div>
                <div id="faqs-section" class="faqs-sections">
                    <h1>About Dashboard</h1>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-dashboard-searchbar')">   
                    <div class="faqs-title">
                        <h3>How does the search bar function?</h3>
                    </div>
                    <p class="faqs-dashboard-searchbar">The search bar allows users to search for notes using specific keywords or tags that they have inserted while creating notes. It includes a filtering option so that notes can be found easily</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-dashboard-dashboard')">   
                    <div class="faqs-title">
                        <h3>What can I see on the Dashboard?</h3>
                    </div>
                    <p class="faqs-dashboard-dashboard">You can view a preview of your notes and tasks on the Dashboard. These previews provide a quick overview of the content, allowing you to easily edit or delete notes directly from the preview screen.</p>
                </div>
                <div id="faqs-section" class="faqs-sections">
                    <h1>About Notes</h1>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-notes-newnote')">   
                    <div class="faqs-title">
                        <h3>How do I create a new note?</h3>
                    </div>
                    <p class="faqs-notes-newnote">To create a new note, click the “Add Note” button located in the upper-right corner of the Notes section. This will open a blank note editor where you can type and format your content and assign tags for easier access with the search bar.</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-notes-delete')">   
                    <div class="faqs-title">
                        <h3>How do I edit or delete a note?</h3>
                    </div>
                    <p class="faqs-notes-delete">Each note in the Notes section displays “Edit” and “Delete” options below its preview. Clicking “Edit” will allow you to make changes, while clicking “Delete” permanently removes the note from the system</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-notes-limit')">   
                    <div class="faqs-title">
                        <h3>How many notes can I create?</h3>
                    </div>
                    <p class="faqs-notes-limit">There is no limit to the number of notes you can create.</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-notes-tags')">   
                    <div class="faqs-title">
                        <h3>Can I add multiple tags to a note?</h3>
                    </div>
                    <p class="faqs-notes-tags">No, you can only assign one tag per note.</p>
                </div>
                <div id="faqs-section" class="faqs-sections">
                    <h1>About Tasks</h1>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-tasks-create')">   
                    <div class="faqs-title">
                        <h3>How do I create a task item?</h3>
                    </div>
                    <p class="faqs-tasks-create">To create a task item, click the “Add Task” button in the task section's upper-right corner. This will open a blank note editor where you can type and format your content and assign tags with the search bar for easier access.</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-tasks-delete')">   
                    <div class="faqs-title">
                        <h3>How do I edit or delete a task item?</h3>
                    </div>
                    <p class="faqs-tasks-delete">Each task item in the Task section displays “Edit” and “Delete” options below its preview. Clicking “Edit” will allow you to make changes, while clicking “Delete” permanently removes the task from the system.</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-tasks-complete')">   
                    <div class="faqs-title">
                        <h3>How do I mark a task item as complete?</h3>
                    </div>
                    <p class="faqs-tasks-complete">To mark a task item as complete, simply check the box next to the task item title. Once marked, the task will be grayed out to indicate its completion but will remain visible until you decide to delete it</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-tasks-restore')">   
                    <div class="faqs-title">
                        <h3>Can I restore a completed task item?</h3>
                    </div>
                    <p class="faqs-tasks-restore">You can unmark a task item by simply unchecking the box next to the task item title and it will be restored to its active state without being grayed out</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-tasks-deletecomplete')">   
                    <div class="faqs-title">
                        <h3>Can I delete a completed task item?</h3>
                    </div>
                    <p class="faqs-tasks-deletecomplete">Yes, you can delete a completed task item by clicking the “Delete” option under the task preview</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-tasks-limit')">   
                    <div class="faqs-title">
                        <h3>How many task items can I create?</h3>
                    </div>
                    <p class="faqs-tasks-limit">There is no limit to the number of tasks you can create.</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-tasks-multipletags')">   
                    <div class="faqs-title">
                        <h3>Can I add multiple tags to a task item?</h3>
                    </div>
                    <p class="faqs-tasks-multipletags">No, you can only assign one tag per task.</p>
                </div>
                <div id="faqs-section" class="faqs-sections">
                    <h1>About Planner</h1>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-planner-event')">   
                    <div class="faqs-title">
                        <h3>How do you add an event?</h3>
                    </div>
                    <p class="faqs-planner-event">Locate the calendar on the right side of the planner section. Click on a desired date to select it and after selecting a specific date, scroll down to find the “Add New Event” section. In this section, you may fill the details for the event you want to add. You may enter a name for the event, an event description, and set a time. After editing the details, you click the “Add Event” button. </p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-planner-important')">   
                    <div class="faqs-title">
                        <h3>Is there a way to see important events first?</h3>
                    </div>
                    <p class="faqs-planner-important">You may mark a specific event by clicking on the date where the specific event is set and then clicking on “Mark as Urgent”. Once done, the marked event will appear on the “Urgent Matters” section</p>
                </div>
                <div id="faqs-section" class="faqs-sections">
                    <h1>About Passwords</h1>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-passwords-create')">   
                    <div class="faqs-title">
                        <h3>How do I create a password item?</h3>
                    </div>
                    <p class="faqs-passwords-create">To create a password item, click the “Add Password” button located in the upper-right corner of the Password section. This will open a blank note editor where you can type and format your content.</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-passwords-delete')">   
                    <div class="faqs-title">
                        <h3>How do I edit or delete a password item?</h3>
                    </div>
                    <p class="faqs-passwords-delete">Each password item in the Password section displays “Edit” and “Delete” options below its preview. Clicking “Edit” will allow you to make changes, while clicking “Delete” permanently removes the password item from the system.</p>
                </div>
                <div class="faqs-sections-boxes" onclick="toggleAboutText('.faqs-passwords-hide')">   
                    <div class="faqs-title">
                        <h3>How do I hide a password item? </h3>
                    </div>
                    <p class="faqs-passwords-hide">To hide a password item, simply click the “Hide” option. Once clicked, the password item will be blurred out until you decide to unhide it by clicking the option again. Blurred password items will remain visible on the list</p>
                </div>
            </div>
        </div>
    </div>  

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
    </script>
</body>
</html>