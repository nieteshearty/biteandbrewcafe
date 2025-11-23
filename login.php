<?php
session_start();
include 'includes/db_connect.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $remember = isset($_POST['remember']); // Remember Me checkbox

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];

            // Set cookie if Remember Me is checked
            if ($remember) {
                setcookie("user_email", $email, time() + (86400 * 30), "/"); // 30 days
            }

            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Email not found.";
    }
}
?>

<main class="login-section">
    <h2>Login</h2>

    <form method="post" class="login-form">
        <input type="email" name="email" placeholder="Email" value="<?php echo isset($_COOKIE['user_email']) ? $_COOKIE['user_email'] : ''; ?>" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="options">
            <label><input type="checkbox" name="remember"> Remember Me</label>
            <a href="forgot_password.php">Forgot Password?</a>
        </div>

        <button type="submit" name="login">Login</button>
    </form>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>
    <a href="admin/admin_login.php" class="btn-floating">Admin</a>

</main>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', 'Poppins', sans-serif;
}

body {
    background: linear-gradient(135deg, #5d4037 0%, #4e342e 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

.login-section {
    background: white;
    padding: 50px;
    border-radius: 15px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
    width: 100%;
    max-width: 420px;
    text-align: center;
    animation: slideUp 0.5s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-section h2 {
    color: #5d4037;
    margin-bottom: 30px;
    font-size: 1.8rem;
    font-weight: 700;
}

.login-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.login-form input[type="email"],
.login-form input[type="password"] {
    width: 100%;
    padding: 14px 16px;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
    font-size: 1rem;
    font-family: inherit;
    transition: all 0.3s ease;
}

.login-form input[type="email"]:focus,
.login-form input[type="password"]:focus {
    outline: none;
    border-color: #d4a574;
    box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
}

.options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    font-size: 0.9rem;
}

.options label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #5d4037;
    font-weight: 500;
    cursor: pointer;
}

.options label input {
    cursor: pointer;
    width: 18px;
    height: 18px;
}

.options a {
    text-decoration: none;
    color: #8d6e63;
    font-weight: 600;
    transition: color 0.3s;
}

.options a:hover {
    color: #6d4c41;
}

.login-form button {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #d4a574 0%, #c9935f 100%);
    color: #2c1810;
    font-size: 1rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.login-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(212, 165, 116, 0.3);
    background: linear-gradient(135deg, #e0b589 0%, #d4a574 100%);
}

.login-form button:active {
    transform: translateY(0);
}

p.error {
    background: #fee;
    color: #c33;
    padding: 12px 16px;
    border-radius: 8px;
    border-left: 4px solid #c33;
    font-size: 0.95rem;
    margin-top: 15px;
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.register-link {
    margin-top: 25px;
    padding-top: 25px;
    border-top: 1px solid #e0e0e0;
    font-size: 0.95rem;
    color: #7f8c8d;
}

.register-link a {
    color: #8d6e63;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s;
}

.register-link a:hover {
    color: #6d4c41;
}

/* Floating Admin Button */
.btn-floating {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: linear-gradient(135deg, #d4a574 0%, #c9935f 100%);
    color: #2c1810;
    padding: 14px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.95rem;
    box-shadow: 0 8px 20px rgba(212, 165, 116, 0.3);
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-floating:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(212, 165, 116, 0.4);
    background: linear-gradient(135deg, #e0b589 0%, #d4a574 100%);
}

@media (max-width: 480px) {
    .login-section {
        padding: 30px;
    }

    .login-section h2 {
        font-size: 1.5rem;
    }

    .btn-floating {
        bottom: 20px;
        right: 20px;
        padding: 12px 20px;
        font-size: 0.85rem;
    }
}

</style>
