<?php
// Start the session to access session variables
session_start();

// Check if user is logged in via session or cookies
if (!isset($_SESSION['name']) && !isset($_COOKIE['username'])) {
    // Redirect to login page if not logged in
    header("Location: user_login.php");
    exit();
}

// Retrieve session or cookie variables
$username = isset($_SESSION['name']) ? $_SESSION['name'] : $_COOKIE['username'];
$email = isset($_SESSION['email']) ? $_SESSION['email'] : $_COOKIE['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f5f7; /* Light gray background for a clean look */
            color: #172b4d; /* Dark text color for readability */
        }

        /* Header */
        .header {
            background-color: #0079bf; /* Trello blue */
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .header h1 {
            font-size: 1.5rem;
            margin: 0;
        }

        .user-info {
            font-size: 0.9rem;
        }

        /* Layout */
        .main-table {
            display: grid;
            grid-template-columns: 250px auto; /* Sidebar and main content */
            gap: 20px;
            padding: 20px;
        }

        /* Sidebar */
        .menu-table {
            background-color: #ffffff; /* White background for sidebar */
            border-radius: 8px;
            box-shadow: 0px 1px 5px rgba(0, 0, 0, 0.1);
            padding: 15px;
        }

        .menu-btn {
            display: block;
            width: 100%;
            padding: 15px;
            margin-bottom: 10px;
            background-color: #0079bf; /* Trello blue button */
            color: white;
            font-size: 1rem;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .menu-btn:hover {
            background-color: #026aa7; /* Darker blue on hover */
        }

        /* Main Content Section */
        .instructions {
            background-color: #ffffff; /* White card-like background */
            border-radius: 8px;
            box-shadow: 0px 1px 5px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .instructions h1 {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .instructions ul {
            list-style-type: circle;
            padding-left: 0; 
        }

        .instructions li {
            margin-bottom: 10px; 
        }

        .instructions li h3 {
            font-size: 1.2rem; 
        }

       
        
    </style>
</head>
<body>
    <div class="header">
        <h1>Task Management System</h1>
        <div class="user-info">
            <span><b>Email:</b> <?php echo htmlspecialchars($email); ?></span> |
            <span><b>Name:</b> <?php echo htmlspecialchars($username); ?></span>
        </div>
    </div>

    <div class="main-table">
        
        <!-- Sidebar -->
        <div class="menu-table">
            <a href="#" class="menu-btn">Dashboard</a>
            <a href="update_task.php" class="menu-btn">Update Task</a>
            <a href="apply_leave.php" class="menu-btn">Apply Leave</a>
            <a href="leave_status.php" class="menu-btn">Leave Status</a>
            <a href="todo_list.php" class="menu-btn">To-do List</a>
            <a href="logout.php" class="menu-btn">Logout</a>
          
        </div>

        <!-- Instructions -->
        <div class="instructions">
            <h1>Instructions for Employees</h1>
            <ul>
                <li><h3>Complete assigned tasks on time.</h3></li>
                <li><h3>Maintain office decorum.</h3></li>
                <li><h3>Keep your workspace clean.</h3></li>
                <li><h3>Follow company policies and guidelines.</h3></li>
            </ul>
        </div>

    </div>

   
</body>
</html>
