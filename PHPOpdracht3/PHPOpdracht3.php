<html>
<head>
<style>
	html, body {
		margin: 0;
		padding: 0;
		width: 100%;
		height: 100%;
	}
	
	body {
		display: flex;
		justify-content: center;
		align-items: center;
		background: url('achtergrond2.gif') no-repeat center center;
		background-size: cover;
	}
	
	.container2 {
		background-color: rgba(81, 120, 145, 0.85);
		padding: 30px 50px;
		border-radius: 25px;
		box-shadow: 0 4px 15px rgba(0,0,0,0,0.3);
		text-align: center;
		font-size: 36 px;
	}
</style>
</head>
<head>
<style>
	body {
		display: flex;
		justify-content: center;
		align-items: center;
		height: 100vh;
		margin: 0;
		font-size: 48px;
	}
</style>
</head>
<body>

<div align="center"; class="container2">
<p style="color: rgba(173, 216, 230, 1); margin: 0; padding: 0;">Welkom <?php echo $_GET["name"]; ?>!</p>
<p style="color: rgba(173, 216, 230, 1); margin: 0; padding: 0;">Jouw leeftijd is: <?php echo $_GET["leeftijd"]; ?></p>
</div>
</body>
</html>