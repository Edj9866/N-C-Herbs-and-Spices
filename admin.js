document.addEventListener("DOMContentLoaded", () => {
    const registerLink = document.getElementById("opener"); // "Register" link
    const loginLink = document.getElementById("login-opener"); // "Login" link
    const loginForm = document.getElementsByClassName("wrapper-container")[0]; 
    const signupForm = document.getElementsByClassName("wrapper-container")[1];
    const loginButton = document.getElementById("login-btn"); // Update to the login button

    // Add password toggle functionality
    const passwordIcons = document.querySelectorAll('.input-box i.bxs-lock-alt');
    passwordIcons.forEach(icon => {
        icon.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input[type="password"]');
            if (input) {
                if (input.type === "password") {
                    input.type = "text";
                    this.classList.remove('bxs-lock-alt');
                    this.classList.add('bxs-lock-open-alt');
                } else {
                    input.type = "password";
                    this.classList.remove('bxs-lock-open-alt');
                    this.classList.add('bxs-lock-alt');
                }
            }
        });
    });

    // Show Sign-Up Form when clicking "Register"
    registerLink.addEventListener('click', (event) => {
        event.preventDefault();
        loginForm.style.display = "none";
        signupForm.style.display = "flex";
    });

    // Show Login Form when clicking "Login"
    loginLink.addEventListener('click', (event) => {
        event.preventDefault();
        signupForm.style.display = "none";
        loginForm.style.display = "flex";
    });

    // Handle Login and Redirect to dashboard.php
    loginButton?.addEventListener("click", (event) => { // Use click instead of submit
        event.preventDefault(); // Prevent default form submission

        // Get the input values
        const username = document.getElementById("username").value;
        const password = document.getElementById("password").value;

        // Basic authentication check (Replace this with a real authentication system)
        if (username === "ncpowderspices@gmail.com" && password === "admin123!") {
            window.location.replace("dashboard.php"); // Redirect to dashboard
        } else {
            alert("Invalid username or password. Please try again.");
        }
    });
});
