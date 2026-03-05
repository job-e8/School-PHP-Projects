<?php
session_start();

$message = " ";

if (isset($_POST['reset'])){
	unset($_SESSION['target']);
	$message = "Spel opnieuw gestart!";
}
elseif (isset($_POST['guess'])) {
	if(!isset($_SESSION['target'])) {
		$_SESSION['target'] = rand(1, 500);
	}

	$guess = (int)$_POST['guess'];
	$target = $_SESSION['target'];

	if ($guess < $target){
		$message = "HOGER!!";
	} elseif ($guess > $target) {
		$message = "LAGER!!";
	} else {
		$message = "Gefeliciteerd!!!";
		unset($_SESSION['target']);
	}
}
?>

<html>
<body>
<style>
	.text1 {
		font-size: 20px;
	}
	
	.container {
		display: flex;
		justify-content: center;
		align-items: center;
		height: 100vh;
		margin: 0;
	}
</style>
</body>

<body>
<div align="center" class="container">
<form method="post">
	<h1 style="margin: 0;"> Raad het getal! </h1>
	<p class="text1" style="margin: 0;"> Kies uit: 1 t/m 500 </p><br><br>
	<input type="number" name="guess"> <input type="submit" value="Raden!"> <input type="submit" value="Reset!" name="reset">
	<b><p style="color: rgba(255, 0, 0, 1);"><?php echo $message; ?></p>
</form>
</div>
</html>
</body>