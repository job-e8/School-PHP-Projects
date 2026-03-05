<?php
session_start ();
if (!isset($_SESSION['user'])) {
	header('location: PHPOpdracht9.php');
	exit;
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
</style>
<body>
	<div align="center" class="container">
		<form action="PHPOpdracht9.php">
			<h1>Je bent ingelogd!</h1>
			<p>Welkom, <?php echo htmlspecialchars($_SESSION['user']); ?> </p><br>
			<input type="submit" value="Uitloggen!"> 
		</form>
	</div>
</body>
</html>