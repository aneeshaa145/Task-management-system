<?php
session_start();
include 'includes/db_connect.php';

// Fetch tasks from the database
$query = "SELECT * FROM todo_list WHERE user_id = ? ORDER BY id DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

// Handle adding a new task
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['addTask'])) {
    $title = $_POST['title'];
    $sql = "INSERT INTO todo_list (user_id, title, status) VALUES (?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $_SESSION['user_id'], $title);
    $stmt->execute();
    header("Location: todo_list.php");
    exit();
}

// Handle task status update via AJAX
if (isset($_POST['updateStatus'])) {
    $taskId = $_POST['taskId'];
    $status = $_POST['status'];
    $sql = "UPDATE todo_list SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $taskId);
    $stmt->execute();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f5f7; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 50px auto; background: #fff; padding: 20px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); }
        h2 { text-align: center; }
        .task { display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #ddd; }
        .task h3 { margin: 0; flex-grow: 1; }
        .task input[type="checkbox"] { margin-right: 10px; }
        .task a { text-decoration: none; padding: 5px 10px; color: white; border-radius: 5px; }
        .edit { background: #0079bf; }
        .delete { background: #d9534f; }
        .delete:hover { background: #c9302c; }
        form { display: flex; margin-bottom: 20px; }
        input[type="text"] { flex-grow: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #5aac44; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 5px; }
        button:hover { background: #519839; }
    </style>
</head>
<body>

<div class="container">
    <h2>To-Do List</h2>

    <!-- Add Task Form -->
    <form method="POST">
        <input type="text" name="title" placeholder="Enter Task" required>
        <button type="submit" name="addTask">Add Task</button>
    </form>

    <!-- Task List -->
    <?php while ($task = $result->fetch_assoc()): ?>
        <div class="task">
            <input type="checkbox" class="task-checkbox" data-id="<?= $task['id']; ?>"
                <?= ($task['status'] == 'completed') ? 'checked' : ''; ?>>
            <h3><?= htmlspecialchars($task['title']); ?></h3>
            <a href="edit.php?id=<?= $task['id']; ?>" class="edit">Edit</a>
            <a href="delete.php?id=<?= $task['id']; ?>" class="delete" onclick="return confirm('Are you sure you want to delete this task?');">Delete</a>
        </div>
    <?php endwhile; ?>
</div>

<script>
// Update task status on checkbox change
document.querySelectorAll('.task-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function () {
        let taskId = this.getAttribute('data-id');
        let status = this.checked ? 'completed' : 'pending';

        fetch('todo_list.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `updateStatus=true&taskId=${taskId}&status=${status}`
        }).then(response => response.text()).then(data => console.log(data));
    });
});
</script>

</body>
</html>
