<?php
session_start();
include 'includes/db_connect.php';

// Check if CSRF token is set in session
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Validate token and get user data
    $stmt = $conn->prepare("SELECT email, reset_expiry FROM users WHERE reset_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Invalid or expired reset link.");
    }

    $user = $result->fetch_assoc();

    // Check token expiration
    if (strtotime($user['reset_expiry']) < time()) {
        die("Reset link has expired.");
    }

    // Store user email in session for subsequent use
    $_SESSION['reset_email'] = $user['email'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Verify CSRF token
        if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            die("Invalid CSRF token");
        }

        // Verify passwords match
        if ($_POST['password'] !== $_POST['confirm_password']) {
            $message = "<span class='error-message'>Passwords do not match.</span>";
        } elseif (!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/', $_POST['password'])) {
            $message = "<span class='error-message'>Password must contain at least 8 characters with uppercase, lowercase, and numbers.</span>";
        } else {
            $new_password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $email = $_SESSION['reset_email'];

            // Update password and clear reset token
            $update = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expiry = NULL WHERE email = ?");
            $update->bind_param("ss", $new_password, $email);

            if ($update->execute()) {
                // Clear session data and CSRF token
                unset($_SESSION['reset_email']);
                unset($_SESSION['csrf_token']);

                $_SESSION['message'] = "<span style='color: green;'>Password successfully updated!</span>";
                header("Location: user_login.php");
                exit();
            } else {
                $message = "<span class='error-message'>Error updating password: " . $conn->error . "</span>";
            }
        }
    }
} else {
    die("Invalid request.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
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

        .reset-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }

        h2 {
            font-size: 1.75rem;
            margin-bottom: 20px;
            color: #0079bf;
        }

        .input-field-container {
            position: relative;
        }

        .input-field {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .reset-btn {
            background-color: #5aac44;
            color: white;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
        }

        .reset-btn:hover {
            background-color: #519839;
        }

        .error-message {
            color: #eb5a46;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <h2>Reset Password</h2>
        <?php if (isset($message)): ?>
            <div class="error-message"><?= $message ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <div class="input-field-container">
                <input type="password" name="password" placeholder="Enter New Password" class="input-field" required>
            </div>
            <div class="input-field-container">
                <input type="password" name="confirm_password" placeholder="Confirm New Password" class="input-field" required>
            </div>
            <button type="submit" class="reset-btn">Update Password</button>
        </form>
    </div>
</body>
</html>
