<?php
session_start();
include 'includes/db_connect.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch leave applications for the logged-in user
$query = "SELECT leave_type, start_date, end_date, reason, status FROM leaves WHERE user_id = ? ORDER BY start_date DESC";
$stmt = $conn->prepare($query);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Status</title>
    <link rel="stylesheet" href="https://p.trellocdn.com/power-up.css">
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

        h2 {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .leave-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background-color: white; /* White card-like table */
            border-radius: 8px; /* Rounded corners for table */
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        .leave-table th,
        .leave-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd; /* Light gray row borders */
        }

        .leave-table th {
            background-color: #0079bf; /* Trello blue header */
            color: white; /* White text for header */
        }

        .leave-table tr:nth-child(even) {
            background-color: #f4f5f7; /* Light gray for even rows */
        }

        .leave-table tr:hover {
            background-color: #e3e4e6; /* Slightly darker gray on hover */
        }

        .pending {
            color: orange; /* Pending status in orange */
            font-weight: bold;
        }

        .approved {
            color: green; /* Approved status in green */
            font-weight: bold;
        }

        .rejected {
            color: red; /* Rejected status in red */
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
        <h2>Leave Status</h2>

        <?php if ($result->num_rows > 0) { ?>
            <table class="leave-table">
                <thead>
                    <tr>
                        <th>Leave Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['leave_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['start_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['end_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['reason']); ?></td>
                            <td class="<?php echo strtolower(htmlspecialchars($row['status'])); ?>">
                                <?php echo isset($row['status']) ? htmlspecialchars($row['status']) : 'Pending'; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p>No leave applications found.</p>
        <?php } ?>
    </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
