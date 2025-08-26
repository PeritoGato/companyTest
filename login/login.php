<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login/Register</title>
    <link rel="stylesheet" href="../assets/style/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <h1>Login / Register</h1>
        <div class="tabs">
            <button id="admin-tab" onclick="showAdmin()">Admin</button>
            <button id="guest-tab" onclick="showGuest()">Guest</button>
        </div>

        <!-- Admin Section -->
        <div id="admin-form" class="form-section">
            <h2>Administrator</h2>
            <form action="admin_login.php" method="POST">
                <label for="admin-username">Username:</label>
                <input type="text" id="username" name="username" required>
                
                <label for="admin-password">Password:</label>
                <input type="password" id="password" name="password" required>
                
                <button type="submit">Login</button>
            </form>
            <a href="admin_forgot_password.php">Forgot Password?</a>
        </div>

        <!-- Guest: Register Section -->
        <div id="guest-form" class="form-section hidden">
            <div id="guest-register-form" class="form-section hidden">
                <h2>Guest</h2>
                <div class="tabs">
                    <button id="guest-login-tab" onclick="showGuestLogin()">Login</button>
                    <button id="guest-register-tab" onclick="showGuestRegister()">Register</button>
                </div>
                <form action="guest_register.php" method="POST">
                    <label for="guest-username">Username:</label>
                    <input type="text" id="username" name="username" required>
                    
                    <label for="guest-password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    
                    <button type="submit">Register</button>
                </form>
                Already have an account? <a href="guest_login.php">Login</a> here.
            </div>

            <!-- Guest: Login Section -->
            <div id="guest-login-form" class="form-section hidden">
                <h2>Guest</h2>                
                <div class="tabs">  
                    <button id="guest-login-tab" onclick="showGuestLogin()">Login</button>
                    <button id="guest-register-tab" onclick="showGuestRegister()">Register</button>
                </div>
                <form action="guest_login.php" method="POST">
                    <label for="guest-username">Username:</label>
                    <input type="text" id="username" name="username" required>
                    
                    <label for="guest-password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    
                    <button type="submit">Login</button>
                </form>
                Don't have an account? <a href="guest_register.php">Register</a> here.
            </div>
        </div>
    <script src="../assets/scripts/login.js"></script>
</body>
</html>