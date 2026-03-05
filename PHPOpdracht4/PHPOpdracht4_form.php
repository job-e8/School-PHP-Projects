<html>
<body>

<div align="center">
<form action="PHPOpdracht4.php" method="post">
<p style="margin: 0;">Naam: </p>
<input type="text" name="naam"><br><br>

<p style="margin: 0;">Gebruikersnaam: </p>
<input type="text" name="gebruikersnaam"><br><br>

<p style="margin: 0;">Wachtwoord: </p>
<input type="text" name="wachtwoord"><br><br>

<p style="margin: 0;">Wachtwoord Bevestigen: </p>
<input type="text" name="wachtwoord_bevestigen"><br><br>

<input type="submit" value="registreer">

</form>
<p style="color:red; font-weight:bold;">
	<?= isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : "" ?>
</p>
</div>

</body>
</html>