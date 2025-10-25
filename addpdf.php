<?php
$servername = "localhost";
$username = "root";
$password = "140702";
$dbname = "academics";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $year = $_POST["year"];
    $subject = $_POST["subject"];
    $drive_link = $_POST["drive_link"];

    $sql = "INSERT INTO drive_links (name, year, subject, link) VALUES ('$name', '$year', '$subject', '$drive_link')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Drive link uploaded successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $sql . "<br>" . $conn->error . "');</script>";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Drive Link</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7fb;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .container {
            max-width: 600px;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            font-weight: bold;
            font-size: 1.1rem;
        }

        .btn-custom {
            background-color: #007bff;
            border-color:rgb(0, 191, 255);
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 25px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-custom:hover {
            background-color: #0056b3;
            border-color: #004085;
        }

        .button-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            font-family: bold;
            font-weight: bolder;
        }

        .btn-outline-custom {
            background-color: transparent;
            border-color:rgb(25, 101, 167);
            color:rgb(238, 159, 94);
            padding: 10px 20px;
            text-decoration: none;
            
        }

        .btn-outline-custom:hover {
            background-color: #6c757d;
            color: white;
        }

        .btn-outline-custom:focus {
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }
    </style>
</head>
<body class="bg-light">

    <div class="container">
        <h2 class="text-center mb-4">Upload Drive Link</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Submission</label>
                <input type="text" name="name" class="form-control" placeholder="Enter material" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Select Year</label>
                <select id="year" name="year" class="form-control" required onchange="updateSubjects()">
                    <option value="">-- Select Year --</option>
                    <option value="1st">1st Year</option>
                    <option value="2nd">2nd Year</option>
                    <option value="3rd">3rd Year</option>
                    <option value="4th">4th Year</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Select Subject</label>
                <select id="subject" name="subject" class="form-control" required>
                    <option value="">-- Select Subject --</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Google Drive Link</label>
                <input type="url" name="drive_link" class="form-control" placeholder="Enter Google Drive link" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-custom">Submit</button>
            </div>
        </form>

        <div class="button-container">
            <a href="academics.html" class="btn btn-outline-custom">Academics</a>
            <a href="teacher.html" class="btn btn-outline-custom">Home</a>
        </div>
    </div>

</body>
</html>
