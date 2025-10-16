<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

$username = $_SESSION['admin'];

// Check if task ID is provided in the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_task.php"); // Redirect if no valid task ID is provided
    exit();
}

$taskId = $_GET['id'];

// Fetch task details from the database
$sql = "SELECT id, user_id, description, start_date, end_date FROM tasks WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $taskId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: manage_task.php"); // Redirect if task not found
    exit();
}

$task = $result->fetch_assoc();

// Fetch users from the database for the select dropdown
$sql = "SELECT id, name FROM users";
$userResult = $conn->query($sql);

$users = [];
if ($userResult->num_rows > 0) {
    while ($row = $userResult->fetch_assoc()) {
        $users[$row['id']] = $row['name'];
    }
}

// Handle form submission for updating the task
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userId = $_POST['select-user'];
    $description = trim($_POST['description']);
    $startDate = $_POST['start-date'];
    $endDate = $_POST['end-date'];

    if (!empty($userId) && !empty($description) && !empty($startDate) && !empty($endDate)) {
        // Validate dates
        $today = new DateTime();
        $startDateObj = new DateTime($startDate);
        $endDateObj = new DateTime($endDate);

        if ($startDateObj < $today) {
            $errorMessage = "Start date cannot be in the past.";
        } elseif ($endDateObj < $startDateObj) {
            $errorMessage = "End date cannot be before start date.";
        } else {
            // Sanitize input
            $userId = mysqli_real_escape_string($conn, $userId);
            $description = mysqli_real_escape_string($conn, $description);
            $startDate = mysqli_real_escape_string($conn, $startDate);
            $endDate = mysqli_real_escape_string($conn, $endDate);

            // Update the task in the database
            $sql = "UPDATE tasks SET user_id = '$userId', description = '$description', start_date = '$startDate', end_date = '$endDate' WHERE id = '$taskId'";

            if ($conn->query($sql) === TRUE) {
                $successMessage = "Task updated successfully!";
            } else {
                $errorMessage = "Error updating task: " . $conn->error;
            }
        }
    } else {
        $errorMessage = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <style>
        /* General Styles */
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
            text-align: left;
            font-size: 24px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .header h1 {
            margin: 0;
        }

        .user-info {
            font-size: 14px;
            color:white;
        }

        /* Main Layout */
        .main-table {
            width: 100%;
            height: calc(100vh - 100px);
            display: flex;
            padding: 20px;
            box-sizing: border-box;
        }

        /* Sidebar Menu */
        .menu-table {
            width: 250px;
            background-color: #ffffff; /* White card-like background */
            border-radius: 8px; /* Rounded corners */
            padding: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Soft shadow */
        }

        .menu-btn {
            display: block;
            text-decoration: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            padding: 12px 20px;
            margin-bottom: 10px; /* Spacing between buttons */
            background-color: #0079bf; /* Trello blue button */
            border-radius: 5px; /* Rounded corners for buttons */
            text-align: center;
            transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth hover effect */
        }

        .menu-btn:hover {
            background-color: #026aa7; /* Darker blue on hover */
            transform: translateY(-2px); /* Slight lift effect on hover */
        }

        /* Instructions Section */
        .instructions {
            flex-grow: 1;
            background-color: #ffffff; /* White card-like background */
            border-radius: 8px; /* Rounded corners */
            padding: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Soft shadow */
        }

        .instructions h1 {
            color:#172b4d; /* Trello dark text for headings */
        }

        .instructions ul {
            list-style-type: none; /* Remove default list bullets */
            padding-left: 0;
            color:black; /* Reset padding */
        }

        .instructions li {
            margin-bottom: 10px; /* Space between items */
        }

        /* Create Task Form Styles */
        .create-task-form {
            width: 100%;
            padding: 20px;
            border-radius: 8px;
            background-color: #ffffff; /* White background for form */
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            color: #172b4d; /* Trello dark text */
        }

        .create-task-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .create-task-form select,
        .create-task-form textarea,
        .create-task-form input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 1rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .create-task-form textarea {
            height: 120px;
            resize: vertical;
        }

        .create-task-form button {
            background-color: #5aac44; /* Trello green button */
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease-in-out;
        }

        .create-task-form button:hover {
            background-color: #519839; /* Darker green on hover */
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Task Management System</h1>
        <div class="user-info">
            <span>Email: admin@gmail.com</span> | <span>Name: Admin User</span>
        </div>
    </div>

    <div class="main-table">
        
        <!-- Sidebar -->
        <div class="menu-table">
            <a href="admin_dashboard.php" class="menu-btn">Dashboard</a>
            <a href="create_task.php" class="menu-btn">Create Task</a>
            <a href="manage_task.php" class="menu-btn">Manage Task</a>
            <a href="leave_application.php" class="menu-btn">Leave Applications</a>
            <a href="logout.php" class="menu-btn">Logout</a>
        </div>

        <!-- Instructions Section -->
        <div class="instructions">
           <h1>Edit Task</h1>
            <?php if (isset($successMessage)): ?>
                <p style="color: green;"><?php echo htmlspecialchars($successMessage); ?></p>
            <?php endif; ?>

            <?php if (isset($errorMessage)): ?>
                <p style="color: red;"><?php echo htmlspecialchars($errorMessage); ?></p>
            <?php endif; ?>
            <div class="create-task-form">
                <form method="POST" action="">
                    <label for="select-user">Select user:</label>
                    <select id="select-user" name="select-user">
                        <option value="">-Select-</option>
                        <?php foreach ($users as $userId => $userName): ?>
                            <option value="<?php echo htmlspecialchars($userId); ?>" <?php if ($task['user_id'] == $userId) echo 'selected'; ?>><?php echo htmlspecialchars($userName); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label for="description">Description:</label>
                    <textarea id="description" name="description" placeholder="Mention the task"><?php echo htmlspecialchars($task['description']); ?></textarea>

                    <label for="start-date">Start date:</label>
                    <input type="date" id="start-date" name="start-date" value="<?php echo htmlspecialchars($task['start_date']); ?>">

                    <label for="end-date">End date:</label>
                    <input type="date" id="end-date" name="end-date" value="<?php echo htmlspecialchars($task['end_date']); ?>">

                    <button type="submit">Save Changes</button>
                </form>
            </div>
        </div>

    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            const startDateInput = document.getElementById('start-date');
            const endDateInput = document.getElementById('end-date');
            
            const today = new Date();
            const startDate = new Date(startDateInput.value);
            const endDate = new Date(endDateInput.value);

            if (startDate < today) {
                alert("Start date cannot be in the past.");
                event.preventDefault();
            } else if (endDate < startDate) {
                alert("End date cannot be before start date.");
                event.preventDefault();
            }
        });
    });
    </script>

</body>
</html>
