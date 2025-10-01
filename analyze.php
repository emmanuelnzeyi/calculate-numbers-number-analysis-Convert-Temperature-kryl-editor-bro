<!DOCTYPE html>
<html>
<head>
  <title>Number Properties Analyzer</title>
  <style>
    body {
      font-family: Arial;
      text-align: center;
      margin-top: 50px;
    }
    input, button {
      padding: 10px;
      font-size: 16px;
    }
  </style>
</head>
<body>

  <h2>Number Properties Analyzer</h2>

  <form method="post">
    <input type="number" name="number" placeholder="Enter a number" required>
    <button type="submit" name="analyze">Analyze</button>
  </form>

  <?php
  if (isset($_POST['analyze'])) {
    $num = intval($_POST['number']);

    echo "<h3>Analysis of number: $num</h3>";

    echo "<p><strong>Even/Odd:</strong> " . ($num % 2 == 0 ? "Even" : "Odd") . "</p>";

    if ($num > 0) {
      echo "<p><strong>Sign:</strong> Positive</p>";
    } elseif ($num < 0) {
      echo "<p><strong>Sign:</strong> Negative</p>";
    } else {
      echo "<p><strong>Sign:</strong> Zero</p>";
    }

    function isPrime($n) {
      if ($n < 2) return false;
      for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
      }
      return true;
    }

    echo "<p><strong>Prime:</strong> " . (isPrime($num) ? "Yes" : "No") . "</p>";

    echo "<p><strong>Perfect Square:</strong> " . (sqrt($num) == floor(sqrt($num)) ? "Yes" : "No") . "</p>";

    $divisible = [];
    foreach ([2, 3, 5, 10] as $d) {
      if ($num % $d == 0) {
        $divisible[] = $d;
      }
    }
    echo "<p><strong>Divisible by:</strong> " . (!empty($divisible) ? implode(", ", $divisible) : "None of 2, 3, 5, 10") . "</p>";

    echo "<p><strong>Factors:</strong> ";
    $factors = [];
    for ($i = 1; $i <= abs($num); $i++) {
      if ($num % $i == 0) {
        $factors[] = $i;
      }
    }
    echo implode(", ", $factors) . "</p>";
  }
  ?>

</body>
</html>
