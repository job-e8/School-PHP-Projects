<?php

$colors = array("red", "orange", "yellow", "green", "blue", "purple");
?>
<html>
<head>
	<style>
	body {
		background-color: black;
		margin: 0;
	}
	</style>
</head>
</html>

<html>
<body>
	<div align="center">
		<?php
		foreach ($colors as $x) {
			echo "<span style='color:$x;'>$x</span><br>";
		}
		?>
	</div>
</body>
</html>	