<?php
$servername = "localhost";
$username = "root";
$password = "140702";
$database = "attendance";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$attendance_records = [];
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $year = $_POST['year'];
    $roll_number = $_POST['roll_number'];

    // Determine the attendance table based on the selected year
    $attendance_table = "";
    switch ($year) {
        case '1styear':
            $attendance_table = "1styearattendance";
            break;
        case '2ndyear':
            $attendance_table = "2ndyearattendance";
            break;
        case '3rdyear':
            $attendance_table = "3rdyearattendance";
            break;
        case '4thyear':
            $attendance_table = "4thyearattendance";
            break;
        default:
            $error = "Invalid year selected.";
    }

    if (empty($error)) {
        $stmt = $conn->prepare("SELECT roll_number, date, status FROM `$attendance_table` WHERE roll_number = ?");
        $stmt->bind_param("s", $roll_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $attendance_records[] = $row;
            }
        } else {
            $error = "No attendance records found for Roll Number: $roll_number in $year.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #eef2f7;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 60px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        .btn-custom {
            background-color: #007bff;
            color: #fff;
            font-weight: 500;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
        .header-text {
            font-weight: 700;
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-5 header-text">🎓 Student Attendance Portal</h2>

    <div class="card p-4 mb-4">
        <form method="POST" action="">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="year" class="form-label">Select Year:</label>
                    <select name="year" id="year" class="form-select" required>
                        <option value="">--Select Year--</option>
                        <option value="1styear" <?= isset($year) && $year == "1styear" ? "selected" : "" ?>>1st Year</option>
                        <option value="2ndyear" <?= isset($year) && $year == "2ndyear" ? "selected" : "" ?>>2nd Year</option>
                        <option value="3rdyear" <?= isset($year) && $year == "3rdyear" ? "selected" : "" ?>>3rd Year</option>
                        <option value="4thyear" <?= isset($year) && $year == "4thyear" ? "selected" : "" ?>>4th Year</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="roll_number" class="form-label">Roll Number:</label>
                    <input type="text" name="roll_number" id="roll_number" class="form-control" value="<?= isset($roll_number) ? htmlspecialchars($roll_number) : '' ?>" required>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <button type="submit" class="btn btn-custom">View Attendance</button>
              
            </div>
        </form>
    </div>

    <?php if (!empty($attendance_records)): ?>
        <div class="card p-4">
            <h5 class="mb-3">📋 Attendance Records for Roll Number: <strong><?= htmlspecialchars($roll_number) ?></strong></h5>
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendance_records as $record): ?>
                        <tr>
                            <td><?= htmlspecialchars($record['date']) ?></td>
                            <td><?= htmlspecialchars($record['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif (!empty($error)): ?>
        <div class="alert alert-danger mt-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
</div>
<div class="d-flex justify-content-center mt-4">
    <a href="student.html" class="btn btn-success px-4 py-2" style="border-radius: 0;">Back to Dashboard</a>
</div>

</body>
</html>
