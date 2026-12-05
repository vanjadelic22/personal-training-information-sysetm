<?php
session_start();
if (!isset($_SESSION['id_klijenta'])) {
    header("Location: login.php");
    exit();
}
?>

<html>
    
    <link rel="stylesheet" a href="main.css"> 
    <link rel="stylesheet" a href="izvestaj.css">
    <head>
</head>
<body>
<div class="izvestaj-kontejner">

  <h2 class="izvestaj-naslov">POPUNITE IZVEŠTAJ</h2>

  <form action="sacuvaj_izvestaj.php" method="POST" class="izvestaj-forma">

    <label>Datum</label>
    <input type="date" name="datum" required>

    <label>Trenutna težina (kg)</label>
    <input type="number" step="0.1" name="tezina">

    <label>Opis napretka</label>
    <textarea name="napredak" rows="5" required></textarea>

    <label>Komentar</label>
    <textarea name="komentar" rows="4"></textarea>

    <button type="submit">Sačuvaj izveštaj</button>
    
  </form>

</div>


</body>
</html>