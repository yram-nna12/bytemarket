<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login - ByteMarket') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>">

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html,
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
    }

    body {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-container {
        background: #ffffff;
        border-radius: 22px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.22);
        width: 100%;
        max-width: 460px;
        padding: 38px 32px;
        animation: slideUp 0.4s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(24px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .logo-section {
        text-align: center;
        margin-bottom: 28px;
    }

    .logo-section h1 {
        color: #667eea;
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .logo-section p {
        color: #7b8394;
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #222;
        font-size: 14px;
        font-weight: 600;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper > i:first-child {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #97a0af;
        font-size: 15px;
    }

    .form-control {
        width: 100%;
        height: 54px;
        padding: 0 46px 0 44px;
        border: 1.8px solid #d9dee7;
        border-radius: 12px;
        font-size: 14px;
        font-family: 'Poppins', sans-serif;
        color: #222;
        background: #fff;
        transition: all 0.25s ease;
    }

    .form-control::placeholder {
        color: #a0a8b8;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.10);
    }

    .form-control.error {
        border-color: #e53935;
    }

    .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #97a0af;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .toggle-password:hover {
        color: #667eea;
    }

    .error-message {
        display: none;
        margin-top: 6px;
        font-size: 12px;
        color: #e53935;
    }

    .error-message.show {
        display: block;
    }

    /* FIXED OPTIONS AREA */
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin: 14px 0 24px;
        width: 100%;
    }

    .remember-wrapper {
        display: flex;
        align-items: center;
        min-width: 0;
    }

    .remember-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        user-select: none;
        color: #4f5665;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.2;
    }

    .remember-label input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .checkmark {
        width: 20px;
        height: 20px;
        border: 2px solid #c7cfdb;
        border-radius: 6px;
        background: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .checkmark::after {
        content: "\f00c";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        font-size: 10px;
        color: #fff;
        opacity: 0;
        transform: scale(0.7);
        transition: all 0.2s ease;
    }

    .remember-label input:checked + .checkmark {
        background: #667eea;
        border-color: #667eea;
    }

    .remember-label input:checked + .checkmark::after {
        opacity: 1;
        transform: scale(1);
    }

    .remember-text {
        color: #5c6472;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
    }

    .forgot-password {
        color: #667eea;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
        display: inline-block;
    }

    .forgot-password:hover {
        text-decoration: underline;
        color: #546de5;
    }

    .btn-login {
        width: 100%;
        height: 54px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        font-family: 'Poppins', sans-serif;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .btn-login:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(102, 126, 234, 0.28);
    }

    .btn-login:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .signup-link {
        text-align: center;
        margin-top: 20px;
        color: #7b8394;
        font-size: 14px;
    }

    .signup-link a {
        color: #667eea;
        text-decoration: none;
        font-weight: 700;
    }

    .signup-link a:hover {
        text-decoration: underline;
    }

    .alert {
        padding: 12px 15px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 14px;
        display: none;
    }

    .alert.show {
        display: block;
    }

    .alert-success {
        background: #eaf7ed;
        color: #237a3b;
        border-left: 4px solid #39b25d;
    }

    .alert-error {
        background: #ffefef;
        color: #c62828;
        border-left: 4px solid #e53935;
    }

    .loading-spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #ffffff;
        border-top-color: transparent;
        border-radius: 50%;
        margin-left: 8px;
        animation: spin 0.8s linear infinite;
        vertical-align: middle;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    @media (max-width: 480px) {
        .login-container {
            padding: 28px 20px;
        }

        .form-options {
            flex-direction: column;
            align-items: flex-start;
        }

        .forgot-password {
            margin-left: 30px;
        }
    }
</style>
</head>
<body>
    <div class="login-container">
        <div class="logo-section">
            <h1><i class="fas fa-store"></i> ByteMarket</h1>
            <p>Welcome back! Please login to your account</p>
        </div>

        <div id="alertMessage" class="alert"></div>

        <form id="loginForm" method="POST" action="<?= base_url('auth/login') ?>">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        required
                        autofocus
                    >
                </div>
                <div class="error-message" id="emailError"></div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >
                    <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                </div>
                <div class="error-message" id="passwordError"></div>
            </div>

            <!-- Form Options -->
<div class="form-options">
    <div class="remember-wrapper">
        <label class="remember-label" for="remember_me">
            <input type="checkbox" name="remember_me" id="remember_me">
            <span class="checkmark"></span>
            <span class="remember-text">Remember me</span>
        </label>
    </div>

    <a href="<?= base_url('auth/forgot-password') ?>" class="forgot-password">
        Forgot Password?
    </a>
</div>
            <button type="submit" class="btn-login" id="submitBtn">
                Log In
            </button>
        </form>

        <div class="signup-link">
            Don't have an account? <a href="<?= base_url('auth/signup') ?>">Sign Up</a>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const alertMessage = document.getElementById('alertMessage');

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            document.querySelectorAll('.error-message').forEach(el => el.classList.remove('show'));
            document.querySelectorAll('.form-control').forEach(el => el.classList.remove('error'));

            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Logging in...<span class="loading-spinner"></span>';

            try {
                const formData = new FormData(form);

                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showAlert('success', data.message);

                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1000);
                } else {
                    showAlert('error', data.message);

                    if (data.field) {
                        const errorElement = document.getElementById(data.field + 'Error');
                        const inputElement = document.getElementById(data.field);

                        if (errorElement && inputElement) {
                            errorElement.textContent = data.message;
                            errorElement.classList.add('show');
                            inputElement.classList.add('error');
                        }
                    }

                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Log In';
                }
            } catch (error) {
                showAlert('error', 'An error occurred. Please try again.');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Log In';
            }
        });

        function showAlert(type, message) {
            alertMessage.className = 'alert alert-' + type + ' show';
            alertMessage.textContent = message;

            setTimeout(() => {
                alertMessage.classList.remove('show');
            }, 5000);
        }

        <?php if (session()->has('success')): ?>
            showAlert('success', '<?= session('success') ?>');
        <?php endif; ?>

        <?php if (session()->has('error')): ?>
            showAlert('error', '<?= session('error') ?>');
        <?php endif; ?>
    </script>
</body>
</html>