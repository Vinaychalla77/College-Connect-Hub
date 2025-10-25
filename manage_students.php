<?php
$servername = "localhost";
$username = "root";
$password = "140702";
$database = "attendance";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$year_table = isset($_POST['year']) ? $_POST['year'] : "1styear";

// Handle Adding Students
if (isset($_POST['add_students'])) {
    $count = $_POST['student_count'];
    for ($i = 0; $i < $count; $i++) {
        $roll = $_POST["roll_number"][$i];
        $name = $_POST["name"][$i];
        $sql = "INSERT INTO `$year_table` (roll_number, name) VALUES ('$roll', '$name')";
        $conn->query($sql);
    }
}

// Handle Removing Student
if (isset($_POST['remove_student'])) {
    $roll_to_remove = $_POST['roll_remove'];

    // Delete the student
    $sql = "DELETE FROM `$year_table` WHERE roll_number = '$roll_to_remove'";
    $conn->query($sql);

    // Reset sno numbering
    $conn->query("SET @count = 0");
    $conn->query("UPDATE `$year_table` SET sno = @count:= @count + 1");
    $conn->query("ALTER TABLE `$year_table` AUTO_INCREMENT = 1");
}

// Fetch Students
$students = $conn->query("SELECT * FROM `$year_table` ORDER BY sno ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }

        .container {
            margin-top: 20px;
        }

        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }

        .btn-custom {
            background: #007bff;
            color: white;
        }

        .btn-custom:hover {
            background: #0056b3;
        }
    </style>
</head>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container py-5">
        <h2 class="text-center mb-4">Manage Students</h2>

        <!-- Select Year -->
        <form method="POST" class="mb-4">
  <div class="row align-items-end g-2">
    <div class="col-md-4 col-sm-6">
      <label class="form-label">Select Year:</label>
      <select name="year" class="form-select form-select-sm" required>
        <option value="1styear">1st Year</option>
        <option value="2ndyear">2nd Year</option>
        <option value="3rdyear">3rd Year</option>
        <option value="4thyear">4th Year</option>
      </select>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn btn-primary btn-sm mt-2">Load</button>
    </div>
  </div>
</form> 



        <!-- Add Students -->
        <form method="POST" class="card p-4 mb-4">
            <input type="hidden" name="year" value="<?php echo $year_table; ?>">

            <div class="row g-2 align-items-center mb-3">
                <div class="col-md-6 col-sm-12">
                    <label class="form-label">Number of Students to Add:</label>
                    <select name="student_count" class="form-select" id="student_count">
                        <option value="1">1</option>
                        <option value="10">10</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>

            <!-- Centered Generate Fields Button -->
            <div class="d-flex justify-content-center mb-3">
                <button type="button" class="btn btn-success px-4 py-2" onclick="generateFields()">Generate Fields</button>
            </div>


            <div id="student_fields" class="mt-0"></div>

            <div class="d-flex justify-content-center">
                <button type="submit" name="add_students" class="btn btn-primary mt-3">Add Students</button>
            </div>
        </form>

<!-- Remove Student -->
<form method="POST" class="card p-4 mb-4">
  <input type="hidden" name="year" value="<?php echo $year_table; ?>">
  <div class="row align-items-end g-2">
    <div class="col-md-4 col-sm-6">
      <label class="form-label">Remove Student (Enter Roll Number):</label>
      <input type="text" name="roll_remove" class="form-control form-control-sm" required>
    </div>
    <div class="col-auto">
      <button type="submit" name="remove_student" class="btn btn-danger btn-sm mt-2">Remove</button>
    </div>
  </div>
</form>

        <!-- Display Student List -->
        <div class="card p-4">
            <h4>Students List (<?php echo ucfirst($year_table); ?>)</h4>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>S.No</th>
                            <th>Roll Number</th>
                            <th>Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $students->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['sno']; ?></td>
                                <td><?php echo $row['roll_number']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="text-center mt-4">
  <a href="teacher.html" class="btn btn-outline-danger btn-sm px-4">
    <i class="bi bi-house-door-fill me-2"></i>Home
  </a>
</div>

    </div>

    <!-- JavaScript for Generating Fields -->
    <script>
        function generateFields() {
            let count = document.getElementById("student_count").value;
            let fieldsDiv = document.getElementById("student_fields");
            fieldsDiv.innerHTML = "";

            for (let i = 0; i < count; i++) {
  fieldsDiv.innerHTML += `
    <div class="row g-2 mb-2">
      <div class="col-md-5">
        <input type="text" name="roll_number[]" class="form-control form-control-sm" placeholder="Roll Number" required>
      </div>
      <div class="col-md-5">
        <input type="text" name="name[]" class="form-control form-control-sm" placeholder="Student Name" required>
      </div>
    </div>
  `;
}

        }
    </script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php $conn->close(); ?>