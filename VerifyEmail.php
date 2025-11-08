<?php
session_start();
require './config/connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

if (isset($_POST['verify-otp'])) {
    $otp_array = $_POST['otp'];
    $otp = implode("", $otp_array);
    

    if ($otp == $_SESSION['otp']) {
        $pass = md5($_SESSION['password']);
        $insertQuery = "INSERT INTO user (displayname, email, pass) VALUES (?, ?, ?)";
        $stmt = $connection->prepare($insertQuery);
        $stmt->bind_param('sss', $_SESSION['user'], $_SESSION['email'], $pass);
        $stmt->execute();
        echo "<script>alert('Email verified successfully!'); window.location.href = './LogIn.php';</script>";

    } else {
        echo "<script>alert('Invalid OTP. Please try again.');</script>";
    }
}

if (isset($_POST['resend-otp'])) {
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

        // Email headers
        $mail->setFrom('officialnoteit@gmail.com', 'HatdogNoteIt');
        $mail->addAddress($_SESSION['email']);
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code (Resent)';
        $mail->Body = "Your new OTP code is: <strong>$otp</strong>";

        if ($mail->send()) {
            echo "<script>alert('A new OTP has been sent to your email.');</script>";
        } else {
            echo "<script>alert('Error in sending OTP.');</script>";
        }
    } catch (Exception $e) {
        echo "Mailer error: " . $mail->ErrorInfo;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <link rel="icon" href="assets/Favicon.png" type="image/png">
    <link rel="stylesheet" href="styles/Signup.css">
    <script src="script/signUp.js" defer></script>
</head>

<body>
    <nav class="up">
        <div class="logo">
            <a href="#">
                <img src="assets/Logo.svg" alt="Logo">
            </a>
            <a href="#">
                <h3>NoteIt</h3>
            </a>
        </div>
    </nav>
    <div class="content-container">
        <div class="signUp-wrapper">
            <header>Verify OTP</header>
            <div class="signUp-container">
                <form id="signup-form" action="VerifyEmail.php" method="POST">
                    <div id="OTP">
                        <label for="otp">One Time OTP:</label>
                        <div class="otp-input">
                            <input type="text" maxlength="1" id="otp1" name="otp[]" oninput="autoTab(this, 'otp2')"
                                onkeydown="handleBackspace(event, 'otp1', '')" required><br><br>
                            <input type="text" maxlength="1" id="otp2" name="otp[]" oninput="autoTab(this, 'otp3')"
                                onkeydown="handleBackspace(event, 'otp2', 'otp1')" required><br><br>
                            <input type="text" maxlength="1" id="otp3" name="otp[]" oninput="autoTab(this, 'otp4')"
                                onkeydown="handleBackspace(event, 'otp3', 'otp2')" required><br><br>
                            <input type="text" maxlength="1" id="otp4" name="otp[]" oninput="autoTab(this, 'otp5')"
                                onkeydown="handleBackspace(event, 'otp4', 'otp3')" required><br><br>
                            <input type="text" maxlength="1" id="otp5" name="otp[]" oninput="autoTab(this, 'otp6')"
                                onkeydown="handleBackspace(event, 'otp5', 'otp4')" required><br><br>
                            <input type="text" maxlength="1" id="otp6" name="otp[]"
                                onkeydown="handleBackspace(event, 'otp6', 'otp5')" required><br><br>
                        </div>
                        <label for="otp1">Please Enter the OTP we sent to your email</label>
                        <button type="submit" id="sign-up-btn" name="verify-otp">Sign Up</button>
                        <p>Already have an Account? <br> <a href="LogIn.php">Sign In</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function autoTab(current, nextFieldID) {
            if (current.value.length === current.maxLength && nextFieldID !== "") {
                document.getElementById(nextFieldID).focus();
            }
        }
        function handleBackspace(event, currentFieldID, previousFieldID) {
            const currentField = document.getElementById(currentFieldID);
            if (event.keyCode === 8 && currentField.value === "" && previousFieldID !== "") {
                document.getElementById(previousFieldID).focus();
            }
        }
    </script>

</body>

</html>