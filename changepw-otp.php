<?php
session_start();
require './config/connection.php';

if (!isset($_SESSION['otp'])) {
    header("Location: ./controllers/otp-changepw.php");
    exit();
}

if (isset($_POST['verify-otp'])) {
    $otp_array = $_POST['otp'];
    $otp = implode("", $otp_array);
    if ($otp == $_SESSION['otp']) {
        $query = "UPDATE user SET pass=? where id=?";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('si', $_SESSION['password'], $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
        echo "<script>
            alert('Password changed successfully');
            setTimeout(function() {
                window.location.href = './accountsManager.php';
            }, 2000); // Redirect after 2 seconds
        </script>";
        $_SESSION['type']="success";
        $_SESSION['toast_message'] = "Password updated Succesfully";
        header("Location: ./accountManager.php");
        exit();
    } else {
        $error_message = "Invalid OTP. Please try again.";
    }
}

if (isset($_POST['resend-otp'])) {
    header("Location: ./controllers/otp-changepw.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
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
                <form id="signup-form" action="" method="POST">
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
                        <button type="submit" id="sign-up-btn" name="verify-otp">Verify OTP</button>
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
