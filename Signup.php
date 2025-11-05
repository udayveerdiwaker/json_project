<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Account - Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --success-color: #4cc9f0;
        --danger-color: #f72585;
        --warning-color: #f8961e;
        --light-color: #f8f9fa;
        --dark-color: #212529;
        --gray-color: #6c757d;
        --border-radius: 12px;
        --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .register-container {
        display: flex;
        max-width: 900px;
        width: 100%;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
    }

    .register-left {
        flex: 1;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .register-left h2 {
        font-size: 2rem;
        margin-bottom: 20px;
    }

    .register-left p {
        font-size: 1.1rem;
        margin-bottom: 30px;
        opacity: 0.9;
    }

    .features-list {
        text-align: left;
        margin-top: 20px;
    }

    .features-list li {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }

    .features-list i {
        margin-right: 10px;
        font-size: 1.2rem;
    }

    .register-right {
        flex: 1;
        padding: 40px;
    }

    .logo {
        text-align: center;
        margin-bottom: 20px;
    }

    .logo i {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 10px;
    }

    .logo h1 {
        color: var(--primary-color);
        font-size: 1.8rem;
    }

    .register-box {
        width: 100%;
    }

    h2 {
        text-align: center;
        margin-bottom: 10px;
        color: var(--dark-color);
    }

    .subtitle {
        text-align: center;
        color: var(--gray-color);
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
        position: relative;
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-color);
    }

    input {
        width: 100%;
        padding: 15px 15px 15px 45px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        transition: var(--transition);
    }

    input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    }

    .password-strength {
        margin-top: 5px;
        font-size: 0.85rem;
        height: 5px;
        border-radius: 5px;
        background: #eee;
        overflow: hidden;
    }

    .password-strength-bar {
        height: 100%;
        width: 0%;
        transition: var(--transition);
        border-radius: 5px;
    }

    .weak {
        background-color: var(--danger-color);
        width: 30%;
    }

    .medium {
        background-color: var(--warning-color);
        width: 60%;
    }

    .strong {
        background-color: #28a745;
        width: 100%;
    }

    .terms {
        display: flex;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .terms input {
        width: auto;
        margin-right: 10px;
        margin-top: 3px;
    }

    .terms label {
        font-size: 0.9rem;
        color: var(--gray-color);
    }

    .terms a {
        color: var(--primary-color);
        text-decoration: none;
    }

    .terms a:hover {
        text-decoration: underline;
    }

    button {
        width: 100%;
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 15px;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
    }

    button:hover {
        background: var(--secondary-color);
        transform: translateY(-2px);
    }

    .divider {
        text-align: center;
        margin: 25px 0;
        position: relative;
        color: var(--gray-color);
    }

    .divider::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: #ddd;
        z-index: 1;
    }

    .divider span {
        background: white;
        padding: 0 15px;
        position: relative;
        z-index: 2;
    }

    .social-login {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
    }

    .social-btn {
        flex: 1;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: white;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        transition: var(--transition);
    }

    .social-btn:hover {
        background: #f5f5f5;
        transform: translateY(-2px);
    }

    .social-btn i {
        font-size: 1.2rem;
    }

    .google {
        color: #DB4437;
    }

    .facebook {
        color: #4267B2;
    }

    .twitter {
        color: #1DA1F2;
    }

    .login-link {
        text-align: center;
        margin-top: 20px;
        color: var(--gray-color);
    }

    .login-link a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

    #msg {
        text-align: center;
        margin-top: 15px;
        padding: 12px;
        border-radius: 8px;
        font-weight: 500;
    }

    .success {
        background-color: rgba(40, 167, 69, 0.1);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.2);
    }

    .error {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.2);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .register-container {
            flex-direction: column;
        }

        .register-left {
            padding: 30px 20px;
        }

        .register-right {
            padding: 30px 20px;
        }
    }

    @media (max-width: 480px) {
        body {
            padding: 10px;
        }

        .register-left h2 {
            font-size: 1.5rem;
        }

        .social-login {
            flex-direction: column;
        }
    }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="register-left">
            <h2>Join Our Community</h2>
            <p>Create an account to access exclusive features and personalize your experience.</p>
            <ul class="features-list">
                <li><i class="fas fa-check-circle"></i> Personal Dashboard</li>
                <li><i class="fas fa-check-circle"></i> Customizable Settings</li>
                <li><i class="fas fa-check-circle"></i> Secure Data Storage</li>
                <li><i class="fas fa-check-circle"></i> Multi-device Support</li>
            </ul>
        </div>

        <div class="register-right">
            <div class="logo">
                <i class="fas fa-user-plus"></i>
                <h1>Create Account</h1>
            </div>

            <div class="register-box">
                <h2>Sign Up</h2>
                <p class="subtitle">Fill in your details to create your account</p>

                <div class="social-login">
                    <div class="social-btn google">
                        <i class="fab fa-google"></i>
                    </div>
                    <div class="social-btn facebook">
                        <i class="fab fa-facebook-f"></i>
                    </div>
                    <div class="social-btn twitter">
                        <i class="fab fa-twitter"></i>
                    </div>
                </div>

                <div class="divider">
                    <span>Or register with email</span>
                </div>

                <form id="registerForm">
                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="username" placeholder="Choose Username" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" placeholder="Choose Password" required>
                        </div>
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrength"></div>
                        </div>
                    </div>

                    <div class="terms">
                        <input type="checkbox" id="agreeTerms" required>
                        <label for="agreeTerms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy
                                Policy</a></label>
                    </div>

                    <button type="submit">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </form>

                <div class="login-link">
                    Already have an account? <a href="login.html">Sign In</a>
                </div>

                <div id="msg"></div>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('registerForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const data = {
            username: document.getElementById('username').value,
            password: document.getElementById('password').value
        };

        const response = await fetch('register.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        const msgElement = document.getElementById('msg');
        msgElement.innerText = result.message;

        if (result.success) {
            msgElement.className = 'success';
            // Redirect to login after successful registration
            setTimeout(() => {
                window.location.href = 'login.html';
            }, 2000);
        } else {
            msgElement.className = 'error';
        }
    });

    // Password strength indicator
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strengthBar = document.getElementById('passwordStrength');

        // Reset
        strengthBar.className = 'password-strength-bar';

        if (password.length === 0) {
            return;
        }

        // Calculate strength (simple example)
        let strength = 0;

        // Length check
        if (password.length >= 8) strength += 1;

        // Contains numbers
        if (/\d/.test(password)) strength += 1;

        // Contains special characters
        if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) strength += 1;

        // Contains both uppercase and lowercase
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 1;

        // Update strength bar
        if (strength <= 1) {
            strengthBar.classList.add('weak');
        } else if (strength <= 2) {
            strengthBar.classList.add('medium');
        } else {
            strengthBar.classList.add('strong');
        }
    });

    // Social button interactions
    document.querySelectorAll('.social-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const platform = this.querySelector('i').className.split(' ')[1].split('-')[1];
            alert(`In a real application, this would redirect to ${platform} authentication`);
        });
    });
    </script>
</body>

</html>