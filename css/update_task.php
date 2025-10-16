<?php 
session_start();
include 'includes/db_connect.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['task_id']) && isset($_POST['status'])) {
    $task_id = trim($_POST['task_id']);
    $status = trim($_POST['status']);

    // Validate task_id is a number
    if (!is_numeric($task_id)) {
        $message = "<span class='error-message'>Invalid Task ID!</span>";
    } else {
        // Prepare and execute update query
        $stmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $task_id);

        if ($stmt->execute()) {
            $message = "<span class='success-message'>Task status updated successfully.</span>";
        } else {
            $message = "<span class='error-message'>Error updating task: " . $conn->error . "</span>";
        }
        $stmt->close();
    }
}

// Fetch tasks from the database
$sql = "SELECT id, description, start_date, end_date, status FROM tasks";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Task</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, sans-serif;
            background-color: #f4f5f7; /* Trello light gray background */
            color: #172b4d; /* Trello dark text */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            background: #ffffff; /* White card-like background */
            padding: 20px;
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        h1 {
            color: #0079bf; /* Trello blue */
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #ddd; /* Light border for rows */
        }

        th {
            background-color: #0079bf; /* Trello blue header */
            color: white;
        }

        tr:hover {
            background-color: #f4f5f7; /* Light gray hover effect */
        }

        .status-pending { color: red; font-weight: bold; }
        .status-inprogress { color: orange; font-weight: bold; }
        .status-completed { color: green; font-weight: bold; }

        select {
            padding: 8px;
            font-size: 1rem;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px 15px;
            background-color: #5aac44; /* Trello green button */
            color: white;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        button:hover {
            background-color: #519839; /* Darker green on hover */
        }

        .error-message {
            color: red;
            font-weight: bold;
        }

        .success-message {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update Task Status</h1>
        
        <?php if (!empty($message)) echo "<div id='message'>$message</div>"; ?>

        <table>
            <thead>
                <tr>
                    <th>Task ID</th>
                    <th>Description</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($task = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($task['id']); ?></td>
                    <td><?php echo htmlspecialchars($task['description']); ?></td>
                    <td><?php echo htmlspecialchars($task['start_date']); ?></td>
                    <td><?php echo htmlspecialchars($task['end_date']); ?></td>
                    <td class="status-<?php echo strtolower(str_replace(' ', '', htmlspecialchars($task['status']))); ?>">
                        <?php echo htmlspecialchars($task['status']); ?>
                    </td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="task_id" value="<?php echo htmlspecialchars($task['id']); ?>">
                            <select name="status">
                                <option value="Pending" <?php if ($task['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                <option value="In Progress" <?php if ($task['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                <option value="Completed" <?php if ($task['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                            </select>
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

    <?php $conn->close(); ?>
</body>
</html>
