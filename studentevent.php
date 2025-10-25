<?php
$servername = "localhost";
$username = "root";
$password = "140702";
$database = "events";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Events
$result = $conn->query("SELECT * FROM events_table ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 900px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 40px;
        }
        .event-card {
            background: #f1f1f1;
            border-left: 5px solid #007bff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        .event-title {
            color: #007bff;
            font-size: 22px;
            font-weight: bold;
        }
        .event-date {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        .btn-back {
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 0;
        }
        .btn-back:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center text-primary mb-3">Upcoming Events</h2>
    <p class="text-center text-muted mb-4">Stay updated with the latest college events. Participate and make the most of it!</p>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="event-card">
            <div class="event-title"><?= htmlspecialchars($row['title']); ?></div>
            <div class="event-date">Date: <?= htmlspecialchars($row['event_date']); ?></div>
            <p><?= htmlspecialchars($row['description']); ?></p>
        </div>
    <?php } ?>

    <div class="text-center mt-4">
        <a href="studentevents.html" class="btn btn-back px-4 py-2">Back to Events</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
