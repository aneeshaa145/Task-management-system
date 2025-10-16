<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';


include 'includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Check if email exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Generate a secure token
        $token = bin2hex(random_bytes(50));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Store token in database
        $update = $conn->prepare("UPDATE users SET reset_token = ?, reset_expiry = ? WHERE email = ?");
        $update->bind_param("sss", $token, $expiry, $email);
        $update->execute();

        // Send Email with PHPMailer
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; // SMTP server
            $mail->SMTPAuth   = true;
            $mail->Username   = 'your-email@gmail.com'; // Your email
            $mail->Password   = 'nszn jttz sxik vscq'; // App password (not your real Gmail password)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('your-email@gmail.com', 'Your Website');
            $mail->addAddress($email);

            // Email content
            $mail->Subject = "Password Reset Request";
            $mail->Body    = "Click the link below to reset your password:\n\nhttp://yourwebsite.com/reset_password.php?token=$token\n\nThis link will expire in 1 hour.";

            $mail->send();
            $_SESSION['message'] = "<span style='color: green;'>Password reset link sent to your email!</span>";
        } catch (Exception $e) {
            $_SESSION['message'] = "<span style='color: red;'>Email could not be sent. Error: {$mail->ErrorInfo}</span>";
        }
    } else {
        $_SESSION['message'] = "<span style='color: red;'>Email not registered!</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #2c3e50;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .reset-container {
            background-color: #a7dadc;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            width: 320px;
            text-align: center;
        }
        h2 {
            color: #333;
            margin-bottom: 25px;
        }
        .input-field {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .reset-btn,
        .home-btn {
            background-color: #4CAF50;
            color: white;
            padding: 12px 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            text-decoration: none;
            display: inline-block;
        }
        .reset-btn:hover,
        .home-btn:hover {
            background-color: #45a049;
        }
        #message {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="reset-container">
        <h2>Forgot Password</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Enter your email" class="input-field" required><br>
            <button type="submit" class="reset-btn">Send Reset Link</button>
        </form>

        <div id="message">
            <?php
            if (isset($_SESSION['message'])) {
                echo $_SESSION['message'];
                unset($_SESSION['message']);
            }
            ?>
        </div>

        <a href="index.php" class="home-btn">Go to Home</a>
    </div>
</body>
</html>
