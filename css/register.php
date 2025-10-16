<?php
include 'includes/db_connect.php'; 

error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = ""; 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $mobile = trim($_POST['mobile']);

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $checkEmail = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $result = $checkEmail->get_result();
    
    if ($result->num_rows > 0) {
        $message = "<span class='error-message'>Email already registered! Try another.</span>";
    } else {
        $insertUser = $conn->prepare("INSERT INTO users (name, email, password, mobile) VALUES (?, ?, ?, ?)");
        $insertUser->bind_param("ssss", $name, $email, $hashed_password, $mobile);
        
        if ($insertUser->execute()) {
            $message = "<span class='success-message'>Registration Successful!</span>";
        } else {
            $message = "<span class='error-message'>Error: " . $conn->error . "</span>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f5f7; /* Trello light gray background */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .registration-container {
            background-color: #ffffff; /* White card background */
            padding: 30px;
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Soft shadow */
            width: 350px;
            text-align: center;
        }

        h2 {
            color: #0079bf; /* Trello blue */
            margin-bottom: 20px;
        }

        .input-field {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #dfe1e6; /* Light gray border */
            border-radius: 4px; /* Rounded corners */
            box-sizing: border-box;
        }

        .register-btn {
            background-color: #5aac44; /* Trello green */
            color: white;
            padding: 12px;
            border-radius: 4px; /* Rounded corners */
            border: none;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        .register-btn:hover {
            background-color: #519839; /* Darker green on hover */
        }

        .home-btn {
            background-color: #0079bf; /* Trello blue */
            color: white;
            padding: 12px;
            border-radius: 4px; /* Rounded corners */
            border: none;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
        }

        .home-btn:hover {
            background-color: #026aa7; /* Darker blue on hover */
        }

        .error-message {
            color: #eb5a46; /* Trello red for errors */
            margin-top: 10px;
        }

        .success-message {
            color: #5aac44; /* Trello green for success messages */
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <h2>User Registration</h2>
        <form method="POST"> 
            <input type="text" name="name" placeholder="Enter Name" class="input-field" required><br>
            <input type="email" name="email" placeholder="Enter Email" class="input-field" required><br>
            <input type="password" name="password" placeholder="Enter Password" class="input-field" required><br>
            <input type="text" name="mobile" placeholder="Enter Mobile No." class="input-field" required><br>
            
           <!-- Register Button -->
           <button type="submit" class="register-btn">Register</button>
       </form>

       
       <div class="message">
           <?php echo $message; ?>
       </div>

       
       <button class="home-btn" onclick="goToHome()">Go to Home</button>
   </div>

   <!-- JavaScript -->
   <script>
       function goToHome() {
           window.location.href = "index.php"; 
       }
   </script>
</body>
</html>
