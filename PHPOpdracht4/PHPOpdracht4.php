<?php
$naam = $_POST['naam'] ?? ' ';
$gebruikersnaam = $_POST['gebruikersnaam'] ?? ' ';
$wachtwoord = $_POST['wachtwoord'] ?? ' ';
$wachtwoord_bevestigen = $_POST['wachtwoord_bevestigen'] ?? ' ';

if (empty($naam) || empty($gebruikersnaam) || empty($wachtwoord) || empty($wachtwoord_bevestigen)) {
	$msg = "Een of meerdere velden zijn leeg.";
} elseif ($wachtwoord !== $wachtwoord_bevestigen) {
	$msg = "Wachtwoorden komen niet overeen!";
} else {
	$msg = "Registratie is voltooid!";
}

header("location: PHPOpdracht4_form.php?msg=$msg");
exit;
?>