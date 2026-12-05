<?php
session_start();
include "konekcija.php";

if (!isset($_SESSION['id_klijenta'])) {
    header("Location: login.php");
    exit;
}

$id_klijenta = $_SESSION['id_klijenta'];
$ime = $_SESSION['ime_i_prezime'];
$email = $_SESSION['email_adresa'];

/* ================= PROMENA LOZINKE ================= */
if (isset($_POST['promena_lozinke'])) {
    $nova_lozinka = $_POST['nova_lozinka'];
    $upit = "UPDATE klijent SET lozinka='$nova_lozinka' WHERE id_klijenta='$id_klijenta'";
    if (mysqli_query($db, $upit)) {
        echo "<script>alert('Lozinka je promenjena');</script>";
    }
}

/* ================= BRISANJE NALOGA ================= */
if (isset($_POST['brisanje_naloga'])) {
    mysqli_query($db, "DELETE FROM klijent WHERE id_klijenta='$id_klijenta'");
    session_destroy();
    header("Location: login.php");
    exit;
}

/* ================= PROVERA DA LI POSTOJE DODATNI PODACI ================= */
$provera = mysqli_query($db, "SELECT * FROM klijent_info WHERE id_klijenta='$id_klijenta'");
$ima_info = mysqli_num_rows($provera);

/* ================= UNOS DODATNIH PODATAKA ================= */
if (isset($_POST['sacuvaj_info'])) {

    $alergeni = $_POST['alergeni'];
    $preferencije = $_POST['preferencije'];
    $kilaza = $_POST['kilaza'];
    $visina = $_POST['visina'];
    $procenat_masti = $_POST['procenat_masti'];
    $obimi = $_POST['obimi'];

    // studentski ID
    $r = mysqli_query($db, "SELECT COUNT(*) AS broj FROM klijent_info");
    $br = mysqli_fetch_assoc($r);
    $id_info = "I" . ($br['broj'] + 1);

    $upit = "INSERT INTO klijent_info
    (id_info, id_klijenta, alergeni, preferencije, slike, obimi, kilaza, visina, procenat_masti)
    VALUES
    ('$id_info','$id_klijenta','$alergeni','$preferencije','','$obimi','$kilaza','$visina','$procenat_masti')";

    if (mysqli_query($db, $upit)) {
        echo "<script>alert('Podaci su uspešno sačuvani'); window.location='mojprofil.php';</script>";
    } else {
        echo "<script>alert('Greška pri unosu');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Moj profil</title>

    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="ishrana.css">

    <style>
        .forma {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #ccc;
            width: 400px;
        }
        input {
            width: 100%;
            padding: 6px;
            margin-bottom: 10px;
        }
        button {
            padding: 8px 15px;
        }
    </style>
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
    <h1>DOBRODOŠLI,</h1><br>
    <?php echo $ime; ?><br><br>
    <a href="odjava.php" class="btn">Odjavi se</a>
</section>

<section class="ishrana">
<div class="ishrana-grid">

<a href="mojiplanovi.php"><div class="card">
    <h3>Moji planovi</h3>
    <p>Pregled trening planova</p>
</div></a>

<a href="jelovnik.php"><div class="card">
    <h3>Moj jelovnik</h3>
    <p>Vaš personalizovani jelovnik</p>
</div></a>

<a href="izvestaj.php"><div class="card">
    <h3>Moji izveštaji</h3>
    <p>Pregled izveštaja</p>
</div></a>

<a href="feedback.php"><div class="card partner">
         <h3>Moj feedback</h3>
        <p>Pregled svih odgovora specijalista</p>

</div>
</section>

<!-- ================= OSNOVNI PODACI ================= -->
<div class="forma">
    <h2>Osnovni podaci</h2>
    <p><strong>Ime i prezime:</strong> <?php echo $ime; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
</div>

<!-- ================= DODATNI PODACI ================= -->
<?php if ($ima_info == 0) { ?>

<div class="forma">
    <h2>Dodatni podaci</h2>

    <form method="post">
        <label>Alergeni</label>
        <input type="text" name="alergeni">

        <label>Preferencije</label>
        <input type="text" name="preferencije">

        <label>Kilaža (kg)</label>
        <input type="number" name="kilaza">

        <label>Visina (cm)</label>
        <input type="number" name="visina">

        <label>Procenat masti (%)</label>
        <input type="number" name="procenat_masti">

        <label>Obimi</label>
        <input type="text" name="obimi">

        <button type="submit" name="sacuvaj_info">Sačuvaj podatke</button>
    </form>
</div>

<?php } else { ?>

<div class="forma">
    <h2>Dodatni podaci</h2>
    <p>Podaci su već uneti.</p>
</div>

<?php } ?>

</body>
</html>
