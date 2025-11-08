<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require '../PHPMailer/src/Exception.php';
    require '../PHPMailer/src/PHPMailer.php';
    require '../PHPMailer/src/SMTP.php';

    session_start();
    require '../config/connection.php';  
    if(isset($_POST['submit-application'])) {
        $displayname = $_POST['user'];
        $email = $_POST['email'];
        $pass = $_POST['password'];

        $query = "SELECT * FROM user WHERE email = ?";
        $stmt = $connection->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $_SESSION['error_message'] = "Email is already registered";
            $_SESSION['type']="error";
            header('Location: ../signUp 1.php');
            exit();
        } else {
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;  
        $_SESSION['email'] = $email;
        $_SESSION['user'] = $displayname;
        $_SESSION['password'] = $pass;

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
            $mail->addAddress($email);  
            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code';
            $mail->Body    = "Your OTP code is: <strong>$otp</strong>";

            $mail->send();
            echo "OTP sent successfully.";

            header("Location:../VerifyEmail.php");
            exit();
        } catch (Exception $e) {
            echo "Error in sending OTP: {$mail->ErrorInfo}";
            }
        }
    }
?>