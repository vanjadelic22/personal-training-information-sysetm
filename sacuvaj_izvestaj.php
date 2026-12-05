<?php
session_start();
require_once "konekcija.php";

$id_klijenta = $_SESSION['id_klijenta'];
$datum = $_POST['datum'];
$tezina = $_POST['tezina'];
$napredak = $_POST['napredak'];
$komentar = $_POST['komentar'];

$qi = mysqli_query($db, "SELECT COUNT(*) AS broj FROM izvestaj");
$bri = mysqli_fetch_assoc($qi);
$id_izvestaja = "I" . ($bri['broj'] + 1);

$upit = "INSERT INTO izvestaj 
(id_izvestaja,id_klijenta, datum, tezina, napredak, komentar)
VALUES 
('$id_izvestaja','$id_klijenta', '$datum', '$tezina', '$napredak', '$komentar')";

if (mysqli_query($db, $upit)) {
    header("Location: mojprofil.php?");
    exit();
} else {
    echo "Greška pri čuvanju izveštaja.";
}
?>