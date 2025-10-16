<?php
session_start();
include 'includes/db_connect.php'; // Ensure database connection is included

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['name'];
$email = $_SESSION['email'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $leave_type = trim($_POST['leave_type']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = trim($_POST['reason']);

    if (!empty($leave_type) && !empty($start_date) && !empty($end_date) && !empty($reason)) {
        $stmt = $conn->prepare("INSERT INTO leaves (user_id, username, email, leave_type, start_date, end_date, reason) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $user_id, $username, $email, $leave_type, $start_date, $end_date, $reason);
        
        if ($stmt->execute()) {
            $message = "<span class='success-message'>Leave application submitted successfully!</span>";
        } else {
            $message = "<span class='error-message'>Failed to submit leave. Please try again.</span>";
        }

        $stmt->close();
    } else {
        $message = "<span class='error-message'>All fields are required!</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Leave</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f5f7; /* Trello light gray background */
            color: #172b4d; /* Trello dark text */
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #0079bf; /* Trello blue */
            height: 100vh;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
        }

        .sidebar h2 {
            color: white;
            text-align: center;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 10px;
            background-color: #026aa7; /* Slightly darker blue */
            border-radius: 5px;
            text-align: center;
        }

        .sidebar a:hover {
            background-color: #005580; /* Even darker blue on hover */
        }

        /* Main Content */
        .main-content {
            margin-left: 270px; /* Adjust for sidebar width */
            padding: 20px;
            width: calc(100% - 270px);
        }

        .leave-container {
            background-color: white; /* White card-like background */
            padding: 20px;
            width: 400px;
            margin: auto;
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        .leave-container h2 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            text-align: center;
        }

        .input-field,
        select,
        textarea {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px; /* Rounded corners for inputs */
            border: 1px solid #ccc; /* Light gray border */
        }

        .submit-btn {
            background-color: #5aac44; /* Trello green button */
            color: white;
            padding: 12px 20px;
            border-radius: 5px; /* Rounded corners for button */
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .submit-btn:hover {
            background-color: #519839; /* Darker green on hover */
        }

        .error-message {
            color: red; /* Error message in red */
            font-weight: bold;
        }

        .success-message {
            color: green; /* Success message in green */
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Task Management</h2>
        <a href="user_dashboard.php">Dashboard</a>
        <a href="update_task.php">Update Task</a>
        <a href="apply_leave.php">Apply Leave</a>
        <a href="leave_status.php">Leave Status</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="leave-container">
            <h2>Apply for Leave</h2>
            
             <!-- Form -->
             <form method="POST" action="">
                <label for="leave_type">Leave Type:</label>
                <select name="leave_type" id="leave_type" required>
                    <option value="">Select Leave Type</option>
                    <option value="Sick Leave">Sick Leave</option>
                    <option value="Casual Leave">Casual Leave</option>
                    <option value="Paid Leave">Paid Leave</option>
                    <option value="Other">Other</option>
                </select>

                <label for="start_date">Start Date:</label>
                <input type="date" name="start_date" id="start_date" class="input-field" required>

                <label for="end_date">End Date:</label>
                <input type="date" name="end_date" id="end_date" class="input-field" required>

                <label for="reason">Reason:</label>
                <textarea name="reason" id="reason" rows="4" class="input-field" required></textarea>

                <button type="submit" class="submit-btn">Submit</button>
             </form>

             <!-- Display Message -->
             <?php if (!empty($message)): ?>
                 <div id="message"><?php echo $message; ?></div>
             <?php endif; ?>
         </div>
     </div>

</body>
</html>
