<?php
session_start();
require 'config/connection.php';
if (isset($_SESSION['user_id'])) {
    // Retrieving the user's ID
    $user_id = $_SESSION['user_id'];
    $displayname = $_SESSION['displayname'];

} else {
    // Redirect to login page if no user is logged in
    header("Location: LogIn.php");
    exit();
}
// Fetch user's notes
$query_notes = "SELECT * FROM notes WHERE user_id = ? ORDER BY created_at ASC";
$stmt = $connection->prepare($query_notes);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result_notes = $stmt->get_result();
$notes = $result_notes->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch user's tasks
$query_tasks = "SELECT * FROM tasks WHERE userid = ? ORDER BY task_date ASC";
$stmt = $connection->prepare($query_tasks);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result_tasks = $stmt->get_result();
$tasks = $result_tasks->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetching the tags
$query = "SELECT * FROM tags WHERE user_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$tags = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetching the user's notification settings
$query = "SELECT notifications FROM user WHERE id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$settings = $result->fetch_assoc();
$allowNotifications = $settings['notifications'];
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
    <title>Dashboard</title>
    <link rel="icon" href="assets/Favicon.png" type="image/png">
    <link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/style_Tablet.css">
    <link rel="stylesheet" href="styles/style_Phone.css">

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

    <!-- Navigation Bar  -->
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
                <div class="search">
                    <form action="#">
                        <input type="text" id="searchInput" placeholder="Search....">
                    </form>
                    <button type="submit" id="removeTag">Remove Tag</button>
                </div>
                <div class="Title">
                    <h1>Notes</h1>
                </div>
                <div class="notes">
                    <?php foreach ($notes as $note): ?>
                        <div class="task-container" data-tag-id="<?php echo $note['TagID']; ?>">
                            <div class="task-title" style="background-color:<?php echo $note['color'];?>" >
                                <h3><?php echo htmlspecialchars($note['NoteTitle']); ?></h3>
                            </div>
                            <div class="task-content">
                                <p><?php echo htmlspecialchars($note['content']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="Title">
                    <h1>Tasks</h1>
                </div>
                <div class="tasks">
                    <?php foreach ($tasks as $task): ?>
                        <div class="task-container <?php echo $task['completed'] ? 'completed' : ''; ?>" id="task<?php echo $task['taskid']; ?>" data-task-id="<?php echo $task['taskid']; ?>" data-task-title="<?php echo htmlspecialchars($task['title']); ?>" data-task-content="<?php echo htmlspecialchars($task['content']); ?>" data-task-tag="<?php echo $task['TaskTag']; ?>" data-task-color="<?php echo $task['color']; ?>" data-task-date="<?php echo $task['task_date']; ?>" data-task-time="<?php echo $task['task_time']; ?>" data-task-status="<?php echo $task['completed']; ?>" data-tag-id="<?php echo $task['tagid']; ?>">
                            <div class="task-title" style="background-color:<?php echo $task['color'];?>">
                                <h3><?php echo htmlspecialchars($task['title']); ?></h3>
                            </div>
                            <div class="task-content">
                                <p><?php echo htmlspecialchars($task['content']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div id="deleteTagModal" class="modal">
        <div class="delete-modal-content">
            <span class="close" id="deleteTagModalClose">&times;</span>
            <div class="delete-modal-title">
                <h2 id="modalTitle">Delete Tag</h2> <br>
            </div>
            <hr>
            <br>
            <div class="delete-modal-body">
                <label for="tagSelect">Select Tag to Delete:</label>
                <select id="tagSelect" name="tag_id">
                    <?php foreach ($tags as $tag): ?>
                        <option value="<?php echo htmlspecialchars($tag['tag_id']); ?>"><?php echo htmlspecialchars($tag['tag_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="delete-modal-buttons">
                <button id="confirmDelete">Yes</button>
                <button id="cancelDelete">No</button>
            </div>
        </div>
    </div>
</body>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const allowNotifications = <?php echo json_encode($allowNotifications); ?>;
    const deleteTagModal = document.getElementById('deleteTagModal');
    const deleteTagModalClose = document.getElementById('deleteTagModalClose');
    const confirmTagDelete = document.getElementById('confirmDelete');
    const cancelTagDelete = document.getElementById('cancelDelete');
    const tagSelect = document.getElementById('tagSelect');

    if (allowNotifications) {
        setInterval(checkDeadlines, 5000); // Check every 5 seconds
    }

    function showToast(type, message) {
        const toast = document.getElementById("toast-" + type);
        toast.querySelector('#toast-' + type + '-message').textContent = message;
        toast.classList.add("show");
        setTimeout(() => {
            toast.classList.remove("show");
        }, 3000);
    }

    let notifiedTasks = {};

    function checkDeadlines() {
        const tasks = document.querySelectorAll('.task-container');
        const now = new Date();
        console.log("Checking deadlines..." + now); // Debug

        tasks.forEach(task => {
            const taskDateStr = task.dataset.taskDate + ' ' + task.dataset.taskTime;
            const taskDate = new Date(taskDateStr);
            const timeDiff = (taskDate - now) / (1000 * 60); // Difference in minutes
            const taskId = task.dataset.taskId;
            const completed = task.dataset.taskStatus === '1';
            // console.log("Task:", task.dataset.taskTitle, "Time diff:", timeDiff, "Completed:", completed); // Debug
            

            if (timeDiff <= 5 && timeDiff > 0) {
            if (!notifiedTasks[taskId] || notifiedTasks[taskId] !== Math.floor(timeDiff)) {
                showToast('error', `Task "${task.dataset.taskTitle}" is due in ${Math.floor(timeDiff)} minutes!`);
                notifiedTasks[taskId] = Math.floor(timeDiff);
            }
            } else if (timeDiff <= 0) {
                if (!completed) {
                    if (notifiedTasks[taskId] !== 'completed') {
                        if (!notifiedTasks[taskId] || notifiedTasks[taskId] !== 'overdue' ) {
                            showToast('error', `Task "${task.dataset.taskTitle}" is now overdue!`);
                            task.style.backgroundColor = 'red';
                            notifiedTasks[taskId] = 'overdue';
                        }
                    }
                }
            } else {
                delete notifiedTasks[taskId]; // Reset notification tracking if task is not within the 5-minute window
            }
            console.log("Notified tasks:", notifiedTasks); // Debug
            console.log("Task:", task.dataset.taskTitle, "Time diff:", timeDiff, "Completed:", completed); // Debug
        });
    }

    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function() {
        const searchTerm = this.value;
        searchContent(searchTerm);
    });

    function searchContent(searchTerm) {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'controllers/searchDashboard.php?search=' + encodeURIComponent(searchTerm), true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                displayResults(response.notes, response.tasks);
            }
        };
        xhr.send();
    }

    function displayResults(notes, tasks) {
        const notesContainer = document.querySelector('.notes');
        const tasksContainer = document.querySelector('.tasks');

        notesContainer.innerHTML = '';
        tasksContainer.innerHTML = '';

        notes.forEach(note => {
            const noteElement = document.createElement('div');
            noteElement.classList.add('task-container');
            noteElement.innerHTML = `
                <div class="task-title" style="background-color:${note.color}">
                    <h3>${note.NoteTitle}</h3>
                </div>
                <div class="task-content">
                    <p>${note.content}</p>
                </div>
            `;
            notesContainer.appendChild(noteElement);
        });

        tasks.forEach(task => {
            const taskElement = document.createElement('div');
            taskElement.classList.add('task-container');
            if (task.completed) {
                taskElement.classList.add('completed');
            }
            taskElement.setAttribute('id', 'task' + task.taskid);
            taskElement.setAttribute('data-task-id', task.taskid);
            taskElement.setAttribute('data-task-title', task.title);
            taskElement.setAttribute('data-task-content', task.content);
            taskElement.setAttribute('data-task-tag', task.TaskTag);
            taskElement.setAttribute('data-task-color', task.color);
            taskElement.setAttribute('data-task-date', task.task_date);
            taskElement.setAttribute('data-task-time', task.task_time);
            taskElement.setAttribute('data-task-status', task.completed);
            taskElement.innerHTML = `
                <div class="task-title" style="background-color:${task.color}">
                    <h3>${task.title}</h3>
                </div>
                <div class="task-content">
                    <p>${task.content}</p>
                </div>
            `;
            tasksContainer.appendChild(taskElement);
        });
        console.log('Search results displayed' + notes + tasks); // Debug
    }

    // Open the "Delete Tag" modal
    document.getElementById("removeTag").onclick = function() {
        deleteTagModal.style.display = "block";
    };

    // Close modals
    deleteTagModalClose.onclick = cancelTagDelete.onclick = function() {
        deleteTagModal.style.display = "none";
    };
    window.onclick = function(event) {
        if (event.target == deleteTagModal) deleteTagModal.style.display = "none";
    };

    // Confirm tag deletion
    confirmTagDelete.onclick = function() {
        const tagId = tagSelect.value;
        deleteTag(tagId);
    };

    function deleteTag(tagId) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'controllers/delete_tag.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    showToast('success', "Tag deleted successfully!");
                    deleteTagModal.style.display = "none";
                    // Optionally, remove the deleted tag from the dropdown
                    const optionToRemove = tagSelect.querySelector(`option[value="${tagId}"]`);
                    if (optionToRemove) {
                        optionToRemove.remove();
                    }
                    setTimeout(() => {
                        window.location.reload();
                    }, 3050);
                } else {
                    showToast('error', "Failed to delete tag: ");
                }
            }
        };
        xhr.send('tag_id=' + tagId);
    }
});


</script>
</html>