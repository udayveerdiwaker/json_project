<?php
session_start();

// Hardcoded credentials (for demo only)
$valid_username = 'admin_jason';
$valid_password = 'k4vQTx!K3hRh';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === $valid_username && $password === $valid_password) {
        // Authentication successful
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Secure Access</title>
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
        /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .login-container {
        display: flex;
        max-width: 900px;
        width: 100%;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
    }

    .login-left {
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

    .login-left h2 {
        font-size: 2rem;
        margin-bottom: 20px;
    }

    .login-left p {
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

    .login-right {
        flex: 1;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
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

    .login-box {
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

    .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .remember {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .remember input {
        width: auto;
    }

    .forgot-password {
        color: var(--primary-color);
        text-decoration: none;
        font-size: 0.9rem;
    }

    .forgot-password:hover {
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

    .register-link {
        text-align: center;
        margin-top: 20px;
        color: var(--gray-color);
    }

    .register-link a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
    }

    .register-link a:hover {
        text-decoration: underline;
    }

    .error {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.2);
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 500;
    }

    /* Demo credentials box */
    .demo-credentials {
        background-color: rgba(76, 201, 240, 0.1);
        border: 1px solid rgba(76, 201, 240, 0.2);
        border-radius: 8px;
        padding: 15px;
        margin-top: 20px;
        font-size: 0.9rem;
    }

    .demo-credentials h3 {
        color: var(--primary-color);
        margin-bottom: 10px;
        font-size: 1rem;
    }

    .demo-credentials p {
        margin-bottom: 5px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .login-container {
            flex-direction: column;
        }

        .login-left {
            padding: 30px 20px;
        }

        .login-right {
            padding: 30px 20px;
        }
    }

    @media (max-width: 480px) {
        body {
            padding: 10px;
        }

        .login-left h2 {
            font-size: 1.5rem;
        }

        .social-login {
            flex-direction: column;
        }

        .remember-forgot {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- <div class="login-left">
            <h2>Welcome Back!</h2>
            <p>Sign in to access your personalized dashboard and settings.</p>
            <ul class="features-list">
                <li><i class="fas fa-shield-alt"></i> Secure Authentication</li>
                <li><i class="fas fa-tachometer-alt"></i> Personal Dashboard</li>
                <li><i class="fas fa-cog"></i> Customizable Settings</li>
                <li><i class="fas fa-history"></i> Activity Tracking</li>
            </ul>
        </div> -->


        <!-- dcgsaucvd? -->
        <div class="login-right">
            <div class="logo">
                <i class="fas fa-lock"></i>
                <h1>Secure Login</h1>
            </div>

            <div class="login-box">
                <h2>Sign In</h2>
                <p class="subtitle">Enter your credentials to access your account</p>

                <?php if (!empty($error)): ?>
                <div class="error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <!-- <div class="social-login">
                    <div class="social-btn google">
                        <i class="fab fa-google"></i>
                    </div>
                    <div class="social-btn facebook">
                        <i class="fab fa-facebook-f"></i>
                    </div>
                    <div class="social-btn twitter">
                        <i class="fab fa-twitter"></i>
                    </div>
                </div> -->

                <div class="divider">
                    <span>Or sign in with credentials</span>
                </div>

                <form method="post" action="login.php">
                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="username" name="username" placeholder="Enter your username" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="Enter your password"
                                required>
                        </div>
                    </div>

                    <div class="remember-forgot">
                        <div class="remember">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Remember me</label>
                        </div>
                        <a href="#" class="forgot-password">Forgot password?</a>
                    </div>

                    <button type="submit">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>
                </form>

                <div class="register-link">
                    Don't have an account? <a href="register.html">Create Account</a>
                </div>

                <!-- <div class="demo-credentials">
                    <h3><i class="fas fa-info-circle"></i> Demo Credentials</h3>
                    <p><strong>Username:</strong> admin_jason</p>
                    <p><strong>Password:</strong> k4vQTx!K3hRh</p>
                </div> -->
            </div>
        </div>
    </div>

    <script>
    // Social button interactions
    document.querySelectorAll('.social-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const platform = this.querySelector('i').className.split(' ')[1].split('-')[1];
            alert(`In a real application, this would redirect to ${platform} authentication`);
        });
    });

    // Forgot password link
    document.querySelector('.forgot-password').addEventListener('click', function(e) {
        e.preventDefault();
        alert('Password reset functionality would be implemented here');
    });
    </script>
</body>

</html>