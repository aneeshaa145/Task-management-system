<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

$username = $_SESSION['admin'];

// Initialize $tasks as an empty array
$tasks = [];

// Fetch tasks from the database
$sql = "SELECT id, user_id, description, start_date, end_date, status FROM tasks";
$result = $conn->query($sql);

if ($result) { // Check if the query was successful
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }
    }
} else {
    // Handle the case where the query fails
    echo "Error executing query: " . $conn->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tasks</title>
    <style>
        /* General Body Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f5f7; /* Trello light gray background */
            color: #172b4d; /* Trello dark text */
        }

        /* Header */
        .header {
            background-color: #0079bf; /* Trello blue */
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .header h1 {
            margin: 0;
            font-size: 1.8rem;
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
            background-color: #ffffff; /* White card-like background */
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            padding: 15px;
        }

        .menu-btn {
            display: block;
            width: 100%;
            padding: 12px 20px;
            margin-bottom: 10px;
            background-color: #0079bf; /* Trello blue button */
            color: white;
            font-size: 1rem;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s ease-in-out;
        }

        .menu-btn:hover {
            background-color: #026aa7; /* Darker blue on hover */
        }

        /* Instructions Section */
        .instructions {
            background-color: #ffffff; /* White card-like background */
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            padding: 20px;
        }

        .instructions h1 {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        /* Task Table Styles */
        .task-list {
            width: 100%;
            border-collapse: collapse;
        }

        .task-list th, .task-list td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #ddd; /* Light border for rows */
        }

        .task-list th {
            background-color: #0079bf; /* Trello blue header */
            color: white;
        }

        .task-list tr:nth-child(even) {
            background-color: #f4f5f7; /* Light gray for even rows */
        }

        .task-list tr:hover {
            background-color: #e3e4e6; /* Slightly darker gray hover effect */
        }

        a {
            color: #0079bf; /* Trello blue links */
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
        /* Add these styles to your existing CSS */
.status-pending {
    color: red; /* Red for pending tasks */
    font-weight: bold;
}

.status-inprogress {
    color: orange; /* Orange for in-progress tasks */
    font-weight: bold;
}

.status-completed {
    color: green; /* Green for completed tasks */
    font-weight: bold;
}

    </style>
</head>
<body>
    <div class="header">
        <h1>Task Management System</h1>
        <div class="user-info">
            <span>Email:</span> admin@gmail.com | <span>Name:</span> Admin User
        </div>
    </div>

    <div class="main-table">

       
        <div class="menu-table">
                <button class="menu-btn" onclick="location.href='admin_dashboard.php'">Dashboard</button>
                <button class="menu-btn" onclick="location.href='create_task.php'">Create Task</button>
                <button class="menu-btn" onclick="location.href='manage_task.php'">Manage Task</button>
                <button class="menu-btn" onclick="location.href='task_report.php'">Task Assignment Report</button>
                <button class="menu-btn" onclick="location.href='leave_application.php'">Leave Applications</button>
                <button class="menu-btn" onclick="location.href='logout.php'">Logout</button>
        </div>

        
        <div class="instructions">
           <h1>All Assigned Tasks</h1>
           <table class="task-list">
               <thead>
                   <tr>
                       <th>S.No</th>
                       <th>Task ID</th>
                       <th>Description</th>
                       <th>Start Date</th>
                       <th>End Date</th>
                       <th>Status</th>
                       <th>Action</th>
                   </tr>
               </thead>
               <tbody>
                   <?php if (!empty($tasks)): ?>
                  <?php  foreach ($tasks as $index => $task): ?>
    <tr>
        <td><?php echo htmlspecialchars($index + 1); ?></td>
        <td><?php echo htmlspecialchars($task['id']); ?></td>
        <td><?php echo htmlspecialchars($task['description']); ?></td>
        <td><?php echo htmlspecialchars($task['start_date']); ?></td>
        <td><?php echo htmlspecialchars($task['end_date']); ?></td>
        <td class="status-<?php echo strtolower(str_replace(' ', '', htmlspecialchars($task['status']))); ?>">
            <?php echo htmlspecialchars($task['status']); ?>
        </td>
        <td>
            <a href="edit_task.php?id=<?php echo htmlspecialchars($task['id']); ?>">Edit</a> |
            <a href="delete_task.php?id=<?php echo htmlspecialchars($task['id']); ?>">Delete</a>
        </td>
            </tr>
            <?php endforeach; ?>
                   <?php else: ?>
                       <tr>
                           <td colspan="7">No tasks found.</td>
                       </tr>
                   <?php endif; ?>
               </tbody>
           </table>
       </div>

    </div>

</body>
</html>
