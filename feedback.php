<?php
session_start();
require_once("konekcija.php");

$upit = "SELECT komentar
 FROM feedback
 ORDER BY RAND()
  LIMIT 1";
$rezultat = mysqli_query($db, $upit);

$feedback = null;
if ($rezultat && mysqli_num_rows($rezultat) > 0) {
    $feedback = mysqli_fetch_assoc($rezultat);
}
?>

<html>
</head>
</head>
<link rel="stylesheet" href="main.css">
<link rel="stylesheet" href="feedback.css">
<body>

<div class="feedback-kontejner">
  <h2 class="feedback-naslov">Feedback trenera</h2>

  <p class="feedback-komentar">
    <?php
      if ($feedback) {
          echo $feedback['komentar'];
      } else {
          echo "Trenutno nema dostupnog feedback-a.";
      }
    ?>
  </p>
  <a href="mojprofil.php" class="dugme-feedback">
    Vrati se na moj profil</a>
</div>

</body>
</html>
