<?php
session_start();


error_reporting(E_ALL);
ini_set('display_errors', 1);


$conn = new mysqli("localhost", "root", "", "tms_db");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user'] ?? '';
    $description = $_POST['description'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';

    // Validate Fields
    if (empty($user_id) || empty($description) || empty($start_date) || empty($end_date)) {
        die("All fields are required!");
    }

    
    $stmt = $conn->prepare("INSERT INTO tasks (user_id, description, start_date, end_date) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare statement failed: " . $conn->error);
    }

    $stmt->bind_param("isss", $user_id, $description, $start_date, $end_date);

    if ($stmt->execute()) {
        echo "<script>alert('Task created successfully!'); window.location.href='create_task.php';</script>";
    } else {
        die("Error inserting task: " . $stmt->error);
    }

 
    $stmt->close();
    $conn->close();
}
?>
