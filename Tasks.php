<?php
session_start();
require 'config/connection.php';
if (isset($_SESSION['user_id'])) {
    // Retrieving the user's ID
    $user_id = $_SESSION['user_id'];

    // Fetching the user's display name
    $query = "SELECT displayname FROM user WHERE id = ? LIMIT 1";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    // Check if the user was found
    if ($user) {
        $displayname = $user['displayname'];
    } else {
        $displayname = "Guest";
    }

    // Fetching the user's tasks
    $query = "SELECT * FROM tasks WHERE userid = ? ORDER BY task_date ASC";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tasks = $result->fetch_all(MYSQLI_ASSOC);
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

} else {
    // Redirect to login page if no user is logged in
    header("Location: LogIn.php");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks</title>
    <link rel="icon" href="assets/Favicon.png" type="image/png">
    <link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>
    <link rel="stylesheet" href="styles/style_tasks.css">
    <link rel="stylesheet" href="styles/style_tasks_tablet.css">
    <link rel="stylesheet" href="styles/style_tasks_phone.css">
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
        <div class="content-container">
            <div class="greeting-container">
                <h1>Good Day, <?php echo htmlspecialchars($displayname); ?> :)</h1>
            </div>
            <div class="contents">
                <div class="search">
                    <form action="#">
                        <input type="text" id="searchInput" placeholder="Search....">
                    </form>
                </div>

                <div id="tasks-section" class="Tasks">
                    <h1>Tasks</h1>
                    <button id="createTaskButton">Add Task</button>
                </div>
                <br>
                <hr>
                <br>
                <div class="tasks" id = "tasksContainer">
                    <?php
                        // Group tasks by date
                        $tasksByDate = [];
                        foreach ($tasks as $task) {
                            $date = $task['task_date'];
                            if (!isset($tasksByDate[$date])) {
                                $tasksByDate[$date] = [];
                            }
                            $tasksByDate[$date][] = $task;
                        }
                    // Display tasks grouped by date
                    foreach ($tasksByDate as $date => $tasks): ?>
                    <h2>Due By: <?php echo htmlspecialchars($date); ?></h2>
                        <div class="task-date-section" id="taskwrap">
                            <?php foreach ($tasks as $task): ?>
                                <div class="task-container <?php echo $task['completed'] ? 'completed' : ''; ?>" id="task<?php echo $task['taskid']; ?>" data-task-id="<?php echo $task['taskid']; ?>" data-task-title="<?php echo htmlspecialchars($task['title']); ?>" data-task-content="<?php echo htmlspecialchars($task['content']); ?>" data-task-tag="<?php echo $task['TaskTag']; ?>" data-task-color="<?php echo $task['color']; ?>" data-task-date="<?php echo $task['task_date']; ?>" data-task-time="<?php echo $task['task_time']; ?>" data-task-status="<?php echo $task['completed']; ?>">
                                    <div class="task-title" style="background-color:<?php echo $task['color']; ?>">
                                        <h3><?php echo htmlspecialchars($task['title']); ?></h3>
                                        <img src="assets/trash-no-hover.svg" alt="delete" class="trashcan" data-task-id="<?php echo $task['taskid']; ?>">
                                    </div>
                                    <div class="task-content">
                                        <p><?php echo htmlspecialchars($task['content']); ?></p>
                                    </div>
                                    <hr>
                                    <div class="task-done">
                                        <label>
                                            <input type="checkbox" name="done" id="checkbox<?php echo $task['taskid']; ?>" class="task-checkbox" data-task-id="<?php echo $task['taskid']; ?>" <?php echo $task['completed'] ? 'checked' : ''; ?>>
                                        </label>
                                        <h3>Deadline by: <?php echo $task['task_time']; ?></h3>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div id="taskModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2 id="modalTitle">Create Task</h2> <br>
            <hr>
            <form id="createTaskForm" action="controllers/Tasks.php" method="POST">
                <input type="hidden" id="taskId" name="task_id">
                <input type="hidden" id="tagId" name="tag_id">
                <input type="hidden" id="userId" name="user_id" value="<?php echo $user_id; ?>">
                <label for="taskTitle">Title:</label>
                <input type="text" id="taskTitle" name="task_Title" required>
                <div class="tag-selection">
                    <label for="taskTags">Tag:</label>
                    <select id="taskTags" name="task_Tag" required style="width: 10%">
                    <?php foreach ($tags as $tag): ?>
                        <option value="<?php echo htmlspecialchars($tag['tag_name']); ?>" data-tag-id ="<?php echo htmlspecialchars($tag['tag_id'])?>"><?php echo htmlspecialchars($tag['tag_name']);?></option>
                    <?php endforeach; ?>
                    <option value="Other" id = "otherOption">Other</option>
                    </select>
                    <input type="text" id="otherTag" name="other_Tag" style="display:none;" placeholder="Enter other tag">
                </div>
                <div class="color-selection">
                    <label for="favcolor">Select your favorite color:</label>
                    <input type="color" id="favcolor" name="favcolor" value="#697565">
                </div>
                <label for="taskContent">Content:</label>
                <textarea id="taskContent" name="task_Content" required></textarea>
                <label for="taskDate">Deadline Date:</label>
                <input type="date" id="taskDate" name="task_Date" required>
                <label for="taskTime">Time:</label>
                <input type="time" id="taskTime" name="task_Time" required>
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
document.getElementById('taskTags').addEventListener('change', function() {
    const otherTagInput = document.getElementById('otherTag');
    if (this.value === 'Other') {
        otherTagInput.style.display = 'block';
        otherTagInput.required = true;
    } else {
        otherTagInput.style.display = 'none';
        otherTagInput.required = false;
    }

    var selectedOption = this.options[this.selectedIndex];
    var tagId = selectedOption.getAttribute('data-tag-id');
    if (selectedOption.value === 'Other') {
        document.getElementById('otherTag').style.display = 'block';
        document.getElementById('tagId').value = ''; // Clear tagId for new tag
    } else {
        document.getElementById('otherTag').style.display = 'none';
        document.getElementById('tagId').value = tagId;
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const tasksContainer = document.getElementById('tasksContainer'); 
    const modal = document.getElementById("taskModal");
    const otherOption = document.getElementById("otherOption");
    const deleteModal = document.getElementById('deleteModal');
    const deleteModalClose = document.getElementById('deleteModalClose');
    const confirmDelete = document.getElementById('confirmDelete');
    const cancelDelete = document.getElementById('cancelDelete');
    const closeModal = document.getElementById("closeModal");
    const taskTags = document.getElementById('taskTags');
    const favcolor = document.getElementById('favcolor');
    const userId = document.getElementById('userId').value;
    const allowNotifications = <?php echo json_encode($allowNotifications); ?>;
    let taskIdToDelete = null;
    let taskContainerToDelete = null;


    if (allowNotifications) {
        setInterval(checkDeadlines, 5000); // Checking every 5 seconds
    }

    taskTags.addEventListener('change', function() {
        const selectedTag = taskTags.value;

        if (selectedTag !== 'Other') {
            // Fetch the color for the selected tag
            fetch('controllers/fetch_tag_color.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `tag_name=${encodeURIComponent(selectedTag)}&user_id=${encodeURIComponent(userId)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.tag_color) {
                    favcolor.value = data.tag_color;
                }
            })
            .catch(error => console.error('Error fetching tag color:', error));
        } else {
            // Show the input for entering a new tag
            document.getElementById('otherTag').style.display = 'block';
        }
    });
    
    // Open the "Create Task" modal
    document.getElementById("createTaskButton").onclick = function() {
        otherOption.style.display = 'block';
        openTaskModal("Create Task");
    };

    function openTaskModal(title, taskId = "", taskTitle = "", taskContent = "", taskTag="",taskColor="", taskDate="", taskTime="") {
        document.getElementById("modalTitle").innerText = title;
        document.getElementById("taskId").value = taskId || ""; // Task ID is only set for editing
        document.getElementById("taskTitle").value = taskTitle || "";
        document.getElementById("taskContent").value = taskContent || "";
        document.getElementById("taskTags").value = taskTag || ""; 
        document.getElementById("favcolor").value = taskColor || ""; 
        document.getElementById("taskDate").value = taskDate || "";
        document.getElementById("taskTime").value = taskTime || "";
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

    // Listen for checkbox changes, delete clicks, and container clicks in a delegated way
    tasksContainer.addEventListener('click', function(event) {
        const target = event.target;
        const taskContainer = target.closest('.task-container');
        const taskId = taskContainer?.dataset.taskId;

        // Toggle complete status
        if (target.classList.contains('task-checkbox')) {
            toggleTaskCompletion(taskId, target.checked);
        }

        // Open edit modal if clicking on task container but not checkbox or delete
        if (taskContainer && !target.classList.contains('task-checkbox') && !target.classList.contains('trashcan')) {
            const taskTitle = taskContainer.dataset.taskTitle;
            const taskContent = taskContainer.dataset.taskContent;
            const taskTag = taskContainer.dataset.taskTag; // Get task tag
            const taskColor = taskContainer.dataset.taskColor; // Get task color
            const taskDate = taskContainer.dataset.taskDate; // Get task date
            const taskTime = taskContainer.dataset.taskTime; // Get task time
            otherOption.style.display = 'none';
            openTaskModal("Edit Task", taskId, taskTitle, taskContent, taskTag, taskColor, taskDate, taskTime);
        }

        // Open delete modal
        if (target.classList.contains('trashcan')) {
            taskIdToDelete = taskId;
            taskContainerToDelete = taskContainer;
            deleteModal.style.display = "block";
        }
    });

    // Confirm deletion
    confirmDelete.onclick = function() {
        if (taskIdToDelete && taskContainerToDelete) deleteTask(taskIdToDelete);
    };

    function toggleTaskCompletion(taskId, completed) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'controllers/update_task_status.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                const taskContainer = document.getElementById('task' + taskId);
                if (completed) {
                    taskContainer.classList.add('completed');
                    showToast('success', "Task completed!");
                    notifiedTasks[taskId] = 'completed'; // Reset notification tracking if task is manually marked as complete
                } else {
                    taskContainer.classList.remove('completed');
                    showToast('success', "Task updated!");
                    notifiedTasks[taskId] = ''; // Reset notification tracking if task is manually marked as complete
                }
            location.reload();
            }
        };
        xhr.send('task_id=' + taskId + '&completed=' + (completed ? 1 : 0));
    }

    function deleteTask(taskId) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'controllers/delete_task.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                taskContainerToDelete.remove();
                showToast('success', "Task deleted successfully!");
                deleteModal.style.display = "none";
            }
        };
        xhr.send('task_id=' + taskId);
    }

    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function() {
        const searchTerm = this.value;
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'controllers/searchTasks.php?search=' + encodeURIComponent(searchTerm), true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                tasksContainer.innerHTML = xhr.responseText;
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