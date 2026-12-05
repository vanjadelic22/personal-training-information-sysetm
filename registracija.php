<?php
session_start();
require_once("konekcija.php");

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['registracija'])){
    $ime_i_prezime = mysqli_real_escape_string($db, $_POST['ime_i_prezime']);
    $datum_rodjenja = mysqli_real_escape_string($db, $_POST['datum_rodjenja']);
    $adresa = mysqli_real_escape_string($db, $_POST['adresa']);
    $broj_telefona = mysqli_real_escape_string($db, $_POST['broj_telefona']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $lozinka = mysqli_real_escape_string($db, $_POST['lozinka']);
    $ciljevi=mysqli_real_escape_string($db, $_POST['ciljevi']);
    $broj_klijenta='A1';

    $upit="SELECT COUNT(*) AS nova_sifra
    FROM klijent";
    $rezultat=mysqli_query($db,$upit);
    $red=mysqli_fetch_assoc($rezultat);

    if($red['nova_sifra']){
        $broj_klijenta='A'.($red['nova_sifra']+1);
    }
    $upit1="INSERT INTO klijent (id_klijenta, ime_i_prezime, datum_rodjenja, adresa_stanovanja, broj_telefona, email_adresa, datum_registracije, ciljevi, lozinka)
    VALUES ('$broj_klijenta','$ime_i_prezime','$datum_rodjenja','$adresa','$broj_telefona','$email', CURDATE(),'$ciljevi','$lozinka')";

if(mysqli_query($db,$upit1)){
    $_SESSION['uspesna_registracija']="Uspešno ste registrovani";
    header('Location: mojprofil.php');
    exit();
    
} else { $greska="Došlo je do greške prilikom registracije.";}}
?>

<html>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="main.css">
    <head>
    </head>
    <body>

 <header class="header">
    <nav class="menu">

      <div class="menu-left">
        <div class="menu-item"><a href="index.php">Početna</div>
        <div class="menu-item"><a href="planovi.php">Planovi</a></div>
        <div class="menu-item"><a href="login.php">Login</a></div>
      </div>

      <div class="menu-logo">FlowZone</div>

      <div class="menu-right">
        <div class="menu-item"><a href="ishrana.php">Ishrana</a></div>
        <div class="menu-item"><a href="specijalisti0.php">Specijalisti</a></div>
        <div class="menu-item"><a href="korpica6.php">Korpa</a></div>
      </div>

    </nav>
  </header>

<div class="login-container">
<?php 
        if (!empty($greska)) echo "<p class='error'>$greska</p>"; ?>
  <h2>Registracija</h2>
   <?php 

if (!empty($_SESSION['uspesna_registracija'])) {
    echo '<p class="uspesna_reg">' . $_SESSION['uspesna_registracija'] . ' <a href="login.php" class="dugme_za_prijavu">Prijavite se!</a></p>';
    unset($_SESSION['uspesna_registracija']);}

if (!empty($greska)) {
    echo '<p class="neuspesna_reg">' . $greska . '</p>';}
?>
  <form action="registracija.php" method="POST">
            <label for="ime_i_prezime">Ime i prezime:</label>
            <input type="text" id="ime_i_prezime" name="ime_i_prezime" required>
            <label for="datum_rodjenja">Datum rođenja:</label>
            <input type="date" id="datum_rodjenja" name="datum_rodjenja" required>
            <label for="adresa">Adresa:</label>
            <input type="text" id="adresa" name="adresa" required>
            <label for="broj_telefona">Broj telefona:</label>
            <input type="text" id="broj_telefona" name="broj_telefona" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="ciljevi">Ciljevi:</label>
            <input type="text" id="ciljevi" name="ciljevi">
            <label for="lozinka">Lozinka:</label>
            <input type="password" id='lozinka' name="lozinka" required>
           
            <button type="submit" name="registracija">Registruj se</button>
        </form>

  <p class="register-text">
    Imaš nalog?
    <a href="login.php">Prijavi se</a>
  </p>

</div>

</body>
</html>
