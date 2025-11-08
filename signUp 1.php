<?php
    session_start();
    $toastMessage = '';
    if (isset($_SESSION['toast_message'])) {
        $toastMessage = $_SESSION['toast_message'];
        unset($_SESSION['toast_message']);
    }
    $errorMessage = '';
    if (isset($_SESSION['error_message'])) {
        $errorMessage = $_SESSION['error_message'];
        unset($_SESSION['error_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>
    <link rel="stylesheet" href="styles/Signup.css">
    <script src="script/signUp.js" defer></script>
</head>
<body>
    <div id="toast-success" class="toast">
        <span id="toast-icon" class="icon"><i class="fas fa-check-circle"></i></span>
        <span id="toast-success-message"><?php echo htmlspecialchars($toastMessage); ?></span>
    </div>
    <div id="toast-error" class="toast">
        <span id="toast-error-icon" class="icon"><i class="fas fa-times-circle"></i></span>
        <span id="toast-error-message"><?php echo htmlspecialchars($errorMessage); ?></span>
    </div>
    <nav class="up">
        <div class="logo">
            <a href="index.html">
                <img src="assets/Logo.svg" alt="Logo">
            </a>
            <a href="index.html">
                <h3>NoteIt</h3>
            </a>
        </div>
    </nav>
    <div class="content-container">
        <div class="signUp-wrapper">
            <header>Create an Account</header>
            <div class="signUp-container">
                <form id="signup-form" action="controllers/signUp.php" method="POST">
                    <div id="basic-info">
                        <label for="user">Display Name:</label>
                        <input type="text" id="user" name="user" required><br><br>
                        <label for="email">Email:</label>
                        <input type="text" id="email" name="email" required><br><br>
                        <span id="email-exists-error" class="error" style="display: none;">Email is already registered</span><br>
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required><br><br>
                        <span id="password-error" class = "error">Password must be at least 8 characters long.</span>
                        <label for="confirm-password">Confirm Password:</label>
                        <input type="password" id="confirm-password" required><br><br>
                        <span id="wrong-password" class = "error">Password do not match!</span><br>
                        <button type="submit" id="sign-up-btn" name="submit-application">Sign Up</button>
                        <p>Already have an Account? <br> <a href="LogIn.php">Sign In</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
    document.getElementById("signup-form").addEventListener("submit", function(event) {
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm-password").value;
    const passError = document.getElementById("password-error");
    const confirmError = document.getElementById("wrong-password");
    let isValid = true; 

    passError.style.display = "none";
    confirmError.style.display = "none";

    //showing ng error kapag lessthan 8 characters
    if (password.length < 8) {
        passError.style.display = "block";
        isValid = false;
    }
    //showing error kapag hindi parehas yung input password
    if (password !== confirmPassword) {
        confirmError.style.display = "block";
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault(); 
        alert("Please correct the errors before proceeding.");
    }
});

//live error sa password kung less than 8 haracters
document.getElementById("password").addEventListener("input", function() {
    const password = this.value;
    const passError = document.getElementById("password-error");
    
    if (password.length < 8) {
        passError.style.display = "block"; 
    } else {
        passError.style.display = "none"; 
    }
});

//live error sa password kung hindi match
document.getElementById("confirm-password").addEventListener("input", function() {
    const password = document.getElementById("password").value;
    const confirmPassword = this.value;
    const confirmError = document.getElementById("wrong-password");
    
    if (password !== confirmPassword) {
        confirmError.style.display = "block"; 
    } else {
        confirmError.style.display = "none"; 
    }
});
const successMessage = <?php echo json_encode($toastMessage); ?>;
        const errorMessage = <?php echo json_encode($errorMessage); ?>;
        
        if (successMessage) {
            showToast('success', successMessage);
        } else if (errorMessage) {
            showToast('error', errorMessage);
        }

        function showToast(type, message) {
            const toastSuccess = document.getElementById("toast-success");
            const toastError = document.getElementById("toast-error");
            
            if (type === 'success') {
                toastSuccess.querySelector('#toast-success-message').textContent = message;
                toastSuccess.classList.add("show");
                setTimeout(() => {
                    toastSuccess.classList.remove("show");
                }, 3000);
            } else if (type === 'error') {
                toastError.querySelector('#toast-error-message').textContent = message;
                toastError.classList.add("show");
                setTimeout(() => {
                    toastError.classList.remove("show");
                }, 3000);
            }
        }
</script>
</body>
</html>