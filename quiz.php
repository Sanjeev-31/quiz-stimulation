<?php
session_start();
include 'db.php';
if (!isset($_SESSION['quiz_id'])) {
    header("Location: quiz_select.php");
    exit;
}
$_SESSION['username'] = $_POST['username'] ?? 'Guest';
$quiz_id = $_SESSION['quiz_id'];
$result = $conn->query("SELECT * FROM questions WHERE quiz_id = $quiz_id LIMIT 10");
?>
<!DOCTYPE html>
<html>
<head>
<title>Computer Networks Quiz</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Computer Networks Quiz</h2>
<form action="result.php" method="post">
<?php
$qno = 1;
while ($row = $result->fetch_assoc()):
?>
<div class="question-box">
    <p><?php echo $qno . ". " . htmlspecialchars($row['question']); ?></p>
    <select name="answer<?php echo $qno; ?>" required>
        <option value="">-- Select your answer --</option>
        <?php for ($i=1; $i<=4; $i++): ?>
            <option value="<?php echo $i; ?>"><?php echo htmlspecialchars($row['option'.$i]); ?></option>
        <?php endfor; ?>
    </select>
    <input type="hidden" name="correct<?php echo $qno; ?>" value="<?php echo $row['correct_option']; ?>">
</div>
<?php
$qno++;
endwhile;
?>
<button type="submit">Submit Quiz</button>
</form>
</div>
</body>
</html>