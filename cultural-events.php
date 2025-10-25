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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 900px;
            margin-top: 50px;
        }

        h2 {
            color: #495057;
            font-weight: 600;
        }

        .card {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #007bff;
            color: white;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .form-control, .btn {
            border-radius: 0; /* Square corners */
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }

        .list-group-item {
            padding: 20px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .back-btn {
            background-color: #28a745;
            border-color: #28a745;
        }

        .back-btn:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .footer-btn {
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4">Communication Club - Event Management</h2>

        <!-- Add Event Form -->
        <div class="card mb-4">
            <div class="card-header">Add New Event</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="event_title" placeholder="Event Title" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" name="event_description" placeholder="Event Description" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <input type="datetime-local" class="form-control" name="event_time" required>
                    </div>
                    <button type="submit" name="submit_event" class="btn btn-primary w-100">Add Event</button>
                </form>
            </div>
        </div>

        <!-- Event List -->
        <h3>Upcoming Events</h3>
        <div class="list-group">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="list-group-item">
                    <strong><?= htmlspecialchars($row['event_title']) ?></strong><br>
                    <?= htmlspecialchars($row['event_description']) ?><br>
                    <small class="text-muted"><?= date('F j, Y, g:i a', strtotime($row['event_time'])) ?></small>
                    <a href="?delete_event=<?= $row['id'] ?>" class="btn btn-danger btn-sm float-end">Delete</a>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Back to Dashboard Button -->
        <div class="footer-btn">
            <a href="teacher.html" class="btn back-btn">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
