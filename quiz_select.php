<?php
session_start();
include 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quiz_id = $_POST['quiz_id'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM questions WHERE quiz_id = ? LIMIT 1");
    $stmt->bind_param("i", $quiz_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['quiz_id'] = $quiz_id;
        header("Location: username.php");
        exit;
    } else {
        $message = "Quiz ID not found. Enter a valid ID.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Select Quiz</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Select Quiz</h2>
<?php if ($message) echo "<p style='color:#ff4444;'>$message</p>"; ?>
<form method="post">
    <label>Enter Quiz ID:</label>
    <input type="number" name="quiz_id" required>
    <button type="submit">Proceed</button>
</form>
</div>
</body>
</html>