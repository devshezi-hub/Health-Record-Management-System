<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Health Record System</title>

    <link rel="stylesheet" href="assets/css/index.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="logo-box">
                <i class="fa-solid fa-heart-pulse"></i>
            </div>
            <div class="heading-1">
                <h2>Health Record System</h2>
                <p>Login to continue to your account.</p>
            </div>
        </div>
        <form action="auth/login.php" method="POST" class="login-form">
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-box">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" id="email" name="email" 
                        placeholder="Enter your email" required>
                </div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password"
                        placeholder="Enter your password" required>
                </div>
            </div>
            <button type="submit" class="login-btn">
                <i class="fa-solid fa-right-to-bracket"></i>
                Login
            </button>
        </form>
        <div class="login-footer">
            <p>Hospital Health Record Management System</p>
        </div>
    </div>
</div>
</body>
</html>