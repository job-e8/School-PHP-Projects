<?php

$fakepass = "123";
$fakeuser = "magie";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$gebruikersnaam = trim($_POST['gebruikersnaam'] ?? '');
	$wachtwoord = trim($_POST['wachtwoord'] ?? '');


	if ($gebruikersnaam === $fakeuser && $wachtwoord === $fakepass) {
		session_start();
		$_SESSION['user'] = $gebruikersnaam;
		header('location: PHPOpdracht9-5.php');
		exit;
	} else {
		$error = 'ERROR: WACHTWOORD INCORRECT!';
	}
}
?>
<html>
<style>
	body {
		display: flex;
		justify-content: center;
		align-items: center;
		height: 100vh;
		margin: 0;
	}
	.refresh {
		position: absolute;
		top: 10px;
		right: 10px;
	}
</style>
<body>
	<div align="center" class="container">
		<form action="" method="POST">
			<b><p style="color: rgba(0, 0, 0, 1); margin: 0;">Gebruikersnaam:</p>
			<input type="text" name="gebruikersnaam"><br><br>
			<b><p style="color: rgba(0, 0, 0, 1); margin: 0;">Wachtwoord:</p>
			<input type="password" name="wachtwoord"><br><br>
			<input type="submit" name="inloggen" value="Log in!"><br><br>
		</form>
		<?php if ($error): ?>
			<p style="color:red"> <?php echo htmlspecialchars($error) ?> </p>
		<?php endif; ?>
		
		<a href=PHPOpdracht9.php class="refresh">Refresh!<a>
	</div>
</body>
</html>