<?php
$servername = "localhost";
$username = "root";
$password = "140702";
$dbname = "library";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$books = $conn->query("SELECT book_name, author_name, category, copies FROM books");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .main-container {
            margin-top: 50px;
        }
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .header-section h2 {
            font-weight: 700;
            color: #343a40;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.06);
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .form-control {
            border-radius: 8px;
        }
        .btn-back {
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container main-container">
    <div class="header-section">
        <h2>📘 Library Book List</h2>
        <a href="" class="btn btn-outline-primary btn-back">🔙 Back to Dashboard</a>
    </div>

    <div class="card p-4">
        <input type="text" id="searchBook" class="form-control mb-4" placeholder="🔍 Search by book name, author or category...">

        <div class="table-responsive">
            <table class="table table-hover text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Book Name</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Copies</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="bookTable">
                    <?php while ($row = $books->fetch_assoc()) {
                        $bookName = $row['book_name'] ?? "Unknown";
                        $authorName = $row['author_name'] ?? "Unknown";
                        $category = $row['category'] ?? "Unknown";
                        $copies = $row['copies'] ?? 0;
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($bookName); ?></td>
                            <td><?= htmlspecialchars($authorName); ?></td>
                            <td><?= htmlspecialchars($category); ?></td>
                            <td><?= $copies; ?></td>
                            <td>
                                <?php if ($copies > 0): ?>
                                    <span class="badge bg-success">Available</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Not Available</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $("#searchBook").on("keyup", function () {
            var value = $(this).val().toLowerCase();
            $("#bookTable tr").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    });
</script>
<div class="d-flex justify-content-center mt-4">
    <a href="student.html" class="btn btn-success px-4 py-2" style="border-radius: 0;">Back to Dashboard</a>
</div>

</body>
</html>

<?php $conn->close(); ?>
