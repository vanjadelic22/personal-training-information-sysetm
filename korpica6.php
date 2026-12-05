 <?php
session_start();
include "konekcija.php";

if (!isset($_SESSION['id_klijenta'])) {
    echo "Morate biti ulogovani da biste kupovali.";
    exit;
}

$id_klijenta = $_SESSION['id_klijenta'];
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Korpa</title>

    <style>
    </style>
</head>
<body>

<link rel="stylesheet" href="main.css">
<link rel="stylesheet" href="korpica.css">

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

<h2>Korpa</h2>
<div class="korpa-wrapper">
<form method="post">

<label>Šta želite da kupite?</label><br>
     <select name="tip_kupovine" onchange="this.form.submit()"> 
        <option value="">-- Izaberite --</option> 
        <option value="plan" <?php if (isset($_POST['tip_kupovine']) && $_POST['tip_kupovine'] == 'plan') echo "selected"; ?>> Plan treninga </option> 
        <option value="jelovnik" <?php if (isset($_POST['tip_kupovine']) && $_POST['tip_kupovine'] == 'jelovnik') echo "selected"; ?>> Jelovnik </option> 
    </select>

<hr>

<?php
/* ===PLAN === */
if (isset($_POST['tip_kupovine']) && $_POST['tip_kupovine'] == 'plan') {
?>

<label>Program treninga:</label><br>
<select name="program">
    <option value="">-- Izaberite program --</option>
    <?php
    $upit = mysqli_query($db, "SELECT id_programa, naziv, cena FROM program");
    while ($red = mysqli_fetch_assoc($upit)) {
        echo "<option value='".$red['id_programa']."|".$red['cena']."'>
                ".$red['naziv']." (".$red['cena']." RSD)
              </option>";
    }
    ?>
</select><br>

<label>Trener:</label><br>
<select name="trener">
    <option value="">-- Izaberite trenera --</option>
    <?php
    $upit = mysqli_query($db, "SELECT id_specijaliste, ime_i_prezime FROM trener_nutricionista WHERE specijalizacija='trener'");
    while ($red = mysqli_fetch_assoc($upit)) {
        echo "<option value='".$red['id_specijaliste']."'>".$red['ime_i_prezime']."</option>";
    }
    ?>
</select><br>

<label>Nutricionista:</label><br>
<select name="nutricionista">
    <option value="">-- Izaberite nutricionistu --</option>
    <?php
    $upit = mysqli_query($db, "SELECT id_specijaliste, ime_i_prezime FROM trener_nutricionista WHERE specijalizacija='nutricionista'");
    while ($red = mysqli_fetch_assoc($upit)) {
        echo "<option value='".$red['id_specijaliste']."'>".$red['ime_i_prezime']."</option>";
    }
    ?>
</select><br>

<label>Način plaćanja:</label><br>
<select name="nacin_placanja">
    <option value="Visa">Visa</option>
    <option value="Mastercard">Mastercard</option>
    <option value="PayPal">PayPal</option>
    <option value="DinaCard">DinaCard</option>
</select><br><br>

<button type="submit" name="kupi">Kupi plan</button>

<?php } ?>

<?php
/* === JELOVNIK === */
if (isset($_POST['tip_kupovine']) && $_POST['tip_kupovine'] == 'jelovnik') {
?>

<label>Jelovnik:</label><br>
<select name="jelovnik">
    <option value="">-- Izaberite jelovnik --</option>
    <?php
    $upit = mysqli_query($db, "
        SELECT j.id_jelovnika, t.naziv, j.cena
        FROM jelovnik j
        JOIN tip_jelovnika t ON j.id_tip_jelovnika = t.id_tip_jelovnika
        WHERE id_klijenta='$id_klijenta'
    ");
    while ($red = mysqli_fetch_assoc($upit)) {
        echo "<option value='".$red['id_jelovnika']."|".$red['cena']."'>
                ".$red['naziv']." (".$red['cena']." RSD)
              </option>";
    }
    ?>
</select><br>

<label>Period dostave:</label><br>
<select name="period_dostave">
    <option value="7dana">7 dana</option>
    <option value="14dana">14 dana</option>
</select><br><br>

<button type="submit" name="kupi">Kupi jelovnik</button>

<?php } ?>

</form>

<hr>

<?php
/* === OBRADA ===*/
if (isset($_POST['kupi'])) {

    if ($_POST['tip_kupovine'] == 'plan') {

        list($id_programa, $cena) = explode("|", $_POST['program']);
        $id_trenera = $_POST['trener'];
        $nacin = $_POST['nacin_placanja'];

        $q = mysqli_query($db, "SELECT naziv FROM program WHERE id_programa='$id_programa'");
        $asoc = mysqli_fetch_assoc($q);
        $naziv = $asoc['naziv'];

        $placanje = mysqli_query($db, "SELECT COUNT(*) AS broj FROM placanje_programa");
        $br = mysqli_fetch_assoc($placanje);
        $id_placanja = "L" . ($br['broj'] + 1);

        mysqli_query($db, "
            INSERT INTO placanje_programa
            VALUES('$id_placanja','$id_klijenta','$id_programa',$cena,CURDATE(),'$nacin')
        ");

        $pl = mysqli_query($db, "SELECT COUNT(*) AS broj FROM plan_treninga");
        $br = mysqli_fetch_assoc($pl);
        $id_plana = "P" . ($br['broj'] + 1);

        mysqli_query($db, " INSERT INTO plan_treninga(id_plana, id_klijenta, id_specijaliste, id_programa, datum_izrade, naziv)
            VALUES('$id_plana','$id_klijenta','$id_trenera','$id_programa',CURDATE(),'Automatski plan')
        ");

/* === AUTOMATSKI JELOVNIK === */
$naziv_cist = trim($naziv); 
$qtip = mysqli_query($db, "
         SELECT id_tip_jelovnika 
        FROM tip_jelovnika 
        WHERE LOWER(naziv) LIKE LOWER('%$naziv_cist%')
         LIMIT 1
");

$tip = mysqli_fetch_assoc($qtip);

    if ($tip && isset($tip['id_tip_jelovnika'])) {
        $id_tip_jelovnika = $tip['id_tip_jelovnika'];

        $id_nutricioniste = $_POST['nutricionista'];
        $cena_jelovnika = rand(3000, 6000);
        $datum = date('Y-m-d');

        $qj = mysqli_query($db, "SELECT COUNT(*) AS broj FROM jelovnik");
        $brj = mysqli_fetch_assoc($qj);
        $id_jelovnika = "J" . ($brj['broj'] + 1);

        
        $mapa_pdf_jelovnika = [
        "Snaga i funkcionalnost" => "snaga1.pdf",
        "Mršavljenje i sagorevanje" => "mrsavljenje1.pdf",
        "Kondicija i izdržljivost" => "kondicija1.pdf",
        "Povećanje mišićne mase" => "povecanje1.pdf",
        "Oblikovanje i tonus" => "oblikovanje1.pdf"
    ];
    $naziv_clean = (trim($naziv));
    $pdf_jelovnika = $mapa_pdf_jelovnika[$naziv_clean];

    mysqli_query($db, "INSERT INTO jelovnik
        (id_jelovnika, id_klijenta, id_specijaliste, datum_izrade, opis, cena, id_tip_jelovnika,pdf_fajl)
        VALUES
        ('$id_jelovnika', '$id_klijenta', '$id_nutricioniste', '$datum',
         'Automatski generisan jelovnik', $cena_jelovnika, '$id_tip_jelovnika','$pdf_jelovnika')
    ");
} else {
    echo "<p style='color:red'>Greška: tip jelovnika nije definisan za plan $naziv.</p>";
}



        $qt=mysqli_query($db, "SELECT ime_i_prezime FROM trener_nutricionista WHERE id_specijaliste='$id_trenera'");
        $ime_trenera = mysqli_fetch_assoc($qt);
        $ime = $ime_trenera['ime_i_prezime'];
   
        $id_nutricioniste=$_POST['nutricionista'];
        $qn=mysqli_query($db,"SELECT ime_i_prezime FROM trener_nutricionista WHERE id_specijaliste='$id_nutricioniste'");
        $ime_nutricioniste=mysqli_fetch_assoc($qn);
        $imen=$ime_nutricioniste['ime_i_prezime'];
        
        echo "<h3>Uspešna kupovina</h3>";
        echo "<table>
                <tr><th>Program</th><th>Trener</th><th>Nutricionista</th><th>Cena</th><th>Plaćanje</th></tr>
                <tr><td>$naziv</td><td>$ime</td><td>$imen</td><td>$cena RSD</td><td>$nacin</td></tr>
              </table>";
    }


    /*===KREIRANJE NARUDZBENICE===*/
    if ($_POST['tip_kupovine'] == 'jelovnik') {

        list($id_jelovnika, $cena) = explode("|", $_POST['jelovnik']);
        $period = $_POST['period_dostave'];

        $r = mysqli_query($db, "SELECT COUNT(*) AS broj FROM narudzbenica");
        $br = mysqli_fetch_assoc($r);
        $id_nar = "N" . ($br['broj'] + 1);

        mysqli_query($db, "
            INSERT INTO narudzbenica
            VALUES('$id_nar','$id_klijenta','$id_jelovnika',CURDATE(),'$period',$cena,'D1')
        ");

        echo "<h3>Uspešna kupovina jelovnika</h3>";
        echo "<table>
                <tr><th>ID</th><th>Period</th><th>Cena</th></tr>
                <tr><td>$id_jelovnika</td><td>$period</td><td>$cena RSD</td></tr>
              </table>";
    }

    echo "<p style='color:green;font-weight:bold;'>Kupovina uspešno obavljena!</p>";
}
?>
</div>
</body>
</html>



