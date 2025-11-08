<?php 
    require '../config/connection.php';

    //starting session
    session_start();

    //check if naclick na submit button
    if(isset($_POST['login-form'])){
        $email = $_POST['email'];
        $pass = md5($_POST['password']);

        //checking if nasa database yung email
        $authenticate = "SELECT * FROM user where email =? Limit 1";

        $stmt = $connection->prepare($authenticate);
        $stmt->bind_param('s',$email);
        $stmt->execute();
        $result=$stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        //redirect sa homepage kapag goods
        if($pass == $user['pass']){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['displayname'] = $user['displayname'];
            header("location:../Dashboard.php?id=".$user['id']); 
            exit();
        }

        //Error kapag wala yung email or password sa db 
        else{
            $_SESSION['error'] = "Invalid username or password";
            header("location: ../LogIn.php"); 
            exit();
        }
    }
?>