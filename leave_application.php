<?php
session_start();
include 'includes/db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

// Handle leave status update (Approve/Reject)
if (isset($_GET['leave_id']) && isset($_GET['status'])) {
    $leave_id = intval($_GET['leave_id']);
    $status = $_GET['status'];

    if (in_array($status, ['Approved', 'Rejected'])) {
        $stmt = $conn->prepare("UPDATE leaves SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $leave_id);
        if ($stmt->execute()) {
            $_SESSION['success'] = "Leave status updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update leave status.";
        }
        $stmt->close();
        header("Location: leave_application.php");
        exit();
    }
}

// Fetch leave applications
$query = "SELECT id, user_id, username, email, leave_type, start_date, end_date, reason, status FROM leaves ORDER BY id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Applications</title>
    <style>
        /* General Body Styles */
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
            font-size: 1.5rem;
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

        .header {
            background-color: #c8e6c9; /* Light green header */
            padding: 15px;
            border-radius: 8px;
            text-align: right;
            font-weight: bold;
        }

        h2 {
            text-align: center;
            margin-top: 20px;
        }

        /* Alerts */
        .alert {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }

        .success { background-color: #4caf50; color: white; }
        .error { background-color: #f44336; color: white; }

        /* Table Styles */
        .leave-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white; /* White table background */
            border-radius: 8px; /* Rounded corners for table */
            overflow: hidden; /* Ensure rounded corners are applied properly */
        }

        .leave-table th,
        .leave-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd; /* Light gray row borders */
            text-align: center;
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

        /* Status Styles */
        .status-pending { color: orange; font-weight: bold; }
        .status-approved { color: green; font-weight: bold; }
        .status-rejected { color: red; font-weight: bold; }

        .action-link {
            color: #0079bf;
            font-weight: bold;
        }

        .approve { color: green; }
        .reject { color: red; }
    </style>
</head>
<body>

    
    <div class="sidebar">
        <h2>Task Management</h2>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="create_task.php">Create Task</a>
        <a href="manage_task.php">Manage Task</a>
        <a href="task_report.php">Task Assignment Report</a>
        <a href="leave_application.php">Leave Applications</a>
        <a href="logout.php">Logout</a>
    </div>

    
    <div class="main-content">
        <div class="header">
            Email: admin@gmail.com | Name: Admin
        </div>

        <h2 style="text-align:center; margin-top:20px;">All Leave Applications</h2>

        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="alert success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert error">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <table class="leave-table">
            <tr>
                <th>S.No</th>
                <th>User</th>
                <th>Email</th>
                <th>Leave Type</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            $sno = 1;
            while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $sno++; ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['leave_type']); ?></td>
                    <td><?php echo htmlspecialchars($row['start_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['end_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['reason']); ?></td>
                    <td class="status-<?php echo strtolower($row['status']); ?>">
                        <?php echo htmlspecialchars($row['status']); ?>
                    </td>
                    <td>
                        <?php if ($row['status'] === 'Pending') { ?>
                            <a href="leave_application.php?leave_id=<?php echo $row['id']; ?>&status=Approved" class="action-link approve">Approve</a> |
                            <a href="leave_application.php?leave_id=<?php echo $row['id']; ?>&status=Rejected" class="action-link reject">Reject</a>
                        <?php } else {
                            echo htmlspecialchars($row['status']);
                        } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>

<?php
$conn->close();
?>
