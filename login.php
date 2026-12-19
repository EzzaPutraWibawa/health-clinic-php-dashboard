<?php
session_start();

$loginError = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === 'clinic' && $password === 'clinic123') {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $loginError = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Health Clinic Login</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <div class="container">
        <div class="blur-bg"></div>
        <div class="content">
            <div class="left-side">
                <h1>Welcome to Health Clinic</h1>
                <p>Access your healthcare management system with enhanced security and modern features.</p>
                <div class="features">
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Advanced Security Protection</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-sync"></i>
                        <span>Real-time Data Synchronization</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-user-lock"></i>
                        <span>Multi-factor Authentication</span>
                    </div>
                </div>
            </div>
            <div class="right-side">
                <form class="login-form" id="loginForm" method="POST" action="">
                    <div class="form-header">
                        <h2>Sign In</h2>
                        <p>Please login to continue</p>
                    </div>
                    <div class="input-group">
                        <input type="text" name="username" id="username" required placeholder="Username">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" id="password" required placeholder="Password">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="remember-forgot">
                        <label class="remember-me">
                            <input type="checkbox">
                            <span>Remember me</span>
                        </label>
                        <a href="#" class="forgot-password">Forgot password?</a>
                    </div>
                    <button type="submit" class="login-btn">Sign In</button>
                    <div class="error-message" id="errorMessage"<?php echo $loginError ? ' style="display: block;"' : ''; ?>><?php echo $loginError ? htmlspecialchars($loginError) : 'Invalid username or password'; ?></div>
                    <div style="margin-top: 14px; padding: 10px 12px; border-radius: 8px; background: #f0f9ff; border: 1px solid #bae6fd; font-size: 13px; color: #0369a1; text-align: center;">
                        <strong>Demo Account:</strong> Username <code>clinic</code> &bull; Password <code>clinic123</code>
                        <button type="button" id="fillDemoBtn" style="margin-left: 8px; padding: 2px 8px; border: 1px solid #0284c7; border-radius: 4px; background: white; color: #0284c7; cursor: pointer; font-size: 12px;">Autofill</button>
                    </div>
                    <div class="social-login">
                        <p>Or sign in with</p>
                        <div class="social-icons">
                            <div class="social-icon facebook">
                                <i class="fab fa-facebook-f"></i>
                            </div>
                            <div class="social-icon google">
                                <i class="fab fa-google"></i>
                            </div>
                            <div class="social-icon apple">
                                <i class="fab fa-apple"></i>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="loading">
                    <div class="spinner"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        const loading = document.querySelector('.loading');
        const errorMessage = document.getElementById('errorMessage');

        if (username !== 'clinic' || password !== 'clinic123') {
            e.preventDefault();
            loading.style.display = 'flex';
            errorMessage.style.display = 'none';

            setTimeout(() => {
                loading.style.display = 'none';
                errorMessage.textContent = 'Invalid username or password';
                errorMessage.style.display = 'block';

                const inputs = document.querySelectorAll('input');
                inputs.forEach(input => {
                    input.style.animation = 'shake 0.5s ease-in-out';
                    setTimeout(() => {
                        input.style.animation = '';
                    }, 500);
                });
            }, 600);
        } else {
            loading.style.display = 'flex';
        }
    });

    document.getElementById('fillDemoBtn').addEventListener('click', function() {
        document.getElementById('username').value = 'clinic';
        document.getElementById('password').value = 'clinic123';
    });

    document.querySelector('.forgot-password').addEventListener('click', function(e) {
        e.preventDefault();
        const errorMessage = document.getElementById('errorMessage');
        errorMessage.style.color = '#0369a1';
        errorMessage.textContent = 'Demo mode: use username "clinic" and password "clinic123".';
        errorMessage.style.display = 'block';
    });

    document.querySelectorAll('.social-icon').forEach(icon => {
        icon.addEventListener('click', function() {
            const errorMessage = document.getElementById('errorMessage');
            errorMessage.style.color = '#0369a1';
            errorMessage.textContent = 'Social login is disabled in demo mode. Please use the demo credentials above.';
            errorMessage.style.display = 'block';
        });
    });

    // Animasi feature items
    document.addEventListener('DOMContentLoaded', function() {
        const features = document.querySelectorAll('.feature-item');
        features.forEach((feature, index) => {
            feature.style.animationDelay = `${index * 0.2}s`;
        });
    });
    </script>
</body>

</html>