<?php 
    session_start();
    require '../config/connection.php';
    
    if (!isset($_SESSION['user_id'])) {
        // Redirect to login page if no user is logged in
        header("Location: LogIn.php");
        exit();
    }
    if (isset($_POST['save-binfo'])) {
        // Get user ID from session
        $user_id = $_SESSION['user_id'];
    
        $fName = $_POST['fName'];
        $lName = $_POST['lName'];
        $bDate = $_POST['bDate'];
        $sex = $_POST['sex'];

        $query = "UPDATE user SET firstname = ?, lastname = ?, birthday = ?, gender = ? WHERE id = ?";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('ssssi', $fName, $lName, $bDate, $sex, $user_id);
        if($stmt->execute()){
            $_SESSION['toast_message'] = "User information updated successfully!";
            $_SESSION['type'] = "success";
            header("Location: ../accountManager.php");
            exit();
        }
        $stmt->close();

    }
?>