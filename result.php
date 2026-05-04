<?php
session_start();
include 'db.php';
$correct = 0;
$wrong = 0;
for ($i=1; $i<=10; $i++) {
    $answer = $_POST["answer$i"] ?? '';
    $correctAnswer = $_POST["correct$i"] ?? '';
    if ($answer == $correctAnswer) $correct++;
    else $wrong++;
}
$score = $correct * 10;
$grade = ($score >= 80) ? "Gold" : (($score >= 50) ? "Silver" : "Bronze");
$username = $_SESSION['username'] ?? 'Guest';
$stmt = $conn->prepare("INSERT INTO results (username, score, correct, wrong, grade) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("siiis", $username, $score, $correct, $wrong, $grade);
$stmt->execute();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Quiz Result</h2>
<p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
<p><strong>Correct:</strong> <?php echo $correct; ?></p>
<p><strong>Wrong:</strong> <?php echo $wrong; ?></p>
<p><strong>Score:</strong> <?php echo $score; ?></p>
<p><strong>Grade:</strong> <?php echo $grade; ?></p>
<a href="history.php" class="btn-history">View All Results</a>
</div>
</body>
</html>