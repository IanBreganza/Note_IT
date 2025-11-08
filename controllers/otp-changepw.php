<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

session_start();
require '../config/connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "Error: User is not logged in. No user_id found in session.";
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * from user where id=?";
$stmt = $connection->prepare($query);
$stmt->bind_param('i',$_SESSION['user_id']);
$stmt->execute();
$result=$stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$oldpass = $_POST['old_password'];
if($oldpass == $user['pass']){
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['password'] = $_POST['password'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'officialnoteit@gmail.com'; 
        $mail->Password = 'vomtixtseybogmtk'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;


        $mail->setFrom('officialnoteit@gmail.com', 'HatdogNoteIt');
        $mail->addAddress($_SESSION['email']); 
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code for Password Change';
        $mail->Body = "Your OTP code for changing your password section is: <strong>$otp</strong>";

        if ($mail->send()) {
            echo "<script>
                alert('OTP sent successfully');
                setTimeout(function() {
                    window.location.href = '../accountsManager.php';
                }, 2000); // Redirect after 2 seconds
            </script>";
        } else {
            echo "<script>
                alert('OTP Error');
                setTimeout(function() {
                    window.location.href = '../accountsManager.php';
                }, 2000); // Redirect after 2 seconds
            </script>";
        }
        
        header("Location: ../changepw-otp.php");
        exit();
    } catch (Exception $e) {
        echo "Mailer error: " . $mail->ErrorInfo;
    }
} else{
    $_SESSION['type'] = "error";
    $_SESSION['error_message']="Old Password not match";
    header('Location: ../accountManager.php');
}