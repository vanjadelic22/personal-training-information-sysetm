<?php
session_start(); //pokrece sesiju
session_unset(); //brise sve sesijske promenljive 
session_destroy(); //brise sve podatke povezane sa sesijom 
header('Location: login.php');
exit();
?>
