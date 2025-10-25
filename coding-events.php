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
    $sql = "INSERT INTO coding_events (event_title, event_description, event_time) 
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

    $sql = "DELETE FROM coding_events WHERE id=$event_id";

    if ($conn->query($sql) === TRUE) {
        echo "Event deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Get all events
$sql = "SELECT * FROM coding_events";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Announcements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #ffebf0;
            color: black;
        }
        .container {
            max-width: 800px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .btn-danger {
            font-size: 14px;
            padding: 5px 10px;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            padding: 10px 20px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            padding: 10px 20px;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        h2, h4 {
            color: #333;
            font-weight: bold;
        }
        table {
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            text-align: center;
        }
        .highlight {
            background-color: #ffeb3b;
            font-weight: bold;
        }
        .emoji {
            font-size: 1.5em;
        }
        .button-container {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center">📢 Manage Announcements</h2>

    <form action="" method="POST" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Announcement Title 📝</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description 📖</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="button-container">
            <button type="submit" class="btn btn-primary">Add Announcement</button>
        </div>
    </form>

    <h4 class="mb-3">🔔 Recent Announcements</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr class="highlight">
                    <td><?= $row['title']; ?></td>
                    <td><?= $row['announcement_date']; ?></td>
                    <td>
                        <a href="?delete=<?= $row['id']; ?>" class="btn btn-danger emoji" onclick="return confirm('Are you sure you want to delete this event?');">❌ Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="button-container mt-3">
        <a href="teacher.html" class="btn btn-secondary">🔙 Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
