<?php
session_start();
include "konekcija.php";

if (!isset($_SESSION['id_klijenta'])) {
    header("Location: login.php");
    exit;}

$id_klijenta = $_SESSION['id_klijenta'];


$upit = mysqli_query($db, "
    SELECT p.naziv, p.pdf_fajl
    FROM placanje_programa pp
    JOIN program p ON pp.id_programa = p.id_programa
    WHERE pp.id_klijenta = '$id_klijenta'
    ORDER BY pp.datum DESC
    
");
$planovi = [];
while($red = mysqli_fetch_assoc($upit)) {
    $planovi[] = $red;}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Moji planovi</title>
    <link rel="stylesheet" href="main.css">
    <?php if (!empty($planovi)) { ?>
        <link rel="stylesheet" href="mojiplanovi.css">
    <?php } ?>
    <style>h3{color: black};</style>
</head>
<body>

<header class="header">
    <nav class="menu">
        <div class="menu-left">
        <div class="menu-item"><a href="index1.php">Početna</a></div>
        <div class="menu-item"><a href="planovi1.php">Planovi</a></div>
        <div class="menu-item"><a href="mojprofil.php">Moj profil</a></div>
      </div>

      <div class="menu-logo">FlowZone</div>

      <div class="menu-right">
        <div class="menu-item"><a href="ishrana1.php">Ishrana</a></div>
        <div class="menu-item"><a href="specijalisti.php">Specijalisti</a></div>
        <div class="menu-item"><a href="korpica6.php">Korpa</a></div>
      </div>
    </nav>
</header>

<section class="hero">
    <h1>MOJI PLANOVI</h1>

<?php if (!empty($planovi)) { ?>

    <?php foreach($planovi as $plan) { ?>
        <div class="card">

            <h3 class="naslov"><?php echo $plan['naziv']; ?></h3><br><br>
           <img class="slika-trening" src="teretana.jpg"> 
           <a href="preuzmiplan.php?file=<?php echo $plan['pdf_fajl']; ?>" class="btn"> Preuzmi svoj PDF </a>
        </div>
    <?php } ?>

<?php } else { ?>

    <p style="font-size:18px;">
        Nemate kupljen plan treninga.<br>
        Nakon kupovine plan će se pojaviti ovde.
    </p>
    <a href="korpica6.php" class="btn">Izaberi plan</a>

<?php } ?>

</section>
</body>
</html>
