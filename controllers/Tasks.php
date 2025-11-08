<?php
    session_start();
    require '../config/connection.php';

    // Check if the form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve the user ID from the session
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    } else {
        // Redirect to login page if no user is logged in
        header("Location: ../login.php");
        exit();
    }

    // Fetch the task details
    $taskId = $_POST['task_id'];
    $tagID = $_POST['tag_id'];
    $taskTitle = $_POST['task_Title'];
    $taskContent = $_POST['task_Content'];
    $taskTag = $_POST['task_Tag'];
    $color = $_POST['favcolor'];
    $taskDate = $_POST['task_Date'];
    $taskTime = $_POST['task_Time'];

    // Check if the tag is "Other" and use the custom tag if provided
    if ($taskTag === 'Other' && !empty($_POST['other_Tag'])) {
        $taskTag = $_POST['other_Tag'];
    }

    // Check if the tag already exists in the database
    $query = "SELECT tag_id, tag_color FROM tags WHERE tag_name = ? AND user_id = ? LIMIT 1";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('si', $taskTag, $user_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // If the tag exists, fetch the existing color
        $stmt->bind_result($tagID, $existingColor);
        $stmt->fetch();

        // Here you can decide if you want to change the color
        // For example, if the new color is different from the existing one:
        if ($existingColor !== $color) {
            // Update the color in the notes table
            $updateColorQuery = "UPDATE tags SET tag_color = ? WHERE tag_name = ? AND user_id = ?";
            $updateStmt = $connection->prepare($updateColorQuery);
            $updateStmt->bind_param('ssi', $color, $taskTag, $user_id);
            $updateStmt->execute();
            $updateStmt->close();
        }
    } else {
        // If the tag does not exist, add it to the tags table
        $addTagQuery = "INSERT INTO tags (tag_name, tag_color, user_id) VALUES (?, ?, ?)";
        $addTagStmt = $connection->prepare($addTagQuery);
        $addTagStmt->bind_param('ssi', $taskTag, $color, $user_id);
        $addTagStmt->execute();
        $tagID = $addTagStmt->insert_id;
        $addTagStmt->close();
    }

    $stmt->close();

    if (empty($taskId)) {
        // Add a new task
        $query = "INSERT INTO tasks (userid, tagid, title, content, TaskTag, color, task_date, task_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('iissssss', $user_id, $tagID, $taskTitle, $taskContent, $taskTag, $color, $taskDate, $taskTime);

        //Checking if other containers in tasks has the same tag
        $query3 = "SELECT tagid FROM tasks WHERE tagid = ? AND userid = ?";
        $stmt3 = $connection->prepare($query3);
        $stmt3->bind_param('ii', $tagID, $user_id);
        $stmt3->execute();
        $stmt3->store_result();

        if ($stmt3->num_rows != 0) {
            // If the tag exists, update the color of other containers
            $updateColorQuery = "UPDATE tasks SET color = ? WHERE tagid = ? AND userid = ?";
            $updateStmt = $connection->prepare($updateColorQuery);
            $updateStmt->bind_param('sii', $color, $tagID, $user_id);
            $updateStmt->execute();
            $updateStmt->close();
        }
        $stmt3->close();

        //Checking if other containers in notes has the same tag
        $query4 = "SELECT TagID FROM notes WHERE TagID = ? AND user_id = ?";
        $stmt4 = $connection->prepare($query4);
        $stmt4->bind_param('ii', $tagID, $user_id);
        $stmt4->execute();
        $stmt4->store_result();

        if ($stmt4->num_rows != 0) {
            // If the tag exists, update the color of other containers
            $updateColorQuery = "UPDATE notes SET color = ? WHERE TagID = ? AND user_id = ?";
            $updateStmt = $connection->prepare($updateColorQuery);
            $updateStmt->bind_param('sii', $color, $tagID, $user_id);
            $updateStmt->execute();
            $updateStmt->close();
        }
        $stmt4->close();
        
        $_SESSION['toast_message'] = "Task added successfully!";
        $_SESSION['type'] = "success";
    } else {
        // Update an existing task
        $query = "UPDATE tasks SET title = ?, content = ?, TaskTag = ?, color = ?, tagid = ?, task_date = ?, task_time = ? WHERE taskid = ? AND userid = ?";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('ssssissii', $taskTitle, $taskContent, $taskTag, $color, $tagID, $taskDate, $taskTime, $taskId, $user_id);

        // Update an existing tag
        $query2 = "UPDATE tags SET tag_name = ?, tag_color = ? WHERE tag_id = ? AND user_id = ?";
        $stmt2 = $connection->prepare($query2);
        $stmt2->bind_param('ssii', $taskTag, $color, $tagId, $user_id);
        $stmt2->execute();
        $stmt2->close();

        //Checking if other containers in tasks has the same tag
        $query3 = "SELECT tagid FROM tasks WHERE tagid = ? AND userid = ?";
        $stmt3 = $connection->prepare($query3);
        $stmt3->bind_param('ii', $tagID, $user_id);
        $stmt3->execute();
        $stmt3->store_result();

        if ($stmt3->num_rows != 0) {
            // If the tag exists, update the color of other containers
            $updateColorQuery = "UPDATE tasks SET color = ? WHERE tagid = ? AND userid = ?";
            $updateStmt = $connection->prepare($updateColorQuery);
            $updateStmt->bind_param('sii', $color, $tagID, $user_id);
            $updateStmt->execute();
            $updateStmt->close();
        }
        $stmt3->close();

        //Checking if other containers in notes has the same tag
        $query4 = "SELECT TagID FROM notes WHERE TagID = ? AND user_id = ?";
        $stmt4 = $connection->prepare($query4);
        $stmt4->bind_param('ii', $tagID, $user_id);
        $stmt4->execute();
        $stmt4->store_result();

        if ($stmt4->num_rows != 0) {
            // If the tag exists, update the color of other containers
            $updateColorQuery = "UPDATE notes SET color = ? WHERE TagID = ? AND user_id = ?";
            $updateStmt = $connection->prepare($updateColorQuery);
            $updateStmt->bind_param('sii', $color, $tagID, $user_id);
            $updateStmt->execute();
            $updateStmt->close();
        }
        $stmt4->close();

        $_SESSION['toast_message'] = "Task updated successfully!";
        $_SESSION['type'] = "success";
    }

    if (!$stmt->execute()) {
        $_SESSION['toast_message'] = "Error executing query: " . $stmt->error;
        $_SESSION['type'] = "error";
    } 

    $stmt->close();

    // Redirect back to the tasks page
    header("Location: ../Tasks.php?id=$user_id");
    exit();
}
?>