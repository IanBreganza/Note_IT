<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<link rel="icon" href="assets/Favicon.png" type="image/png">
<link href='https://fonts.googleapis.com/css?family=League Spartan' rel='stylesheet'>
<link rel="stylesheet" href="styles/loginstyle.css">
</head>
<body>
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

<div class="Login-Wrapper">
    <div class="Login-Container">
        <h1>Sign In</h1>
        <form action="controllers/login.php" method="POST">
            <label>Email:</label>
            <input type="email" id="email" name="email" placeholder="" required><br><br>
            <label>Password:</label>
            <input type="password" id="password" name="password" placeholder="" required><br><br>
            <?php
            //Display ng error message galing sa session
            session_start(); 
            if (isset($_SESSION['error'])) {
                echo '<span style="color: red">' . $_SESSION['error'] . '</span><br>'; 
                unset($_SESSION['error']); 
            }
            ?>
            <label><input type="checkbox" id="remember-me"> Remember me</label><br>
            <button type="submit" name="login-form">Sign In</button>
            <p>Don’t have an account? <br> <a href="signUp 1.php">Create Account</a> or <a href="index.html">Sign in later</a></p>
        </form>
    </div>
</div>
</body>
</html>