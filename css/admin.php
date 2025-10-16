<?php
session_start();
include 'includes/db_connect.php'; // Database connection

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']); 
    if (empty($username) || empty($password)) {
        $error = "Please enter username and password!";
    } else {
        $sql = "SELECT * FROM admin_users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            die("Error in SQL query: " . $conn->error); 
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();

            if ($password === $row['password']) {
                $_SESSION['admin'] = $username;
                $_SESSION['login_time'] = time();

                // Redirect to dashboard
                header("Location: admin_dashboard.php");
                exit();
            } else {
                $error = "Invalid username or password!";
            }
        } else {
            $error = "Invalid username or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f5f7; /* Trello light gray background */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: #ffffff; /* White card background */
            padding: 30px;
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Soft shadow */
            text-align: center;
            width: 320px;
        }

        h2 {
            color: #0079bf; /* Trello blue */
            margin-bottom: 20px;
            font-size: 24px;
        }

        .input-field-container {
            position: relative; /* For positioning the toggle button */
        }

        .input-field {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #dfe1e6; /* Light gray border */
            border-radius: 4px; /* Rounded corners */
            box-sizing: border-box;
            font-size: 14px;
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
            color: #0079bf; /* Trello blue */
        }

        .login-btn {
            background-color: #5aac44; /* Trello green */
            color: white;
            padding: 12px;
            border-radius: 4px; /* Rounded corners */
            border: none;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }

        .login-btn:hover {
            background-color: #519839; /* Darker green on hover */
        }

        .home-btn {
            background-color: #0079bf; /* Trello blue */
            color: white;
            padding: 12px;
            border-radius: 4px; /* Rounded corners */
            border: none;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 10px; 
            transition: all 0.3s ease-in-out;
        }

        .home-btn:hover {
            background-color: #026aa7; /* Darker blue on hover */
        }

        .error {
            color: #d32f2f; /* Red for error messages */
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        
        <!-- Login Form -->
        <form method="post">
            
           <!-- Username Field -->
           <div class="input-field-container">
               <input type="text" name="username" class="input-field" placeholder="Enter Username" required>
           </div>

           <!-- Password Field with Show/Hide Button -->
           <div class="input-field-container">
               <input type="password" name="password" id="password" class="input-field" placeholder="Enter Password" required>
               <button type="button" class="toggle-password" onclick="togglePassword()">Show</button>
           </div>

           <!-- Login Button -->
           <button type="submit" class="login-btn">Login</button>
           
       </form>

       <!-- Go to Home Button -->
       <button class="home-btn" onclick="location.href='index.php'">Go to Home</button>

       <!-- Display Error Message -->
       <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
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
