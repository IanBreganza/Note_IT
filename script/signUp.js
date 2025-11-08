document.getElementById("next-btn").addEventListener("click", function(event) {
    event.preventDefault(); // Prevent form submission

    var fname = document.getElementById('user').value;
    var lname = document.getElementById('email').value;
    var bdate = document.getElementById('password').value;
    var country = document.getElementById('confirm-password').value;

    // Check if all fields are filled
    if (fname && lname && bdate && country) {
        // Hide the basic-info form
        document.getElementById("basic-info").style.display = "none";
        // Show the OTP form
        document.getElementById("OTP").style.display = "block";
    } else {
        alert("Please fill in all fields.");
    }
});

//add ng event listener para sa submit button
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

//live error sa password kung lessthan 8 haracters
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

    const inputs = document.querySelectorAll('.otp-input input[type="text"]');
    const button = document.querySelector('.signUp-container button[type="submit"]');

    inputs.forEach((input) => {
    input.onkeyup = (e) => {
        const currentElement = e.target;
        const nextElement = currentElement.nextElementSibling;
        const prevElement = currentElement.previousElementSibling;

        if (prevElement && e.keyCode === 8) {
        prevElement.value = '';
        prevElement.focus();
        } else {
        const reg = /^[0-9]+$/;
        if (!reg.test(currentElement.value)) {
            currentElement.value = currentElement.value.replace(/\D/g, '');
        } else if (currentElement.value) {
            if (nextElement) {
            nextElement.focus();
            } else {
            button.removeAttribute('disabled');
            }
        }
        }
    };
    });