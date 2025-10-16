<?php
session_start();
include 'includes/db_connect.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $remember = isset($_POST['remember']) ? true : false;

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) { 
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = htmlspecialchars($user['name']);
                $_SESSION['email'] = $user['email'];

                if ($remember) {
                    setcookie("username", htmlspecialchars($user['name']), time() + (86400 * 30), "/");
                    setcookie("email", $user['email'], time() + (86400 * 30), "/");
                }

                header("Location: user_dashboard.php");
                exit();
            } else {
                error_log("Login failed: Incorrect password for user $email");
                $message = "<span class='error-message'>Invalid email or password!</span>";
            }
        } else {
            error_log("Login failed: No user found with email $email");
            $message = "<span class='error-message'>Invalid email or password!</span>";
        }
        $stmt->close();
    } else {
        $message = "<span class='error-message'>Please fill in all fields!</span>";
    }
}

if (isset($_COOKIE['username']) && isset($_COOKIE['email'])) {
    $_SESSION['name'] = $_COOKIE['username'];
    $_SESSION['email'] = $_COOKIE['email'];

    header("Location: user_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <!-- Trello Base Stylesheet -->
    <link rel="stylesheet" href="https://p.trellocdn.com/power-up.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f5f7; 
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        .login-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); /* Soft shadow */
            width: 300px;
            text-align: center;
        }

        h2 {
            font-size: 1.75rem;
            margin-bottom: 20px;
            color: #0079bf; /* Trello blue */
        }

        .input-field-container {
            position: relative; /* For positioning the toggle button */
        }

        .input-field {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px; /* Rounded corners */
            box-sizing: border-box;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            background-color: transparent;
            border: none;
            cursor: pointer;
            font-size: 14px;
            color: #0079bf; 
        }

        .login-btn {
            background-color: #5aac44; 
            color: white;
            padding: 12px 20px;
            border-radius: 4px; /* Rounded corners */
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
        }

        .login-btn:hover {
            background-color: #519839; 
        }

        .error-message {
            color: #eb5a46; 
            font-weight: bold;
        }

        .forgot-btn,
        .home-btn {
            background-color: #0079bf; 
            color: #fff;
            padding: 10px 8px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
            text-decoration: none;
            display: inline-block;
        }

        .forgot-btn:hover,
        .home-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>User Login</h2>
        <form method="POST" action="">
           <div class="input-field-container">
               <input type="email" name="email" id="email" placeholder="Enter Email" class="input-field" required>
           </div>
           <div class="input-field-container">
               <input type="password" name="password" id="password" placeholder="Enter Password" class="input-field" required>
               <button type="button" class="toggle-password" onclick="togglePassword()">Show</button>
           </div>
           <input type="checkbox" name="remember"> Remember Me<br><br>
           <button type="submit" class="login-btn">Login</button>
       </form>
       <?php if (!empty($message)) { echo "<p class='error-message'>$message</p>"; } ?>
       <a href="forgot_password.php" class="forgot-btn">Forgot Password?</a>
       <a href="index.php" class="home-btn">Go to Home</a>
    </div>

    <!-- JavaScript for Show/Hide Password -->
    <script>
      function togglePassword() {
          const passwordField = document.getElementById('password');
          const toggleButton = document.querySelector('.toggle-password');
          if (passwordField.type === 'password') {
              passwordField.type = 'text';
              toggleButton.textContent = 'Hide';
          } else {
              passwordField.type = 'password';
              toggleButton.textContent = 'Show';
          }
      }
    </script>
</body>
</html>
