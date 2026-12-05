<?php
session_start();
include "konekcija.php";

if (!isset($_SESSION['id_klijenta'])) {
    echo "Nemate pristup";
    exit;}

$id = $_SESSION['id_klijenta'];

if (!isset($_GET['file'])) {
    echo "Nema fajla za skidanje";
    exit;}

$fajl = $_GET['file'];

/*===PRAVO NA PDF FAJL===*/
$upit = "SELECT p.pdf_fajl
        FROM plan_treninga pt
        JOIN program p ON pt.id_programa = p.id_programa
        WHERE pt.id_klijenta = '$id'
        AND p.pdf_fajl = '$fajl'";

$rez = mysqli_query($db, $upit);

if (!$rez) {
    echo "Greska u upitu";
    exit;}

if (mysqli_num_rows($rez) == 0) {
    echo "Nemate pravo da skidate ovaj fajl";
    exit;}

$put="pdf/" . $fajl;

if (!file_exists($put)) {
    echo "Fajl ne postoji";
    exit;}

/*===SLANJE===*/
header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=".$fajl);

readfile($put);
exit;
?>
 