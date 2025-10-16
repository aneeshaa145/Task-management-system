<?php
include 'includes/db_connect.php';

// Fetch task report from database
$query = "SELECT users.id, users.name, COUNT(tasks.id) AS total_tasks 
          FROM users 
          LEFT JOIN tasks ON users.id = tasks.user_id 
          GROUP BY users.id, users.name";
$result = $conn->query($query);

if (!$result) {
    echo "Error fetching data: " . $conn->error;
    exit();
}

// Check if download is requested
if (isset($_GET['download'])) {
    // Set headers for CSV file download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="task_report.csv"');

    // Open output stream
    $output = fopen("php://output", "w");

    // Add CSV headers
    fputcsv($output, ['User ID', 'User Name', 'Number of Tasks']);

    // Fetch data again 
    $result->data_seek(0); // Reset the result pointer
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }

    
    fclose($output);
    exit(); 
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Report</title>
    <style>
        /* General Reset */
        body, html {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Fullscreen Container */
        .ui {
            display: grid;
            grid-template-rows: auto 1fr; /* App bar, lists section */
            height: 100vh;
        }

        /* App Bar */
        .app-bar {
            background-color: #0079bf; /* Trello blue */
            color: white;
            padding: 10px;
            font-size: 1.2em;
        }

        /* Lists Section */
        .lists {
            display: flex;
            flex-direction: row;
            gap: 10px;
            padding: 10px;
            overflow-x: auto; /* Horizontal scrolling for overflow */
            background-color: #f4f5f7; /* Light gray background */
        }

        /* Individual List */
        .list {
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            width: 300px; /* Fixed width for each list */
            display: flex;
            flex-direction: column;
        }

        .list header {
            background-color: #ebecf0; /* Light gray header */
            padding: 10px;
            font-weight: bold;
        }

        .list ul {
            list-style-type: none;
            margin: 0;
            padding: 10px;
            flex-grow: 1; /* Allow cards to grow dynamically */
        }

        .list ul li {
            background-color: #ffffff; /* White cards */
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 3px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .list footer {
            background-color: #ebecf0; /* Footer matches header */
            padding: 10px;
        }

        .menu-btn {
            background-color: #0079bf;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="ui">
    <div class="app-bar">
        Task Assignment Report
    </div>

    <div class="lists">
        <?php
        $result->data_seek(0); // Reset the result pointer
        while ($row = $result->fetch_assoc()): ?>
            <div class="list">
                <header>
                    <?php echo htmlspecialchars($row['name']); ?>
                </header>
                <ul>
                    <li>User ID: <?php echo $row['id']; ?></li>
                    <li>Total Tasks: <?php echo $row['total_tasks']; ?></li>
                </ul>
                <footer>
                    <a href="?download=true" class="menu-btn">Download Report</a>
                </footer>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
