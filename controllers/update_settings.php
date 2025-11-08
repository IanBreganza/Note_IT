<?php
    require '../config/connection.php';

    $user_id = $_POST['user_id'];
    $allow_notifications = $_POST['allow_notifications'];

    $query = "UPDATE user SET notifications = ? WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('ii', $allow_notifications, $user_id);
    $stmt->execute();
    $stmt->close();
?>