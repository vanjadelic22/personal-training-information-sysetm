<?php
session_start();
require_once("konekcija.php");



if(isset($_POST['email'], $_POST['lozinka']) && !empty($_POST['email'] && !empty( $_POST['lozinka']))){
    $email=mysqli_real_escape_string($db,$_POST['email']);
    $lozinka=mysqli_real_escape_string($db,$_POST['lozinka']);

    $upit="SELECT * FROM klijent
    WHERE email_adresa='$email'";
    $rezultat = mysqli_query($db, $upit);

    if(mysqli_num_rows($rezultat) > 0) {
        $klijent = mysqli_fetch_assoc($rezultat);

        if($lozinka==$klijent['lozinka']){
            $_SESSION['id_klijenta']=$klijent['id_klijenta'];
            $_SESSION['ime_i_prezime']=$klijent['ime_i_prezime'];
            $_SESSION['email_adresa']=$klijent['email_adresa'];
            header('Location: mojprofil.php');
            exit();
        } else {
            $greska = "Neispravna lozinka.";
        }


} else {
        $greska = "Ne postoji korisnik sa ovim emailom.";
    }
}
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
        <div class="menu-item"><a href="planovi.php">Planovi</div>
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
<?php // ako nema greske poruka se ne prikazuje
        if (!empty($greska)) echo "<p class='error'>$greska</p>"; ?>
  <h2>Prijava</h2>

  <form action="login.php" method="POST">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="Unesite email">

    <label for="lozinka">Lozinka</label>
    <input type="password" id="lozinka" name="lozinka" placeholder=" lozinku">

    <button type="submit">Prijavi se</button>
  </form>

  <p class="register-text">
    Nemaš nalog?
    <a href="registracija.php">Registruj se</a>
  </p>

</div>

</body>
</html>