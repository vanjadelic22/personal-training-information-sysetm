<?php

session_start();
include "konekcija.php";

if (!isset($_SESSION['id_klijenta'])) {
    header("Location: login.php");
    exit;
}

$id_klijenta = $_SESSION['id_klijenta'];
$id_programa = $_GET['id_programa'];

/* PROVERA DA LI JE VEĆ KUPLJEN */
$provera = mysqli_query($db, "
    SELECT * FROM plan_treninga
    WHERE id_klijenta = '$id_klijenta'
      AND id_programa = '$id_programa'
");

$r = mysqli_query($db, "SELECT COUNT(*) AS broj FROM plan_treninga");
$br = mysqli_fetch_assoc($r);
$id_plana = "P" . ($br['broj'] + 1);

if (mysqli_num_rows($provera) == 0) {

    mysqli_query($db, "
        INSERT INTO plan_treninga
     (id_plana,id_klijenta, id_programa, datum_izrade)
        VALUES
   ('$id_plana','$id_klijenta','$id_programa',CURDATE())
    ");
}
$_SESSION['plan_kupljen'] = true; 

<a href="korpica6.php?id_programa=<?= $id_programa ?>" class="dugme">
    Kupi plan
</a>

/* NAKON KUPOVINE */
header("Location: mojiplanovi.php");
exit;
