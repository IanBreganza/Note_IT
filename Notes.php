<?php
    session_start();
    require 'config/connection.php';
    if (!isset($_SESSION['user_id'])) {
        // Redirect to login page if no user is logged in
        header("Location: LogIn.php");
        exit();
    }

    // Retrieve the user's information
    $user_id = $_SESSION['user_id'];
    $displayname = $_SESSION['displayname'] ?? 'Guest';

    // Fetching the user's notes
    $query = "SELECT * FROM notes WHERE user_id = ? ORDER BY created_at ASC";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $notes = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Fetching the tags
    $query = "SELECT * FROM tags WHERE user_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tags = $result->fetch_all(MYSQLI_ASSOC);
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
<title>Notes</title>
<link rel="icon" href="assets/Favicon.png" type="image/png">
<link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>
<link rel="stylesheet" href="styles/notes.css">
<link rel="stylesheet" href="styles/style_notes_Tablet.css">
<link rel="stylesheet" href="styles/style_notes_Phone.css">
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
        <div class="content-container">
            <div class="greeting-container">
                <h1>Good Day, <?php echo htmlspecialchars($displayname); ?> :)</h1>
            </div>
            <div class="contents">
                <div class="search">
                    <input type="text" id="searchInput" placeholder="Search....">
                    
                </div>

                <div id="tasks-section" class="Tasks">
                    <h1>Notes</h1>
                    <button id = "createTaskButton">Add Note</button>
                </div>

                <div class="tasks" id = "tasksContainer">
                    <?php foreach ($notes as $note): ?>
                        <div class="task-container <?php echo $note['completed'] ? 'completed' : ''; ?>" id="task<?php echo $note['note_id']; ?>" data-task-id="<?php echo $note['note_id']; ?>" data-task-title="<?php echo htmlspecialchars($note['NoteTitle']); ?>" data-task-content="<?php echo htmlspecialchars($note['content']); ?>" data-task-tag="<?php echo htmlspecialchars($note['NoteTag']); ?>"
                        data-task-color="<?php echo htmlspecialchars($note['color']); ?>">
                            <div class="task-title" style="background-color:<?php echo $note['color'];?>">
                                <h3><?php echo htmlspecialchars($note['NoteTitle']); ?></h3>
                                <img src="assets/trash-no-hover.svg" alt="delete" class="trashcan" data-task-id="<?php echo $note['note_id']; ?>">
                            </div>
                            <div class="task-content">
                                <p><?php echo htmlspecialchars($note['content']); ?></p>
                            </div>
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
            <h2 id="modalTitle">Create Note</h2> <br>
            <hr>
            <form id="createTaskForm" action="controllers/Notes.php" method="POST">
                <input type="hidden" id="taskId" name="note_id">
                <input type="hidden" id="tagId" name="tag_id">
                <input type="hidden" id="userId" name="user_id" value="<?php echo $user_id; ?>">
                <label for="taskTitle">Title:</label>
                <input type="text" id="taskTitle" name="note_Title" required>
                <div class="tag-selection">
                    <label for="taskTags">Tag:</label>
                    <select id="taskTags" name="note_Tag" required style="width: 10%">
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
                <textarea id="taskContent" name="note_Content" required></textarea>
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
    let taskIdToDelete = null;
    let taskContainerToDelete = null;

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
        openTaskModal("Create Note");
    };

    function openTaskModal(title, taskId = "", taskTitle = "", taskContent = "",taskTag="",taskColor="") {
        document.getElementById("modalTitle").innerText = title;
        document.getElementById("taskId").value = taskId || ""; // Task ID is only set for editing
        document.getElementById("taskTitle").value = taskTitle || "";
        document.getElementById("taskContent").value = taskContent || "";
        document.getElementById("taskTags").value = taskTags || "";
        document.getElementById("taskTags").value = taskTag || ""; // Set task tag
        document.getElementById("favcolor").value = taskColor || ""; // Set task color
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
            otherOption.style.display = 'none';
            openTaskModal("Edit Note", taskId, taskTitle, taskContent,taskTag,taskColor);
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
        xhr.open('POST', 'controllers/update_note_status.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                const taskContainer = document.getElementById('task' + taskId);
                if (completed) {
                    taskContainer.classList.add('completed');
                    showToast('success', "Note completed!");
                } else {
                    taskContainer.classList.remove('completed');
                    showToast('success', "Note updated!");
                }
            }
        };
        xhr.send('note_id=' + taskId + '&completed=' + (completed ? 1 : 0));
    }

    function deleteTask(taskId) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'controllers/delete_note.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                taskContainerToDelete.remove();
                showToast('success', "Note deleted successfully!");
                deleteModal.style.display = "none";
            }
        };
        xhr.send('note_id=' + taskId);
    }

    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function() {
        const searchTerm = this.value;
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'controllers/searchNotes.php?search=' + encodeURIComponent(searchTerm), true);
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