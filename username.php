<?php
session_start();
if (!isset($_SESSION['quiz_id'])) {
    header("Location: quiz_select.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Enter Username</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Enter Your Name</h2>
<form action="quiz.php" method="post">
    <input type="text" name="username" placeholder="Your Name" required>
    <button type="submit">Start Quiz</button>
</form>
</div>
</body>
</html>