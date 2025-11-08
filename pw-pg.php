<?php
session_start();
require './config/connection.php';
if (!isset($_SESSION['otp'])) {
    header("Location: ./controllers/otp-passpage.php");
    exit();
}

if (isset($_POST['verify-otp'])) {
    $entered_otp = $_POST['otp'];
    $otp = implode("", $entered_otp);

    if ($otp == $_SESSION['otp']) {
        header("Location:./Passwords.php");
        exit();
    } else {
        $error_message = "Invalid OTP. Please try again.";
    }
}

if (isset($_POST['resend-otp'])) {
    header("Location: ./controllers/otp-passpage.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>
    <link rel="stylesheet" href="styles/pwStyle.css">
    <script src="script/signUp.js" defer></script>
</head>
    <body>
    <div class="content-container">
        <div class="signUp-wrapper">
                <header>Verify Your OTP</header>
                <div class="signUp-container">
                    <p>Please enter the OTP sent to your email address:</p>

                    <?php if (isset($error_message)): ?>
                        <span style="color: red;"><?php echo $error_message; ?></span><br>
                    <?php endif; ?>

                    <form id="signup-form" action="pw-pg.php" method="POST">
                    <div id="OTP">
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
                        <div id="button-container">
                            <button type="submit" id="verify-btn" name="verify-otp">Verify OTP</button>
                            <button type="submit" id="resend-btn" name="resend-otp">Send Again</button>
                        </div>   
                    </div>      
                </div>   
        </div>
    </div>
    </body>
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
</html>