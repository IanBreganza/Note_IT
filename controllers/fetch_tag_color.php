<?php
require '../config/connection.php';

if (isset($_POST['tag_name']) && isset($_POST['user_id'])) {
    $tagName = $_POST['tag_name'];
    $userId = $_POST['user_id'];

    $query = "SELECT tag_color FROM tags WHERE tag_name = ? AND user_id = ? LIMIT 1";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('si', $tagName, $userId);
    $stmt->execute();
    $stmt->bind_result($tagColor);
    $stmt->fetch();
    $stmt->close();

    echo json_encode(['tag_color' => $tagColor]);
}
?>