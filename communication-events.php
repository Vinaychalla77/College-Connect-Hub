<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "140702";
$dbname = "clubs";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add event functionality
if (isset($_POST['submit_event'])) {
    $event_title = mysqli_real_escape_string($conn, $_POST['event_title']);
    $event_description = mysqli_real_escape_string($conn, $_POST['event_description']);
    $event_time = mysqli_real_escape_string($conn, $_POST['event_time']);

    // Insert the event into the database
    $sql = "INSERT INTO communication_events (event_title, event_description, event_time) 
            VALUES ('$event_title', '$event_description', '$event_time')";

    if ($conn->query($sql) === TRUE) {
        // Redirect to the same page to prevent form resubmission on refresh
        header("Location: " . $_SERVER['PHP_SELF']);
        exit; // Stop further script execution after the redirect
    } else {
        echo "Error: " . $conn->error;
    }
}

// Delete event functionality
if (isset($_GET['delete_event'])) {
    $event_id = $_GET['delete_event'];

    $sql = "DELETE FROM communication_events WHERE id=$event_id";

    if ($conn->query($sql) === TRUE) {
        echo "Event deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Get all events
$sql = "SELECT * FROM communication_events";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Communication Club - Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 800px;
            margin-top: 50px;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .form-control, .btn {
            border-radius: 20px;
        }
        .list-group-item {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .list-group-item:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        h2 {
            font-weight: bold;
            color: #007bff;
        }
        h3 {
            color: #495057;
            margin-bottom: 20px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4">Communication Club - Event Management</h2>

        <!-- Add Event Form -->
        <form method="POST" class="mb-4">
            <div class="mb-3">
                <input type="text" class="form-control" name="event_title" placeholder="Event Title" required>
            </div>
            <div class="mb-3">
                <textarea class="form-control" name="event_description" placeholder="Event Description" required></textarea>
            </div>
            <div class="mb-3">
                <input type="datetime-local" class="form-control" name="event_time" required>
            </div>
            <button type="submit" name="submit_event" class="btn btn-primary w-100">Add Event</button>
        </form>

        <!-- Event List -->
        <h3>Upcoming Events</h3>
        <ul class="list-group">
            <?php while ($row = $result->fetch_assoc()): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?= htmlspecialchars($row['event_title']); ?></strong><br>
                        <p><?= htmlspecialchars($row['event_description']); ?></p>
                        <small class="text-muted"><?= htmlspecialchars($row['event_time']); ?></small>
                    </div>
                    <a href="?delete_event=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
    <div class="d-flex justify-content-center mt-5" style="border-radius: none;">
    <a href="teacher.html" class="btn btn-success back-btn">Back to Dashboard</a>
</div>

</body>
</html>
