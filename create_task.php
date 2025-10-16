<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

$username = $_SESSION['admin'];

// Fetch users from the database
$sql = "SELECT id, name FROM users";
$result = $conn->query($sql);

$users = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[$row['id']] = $row['name'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userId = $_POST['select-user'];
    $description = trim($_POST['description']);
    $startDate = $_POST['start-date'];
    $endDate = $_POST['end-date'];
    $status = 'not started'; // Default status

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

            $sql = "INSERT INTO tasks (user_id, description, start_date, end_date, status) VALUES ('$userId', '$description', '$startDate', '$endDate', '$status')";

            if ($conn->query($sql) === TRUE) {
                $successMessage = "Task created successfully!";
            } else {
                $errorMessage = "Error creating task: " . $conn->error;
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
    <title>Create Task</title>
    <style>
        /* General Body Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f5f7;
            color: #172b4d;
        }

        /* Header */
        .header {
            background-color: #0079bf;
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
            grid-template-columns: 250px auto;
            gap: 20px;
            padding: 20px;
        }

        /* Sidebar */
        .menu-table {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            padding: 15px;
        }

        .menu-btn {
            display: block;
            width: 100%;
            padding: 12px 20px;
            margin-bottom: 10px;
            background-color: #0079bf;
            color: white;
            font-size: 1rem;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s ease-in-out;
        }

        .menu-btn:hover {
            background-color: #026aa7;
        }

        /* Instructions Section */
        .instructions {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .instructions h1 {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        /* Create Task Form Styles */
        .create-task-form {
            width: 100%;
            padding: 20px;
            border-radius: 8px;
            background-color: #ffffff;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            color: #172b4d;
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
            background-color: #5aac44;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease-in-out;
        }

        .create-task-form button:hover {
            background-color: #519839;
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
                <button class="menu-btn" onclick="location.href='admin_dashboard.php'">Dashboard</button>
                <button class="menu-btn" onclick="location.href='create_task.php'">Create Task</button>
                <button class="menu-btn" onclick="location.href='manage_task.php'">Manage Task</button>
                <button class="menu-btn" onclick="location.href='task_report.php'">Task Assignment Report</button>
                <button class="menu-btn" onclick="location.href='leave_application.php'">Leave Applications</button>
                <button class="menu-btn" onclick="location.href='logout.php'">Logout</button>
        </div>

        <!-- Instructions Section -->
        <div class="instructions">
            <h1>Create a new Task</h1>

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
                            <option value="<?php echo htmlspecialchars($userId); ?>"><?php echo htmlspecialchars($userName); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label for="description">Description:</label>
                    <textarea id="description" name="description" placeholder="Mention the task"></textarea>

                    <label for="start-date">Start date:</label>
                    <input type="date" id="start-date" name="start-date">

                    <label for="end-date">End date:</label>
                    <input type="date" id="end-date" name="end-date">

                    <button type="submit">Create</button>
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
