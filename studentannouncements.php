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

// Fetch Announcements
$result = $conn->query("SELECT * FROM announcements_table ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Announcements</title>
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
        .announcement-card {
            background: #f1f1f1;
            border-left: 5px solid #007bff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        .announcement-title {
            color: #007bff;
            font-size: 20px;
            font-weight: bold;
        }
        .text-muted small {
            font-size: 13px;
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
    <h2 class="text-center text-primary mb-3">Latest Announcements</h2>
    <p class="text-center text-muted mb-4">Stay informed with the latest announcements from the college.</p>

    <div class="announcement-list">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="announcement-card">
                <h5 class="announcement-title"><?= htmlspecialchars($row['title']); ?></h5>
                <p><?= htmlspecialchars($row['description']); ?></p>
                <p class="text-muted"><small>Posted on: <?= htmlspecialchars($row['created_at']); ?></small></p>
            </div>
        <?php } ?>
    </div>

    <div class="text-center mt-4">
        <a href="studentevents.html" class="btn btn-back px-4 py-2">Back to Event</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
