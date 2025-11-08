<?php 
date_default_timezone_set('Asia/Manila');

session_start();
require '../config/connection.php';  

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $table_name = "user_" . $user_id . "_events_table"; 

    if (isset($_POST['event_id']) && isset($_POST['new_status'])) {
        $event_id = $_POST['event_id'];
        $new_status = $_POST['new_status'];

        $stmt = $connection->prepare("UPDATE `$table_name` SET event_status = ? WHERE event_id = ?");
        $stmt->bind_param("si", $new_status, $event_id);
        $stmt->execute();


        if ($stmt->affected_rows > 0) {
            $_SESSION['message'] = "Event updated successfully.";
        } else {
            $_SESSION['message'] = "No event found with that ID or status already set.";
        }

        $stmt->close();
    } else {

        $_SESSION['message'] = "Invalid request.";
    }
} else {
    $_SESSION['message'] = "User not logged in.";
}

$connection->close();

header("Location:../Planner.php");
exit();
?>
