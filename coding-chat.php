<?php
$servername = "localhost";
$username = "root";
$password = "140702";
$dbname = "clubs";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$current_user = "Teacher"; // Replace this with session/user logic

if (isset($_POST['submit_chat'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $sender_type = ($current_user == "Teacher") ? "Teacher" : "Student";
    $sql = "INSERT INTO coding_chat (sender_type, chat) VALUES ('$sender_type', '$message')";
    if ($conn->query($sql) === TRUE) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

$sql = "SELECT * FROM coding_chat ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coding Club - Chat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
        }

        .chat-wrapper {
            max-width: 600px;
            height: 80vh;
            margin: 40px auto;
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .chat-header {
            background-color: #198754;
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: bold;
            font-size: 20px;
        }

        .chat-box {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .message {
            max-width: 75%;
            padding: 10px 15px;
            border-radius: 20px;
            margin-bottom: 10px;
            word-wrap: break-word;
            font-size: 15px;
        }

        .our-message {
            background-color: #dcf8c6;
            align-self: flex-end;
            border-bottom-right-radius: 0;
        }

        .other-message {
            background-color: #f1f0f0;
            align-self: flex-start;
            border-bottom-left-radius: 0;
        }

        .sender-label {
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 3px;
            color: #6c757d;
        }

        .chat-input {
            padding: 10px 15px;
            border-top: 1px solid #ddd;
            background-color: #f8f9fa;
        }

        .chat-input form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chat-input input[type="text"] {
            flex-grow: 1;
            padding: 10px 15px;
            border-radius: 25px;
            border: 1px solid #ccc;
            outline: none;
        }

        .chat-input button {
            background-color: #198754;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 50%;
            cursor: pointer;
        }

        .chat-input button:hover {
            background-color: #146c43;
        }
    </style>
</head>
<body>

<div class="chat-wrapper">
    <div class="chat-header">Coding Club - Chat</div>
    <div class="chat-box" id="chatBox">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="message <?= ($row['sender_type'] == 'Teacher') ? 'our-message' : 'other-message' ?>">
                <div class="sender-label"><?= $row['sender_type']; ?></div>
                <?= htmlspecialchars($row['chat']); ?>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="chat-input">
        <form method="POST">
            <input type="text" name="message" placeholder="Type your message..." required>
            <button type="submit" name="submit_chat"><i class="fas fa-paper-plane"></i></button>
        </form>
    </div>
</div>

<script>
    // Auto scroll to bottom on load
    const chatBox = document.getElementById("chatBox");
    chatBox.scrollTop = chatBox.scrollHeight;
</script>

<!-- Font Awesome Icon for send button -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<div class="d-flex justify-content-center mt-4">
    <a href="teacher.html" class="btn btn-success back-btn">Back to Dashboard</a>
</div>

</body>
</html>
