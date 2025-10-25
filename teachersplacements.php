<?php
$servername = "localhost";
$username = "root";
$password = "140702";
$database = "placement_system";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_job'])) {
    $company_name = htmlspecialchars(trim($_POST['company_name']));
    $job_role = htmlspecialchars(trim($_POST['job_role']));
    $skills = htmlspecialchars(trim($_POST['skills']));
    $apply_link = filter_var(trim($_POST['apply_link']), FILTER_SANITIZE_URL);
    $description = htmlspecialchars(trim($_POST['Description']));  // Make sure the form input name is 'Description'

    // Check if the necessary fields are not empty
    if ($company_name && $job_role && $skills && $apply_link && $description) {
        $stmt = $conn->prepare("INSERT INTO placements (company_name, job_role, skills, apply_link, Description) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $company_name, $job_role, $skills, $apply_link, $description);

        if ($stmt->execute()) {
            // Redirect to avoid form resubmission
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Please fill all fields!');</script>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_job'])) {
    $delete_id = (int)$_POST['delete_id'];

    $stmt = $conn->prepare("DELETE FROM placements WHERE id = ?");
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        echo "<script>alert('Job posting deleted successfully!'); window.location.href='';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
}

$result = $conn->query("SELECT * FROM placements ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #F3F4F6;
            color: #333;
        }

        .container {
            max-width: 900px;
            background-color: #FFFFFF;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #2F4F4F;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        h4 {
            color: #444444;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .table {
            background-color: #FFFFFF;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .table th, .table td {
            text-align: center;
            padding: 12px;
        }

        .table-dark {
            background-color: #2F4F4F;
            color: white;
        }

        .btn {
            font-weight: bold;
            border-radius: 8px;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }

        .btn-light {
            background-color: #007BFF;
            color: white;
            border: none;
            display: inline-block;
        }

        .btn-light:hover {
            background-color: #0056b3;
            color: white;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
            border: none;
            display: inline-block;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-back {
            background-color: #28a745;
            color: white;
            border: none;
            display: inline-block;
        }

        .btn-back:hover {
            background-color: #218838;
        }

        /* Centering the buttons */
        .btn-container {
            display: flex;
            justify-content: center;
            gap: 10px; /* space between buttons */
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center">Manage Events</h2>

    <!-- Form to add job -->
    <form action="" method="POST" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Company name</label>
            <input type="text" name="company_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="Description" class="form-control" required></textarea>  <!-- Ensure this input name matches the database column -->
        </div>
        <div class="mb-3">
            <label class="form-label">Job Role</label>
            <input type="text" name="job_role" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Skills</label>
            <textarea name="skills" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Apply Link</label>
            <input type="text" name="apply_link" class="form-control" required>
        </div>

        <!-- Centered buttons -->
        <div class="btn-container">
            <button type="submit" name="add_job" class="btn btn-primary">Add Job</button>
        </div>
    </form>

    <h4 class="mb-3">Upcoming Events</h4>
    <table class="table table-dark table-striped">
        <thead>
            <tr>
                <th>Company Name</th>
                <th>Job Role</th>
                <th>Description</th>
                <th>Skills</th>
                <th>Apply Link</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['company_name']; ?></td>
                    <td><?= $row['job_role']; ?></td>
                    <td><?= $row['Description']; ?></td>
                    <td><?= $row['skills']; ?></td>
                    <td><?= $row['apply_link']; ?></td>
                    <td>
                        <form action="" method="POST" class="d-inline">
                            <input type="hidden" name="delete_id" value="<?= $row['id']; ?>">
                            <button type="submit" name="delete_job" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Centered back button -->
    <div class="btn-container">
        <a href="teacher.html" class="btn btn-back mt-3">Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
