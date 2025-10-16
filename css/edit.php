<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_GET['id'])) {
    header("Location: todo_list.php");
    exit();
}

$taskId = $_GET['id'];

$sql = "SELECT title FROM todo_list WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $taskId, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$task = $result->fetch_assoc();

if (!$task) {
    header("Location: todo_list.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $sql = "UPDATE todo_list SET title = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $title, $taskId);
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
    <title>Edit Task</title>
    
    <style>
        /* General Styles */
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

        .edit-container {
            background-color: #ffffff; /* White card-like background */
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            padding: 20px;
            width: 400px;
            text-align: center;
        }

        .edit-container h2 {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .edit-container form {
            display: flex;
            flex-direction: column;
        }

        .edit-container input[type="text"] {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 1rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .edit-container button {
            background-color: #5aac44; /* Trello green button */
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease-in-out;
        }

        .edit-container button:hover {
            background-color: #519839; /* Darker green on hover */
        }

        .edit-container a {
            text-decoration: none;
            background-color: #0079bf; /* Trello blue */
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            margin-top: 10px;
        }

        .edit-container a:hover {
            background-color: #026aa7; /* Darker blue on hover */
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <h2>Edit Task</h2>
        <form method="POST">
            <input type="text" name="title" value="<?= htmlspecialchars($task['title']); ?>" required>
            <button type="submit">Update</button>
        </form>
        <a href="todo_list.php">Cancel</a>
    </div>
</body>
</html>
