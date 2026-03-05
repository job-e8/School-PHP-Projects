<?php

$pokemoninfo = [
	[ "Title" => "Pokemon Red", "Beschrijving" => "Test omschrijving Red", "Image" => "Red.jpg"],
	[ "Title" => "Pokemon Blue", "Beschrijving" => "Test omschrijving Blue", "Image" => "Blue.jpg"],
	[ "Title" => "Pokemon Gold", "Beschrijving" => "Test omschrijving Gold", "Image" => "Gold.jpg"]
];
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
<body align="center">
<table border="1">
	<tr>
		<th>Title</th>
		<th>Omschrijving</th>
		<th>Afbeelding</th>
	</tr>
	
	<?php foreach ($pokemoninfo as $pokemon) { ?>
		<tr>
			<td><?php echo $pokemon["Title"]; ?> </td>
			<td><?php echo $pokemon["Beschrijving"]; ?> </td>
			<td><img src="<?php echo $pokemon["Image"]; ?>" alt="<?php echo $pokemon["Title"]; ?>" width="100"></td>
		</tr>
	<?php } ?>
</table>
</body>
<html>