<?php
$servername = "localhost";
$username = "root";
$password = "140702";
$database = "placement_system";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $resume_link = $_POST['resume_link'];

    $sql = "INSERT INTO resume (title, resume_link) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $title, $resume_link);

    if ($stmt->execute()) {
        echo "<script>alert('Resume link added successfully!');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Fetch resumes
$resumes = $conn->query("SELECT * FROM resume ORDER BY id DESC");
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Resume Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #f0f4f7, #e2ebf0);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .form-card, .resume-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            font-weight: bold;
            color: #0d6efd;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .btn-success {
            background-color: #198754;
        }

        .btn-success:hover {
            background-color: #157347;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center mb-5">
            <div class="col-md-6">
                <div class="form-card p-4">
                    <h3 class="text-center form-title mb-4">Upload Resume Link</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Resume Link</label>
                            <input type="url" name="resume_link" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Upload</button>
                    </form>
                </div>
            </div>
        </div>

        <h4 class="text-center mb-4">Uploaded Resumes</h4>
        <div class="row">
            <?php while ($row = $resumes->fetch_assoc()) { ?>
                <div class="col-md-4 mb-4">
                    <div class="resume-card p-3">
                        <h5><?= htmlspecialchars($row['title']); ?></h5>
                        <a href="<?= htmlspecialchars($row['resume_link']); ?>" target="_blank" class="btn btn-success mt-2">View Resume</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    </div>
    </div>

    <div class="text-center mt-4">
        <a href="teacher.html" class="btn btn-danger">Back to Dashboard</a>
    </div>
</body>
</html>

</div>
</body>
</html>
