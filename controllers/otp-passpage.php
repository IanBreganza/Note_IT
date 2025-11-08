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

$sql = "SELECT email FROM user WHERE id = ?";
$stmt = $connection->prepare($sql);

if (!$stmt) {
    echo "Database error: " . $connection->error;
    exit();
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "Error: User not found.";
    exit();
}

$_SESSION['email'] = $user['email']; 

$otp = rand(100000, 999999);
$_SESSION['otp'] = $otp;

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
    $mail->Subject = 'Your OTP Code for Password Page';
    $mail->Body = "Your OTP code for accessing the password section is: <strong>$otp</strong>";

    if ($mail->send()) {
        echo "OTP sent successfully.";
    } else {
        echo "Error in sending OTP.";
    }

    header("Location: ../pw-pg.php");
    exit();
} catch (Exception $e) {
    echo "Mailer error: " . $mail->ErrorInfo;
}
