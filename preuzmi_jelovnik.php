<?php
session_start();
include "konekcija.php";

if (!isset($_SESSION['id_klijenta'])) {
    echo "Nemate pristup ovoj stranici";
    exit;}

$id_klijenta = $_SESSION['id_klijenta'];

if (!isset($_GET['file'])) {
    echo "Nije prosleđen fajl";
    exit;}

$fajl = $_GET['file'];

/*===PROVERA FAJLA U BAZI=== */
$upit = "SELECT pdf_fajl FROM jelovnik 
         WHERE id_klijenta = '$id_klijenta' 
         AND pdf_fajl = '$fajl'";

$rezultat = mysqli_query($db, $upit);

if (!$rezultat) {
    echo "Ne mozes ovo da skines";
    exit;}

if (mysqli_num_rows($rezultat) == 0) {
    echo "Nemas pristup fajlu";
    exit;}


/* putanja do pdf fajla */
$putanja="pdf/" . $fajl;

if (!file_exists($putanja)) {
    echo "Fajl ne postoji";
    exit;}

/* slanje fajla */
header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=".$fajl);
header("Content-Length: " . filesize($putanja));

readfile($putanja);
exit;
?>

