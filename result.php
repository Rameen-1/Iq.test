<?php
include 'db.php'; // your mysqli connect
 
$score = 0;
$total = 0;
 
// fetch all questions & compare
$res = $conn->query("SELECT id, correct_answer FROM questions");
if (!$res) {
    die("DB error: " . $conn->error);
}
 
while ($row = $res->fetch_assoc()) {
    $qid   = $row['id'];
    $correct = $row['correct_answer'];      // "A","B","C","D"
    $user    = $_POST["q{$qid}"] ?? '';      // should be "A"–"D"
    if ($user === $correct) {
        $score++;
    }
    $total++;
}
 
$percent = round(($score/$total)*100);
 
if ($percent >= 90) {
    $feedback = "🧠 Genius Level! Exceptional logic and problem-solving.";
} elseif ($percent >= 70) {
    $feedback = "💡 Above Average! Strong cognitive abilities.";
} elseif ($percent >= 50) {
    $feedback = "🙂 Average IQ. Solid reasoning with room to grow.";
} else {
    $feedback = "🔍 Below Average. Practice puzzles and logic games to improve!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>IQ Score</title>
  <link rel="stylesheet" href="style.css">
  <script>
    function copyResult() {
      const text = `My IQ Test Score: <?= $score ?>/<?= $total ?> — <?= addslashes($feedback) ?>.`;
      navigator.clipboard.writeText(text).then(() => alert("Copied to clipboard!"));
    }
  </script>
</head>
<body>
  <div class="container">
    <h1>Your Score: <?= $score ?>/<?= $total ?> (<?= $percent ?>%)</h1>
    <p><?= $feedback ?></p>
    <a href="quiz.php" class="btn">🔁 Retake Test</a>
    <a href="index.php" class="btn">🏠 Home</a>
    <button onclick="copyResult()" class="btn">📋 Copy Result</button>
  </div>
</body>
</html>
 
