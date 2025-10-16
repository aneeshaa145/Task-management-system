<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_GET['id'])) {
    header("Location: todo_list.php");
    exit();
}

$taskId = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "DELETE FROM todo_list WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $taskId, $_SESSION['user_id']);
    $stmt->execute();
    header("Location: todo_list.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Task</title>
    <!-- Link to Trello's base stylesheet -->
    <link rel="stylesheet" href="https://p.trellocdn.com/power-up.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f5f7; /* Trello light gray background */
            color: #172b4d; /* Trello dark text */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .delete-container {
            background-color: #ffffff; /* White card-like background */
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            padding: 20px;
            width: 400px;
            text-align: center;
        }

        .delete-container h2 {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .delete-container form {
            display: flex;
            justify-content: space-between;
        }

        .delete-container button {
            background-color: #d9534f; /* Trello red for danger actions */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }

        .delete-container button:hover {
            background-color: #c9302c; /* Darker red on hover */
        }

        .delete-container a {
            text-decoration: none;
            background-color: #0079bf; /* Trello blue for primary actions */
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
        }

        .delete-container a:hover {
            background-color: #026aa7; /* Darker blue on hover */
        }
    </style>
</head>
<body>
    <div class="delete-container">
        <h2>Are you sure you want to delete this task?</h2>
        <form method="POST">
            <button type="submit">Yes, Delete</button>
            <a href="manage_task.php">Cancel</a>
        </form>
    </div>
</body>
</html>
