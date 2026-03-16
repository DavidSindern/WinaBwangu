<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wina Bwangu | Homepage</title>
    <link rel="stylesheet" href="CSS/index.css"> 
</head>
<body>
    <section class="main"></section>

    <section class="login-register">
        <div class="login">
            <h2>Welcome Back!!</h2><br>
            <form id="loginForm" action="PHP/login.php" method="POST"> 
                <label for="login-email">Email</label>
                <input type="email" id="login-email" name="email" required>
                
                <label for="login-password">Password</label>
                <input type="password" id="login-password" name="password" required>

                <div id="login-error-message" class="error-message hidden"></div>
                
                <button type="submit" class="auth-btn">Log In</button>
            </form><br>
            <a href="#" class="forgot-password-link">Forgot Password?</a>
            <hr>
            <button class="switch-form-btn" data-target="register">Need an Account? Register</button>
        </div>
        
        <div class="register hidden">
            <h2>Sign-Up Today!!</h2><br>
            <form id="registerForm" action="PHP/register.php" method="POST">
                <label for="reg-name">Name</label>
                <input type="text" id="reg-name" name="name" required>

                <label for="reg-email">Email</label>
                <input type="email" id="reg-email" name="email" required>

                <label for="reg-number">Phone Number</label>
                <input type="tel" id="reg-number" name="number" required>
                
                <label for="reg-password">Password</label>
                <input type="password" id="reg-password" name="password" required>
                
                <label for="reg-confirm-password">Confirm Password</label>
                <input type="password" id="reg-confirm-password" name="confirm-password" required>

                <div id="register-error-message" class="error-message hidden"></div>
                
                <button type="submit" class="auth-btn">Register</button>
            </form><br>
            <hr>
            <button class="switch-form-btn" data-target="login">Already have an account? Log In</button>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const loginErrorMessage = document.getElementById('login-error-message');
            const registerErrorMessage = document.getElementById('register-error-message');
            
            const displayError = (element, message) => {
                element.innerHTML = message; // Use innerHTML to render bold/emojis from PHP
                element.classList.remove('hidden');
                setTimeout(() => {
                    element.classList.add('hidden');
                }, 5000);
            };

            const clearError = (element) => {
                element.classList.add('hidden');
                element.innerHTML = '';
            };

            // --- Form Switching Logic ---
            document.querySelectorAll('.switch-form-btn').forEach(button => {
                button.addEventListener('click', (e) => {
                    const target = e.target.getAttribute('data-target');
                    document.querySelector('.login').classList.toggle('hidden', target !== 'login');
                    document.querySelector('.register').classList.toggle('hidden', target !== 'register');
                    clearError(loginErrorMessage);
                    clearError(registerErrorMessage);
                });
            });

            // **AJAX Submission for Login**
            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearError(loginErrorMessage);

                const formData = new FormData(loginForm);
                
                try {
                    const response = await fetch(loginForm.action, {
                        method: 'POST',
                        body: formData,
                    });

                    // Check for HTTP errors (like 404, 500)
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }

                    const result = await response.json();

                    if (result.success) {
                        alert("Login successful! Welcome, " + result.user_name); 
                        // Redirect on successful login
                        window.location.href = 'dashboard.php'; 
                    } else {
                        // Display the red error popup from PHP message
                        displayError(loginErrorMessage, result.message);
                    }

                } catch (error) {
                    console.error('Login error:', error);
                    displayError(loginErrorMessage, 'A network or server error occurred. Please try again. Check your server logs.');
                }
            });

            // **AJAX Submission for Registration**
            registerForm.addEventListener('submit', async (e) => {
                e.preventDefault(); 
                clearError(registerErrorMessage);

                const formData = new FormData(registerForm);

                if (formData.get('password') !== formData.get('confirm-password')) {
                    displayError(registerErrorMessage, 'Passwords do not match.');
                    return;
                }

                try {
                    const response = await fetch(registerForm.action, {
                        method: 'POST',
                        body: formData,
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }

                    const result = await response.json();

                    if (result.success) {
                        alert(result.message);
                        
                        // Clear the form and switch to the login view
                        registerForm.reset();
                        document.querySelector('.login').classList.remove('hidden');
                        document.querySelector('.register').classList.add('hidden');
                        
                    } else {
                        // Display the red error popup from PHP message (e.g., Email is already taken)
                        displayError(registerErrorMessage, result.message);
                    }

                } catch (error) {
                    console.error('Registration error:', error);
                    displayError(registerErrorMessage, 'A network or server error occurred. Please try again. Check your server logs.');
                }
            });
        });
    </script>
</body>
</html>