<?php include 'db.php'; ?>
<?php
  // fetch questions from DB
  $questions = [];
  $res = $conn->query("SELECT * FROM questions ORDER BY id ASC");
  while ($row = $res->fetch_assoc()) $questions[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>IQ Quiz</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <form action="result.php" method="post" class="container">
    <h2>Answer the following questions:</h2>
    <?php foreach ($questions as $q): ?>
      <div class="question-block">
        <p><strong><?= htmlspecialchars($q['question_text']) ?></strong></p>
        <label><input type="radio" name="q<?= $q['id'] ?>" value="A" required> <?= htmlspecialchars($q['option_a']) ?></label><br>
        <label><input type="radio" name="q<?= $q['id'] ?>" value="B"> <?= htmlspecialchars($q['option_b']) ?></label><br>
        <label><input type="radio" name="q<?= $q['id'] ?>" value="C"> <?= htmlspecialchars($q['option_c']) ?></label><br>
        <label><input type="radio" name="q<?= $q['id'] ?>" value="D"> <?= htmlspecialchars($q['option_d']) ?></label>
      </div>
    <?php endforeach; ?>
    <button type="submit" class="btn">Submit Answers</button>
  </form>
</body>
</html>
 
 
