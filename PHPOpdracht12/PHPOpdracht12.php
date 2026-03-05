<?php

session_start();

if (!isset($_SESSION['pokemon'])) {
	$_SESSION['pokemon'] = [];
}

if (!empty($_POST)) {
	
	if (isset($_POST['resetPoke'])) {
		$_SESSION['pokemon'] = [];
	
	} else {
	
		array_push($_SESSION['pokemon'], [$_POST['NaamPOKE'], $_POST['BeschrijvingPOKE'], $_POST['AfbeeldingPOKE'], $_POST['TypePOKE']]);
	}
}
?>

<html>
<style>


	.list {
		display: grid;
		grid-template-columns: repeat(3, 1fr); 
		gap: 10px; 
		background-color: white; 
		padding: 10px;
		border: 1px solid black;
	}
	.poke {
		background-color: #FFFFFF;
		padding: 10px;
		font-size: 10px;
		text-align: center;
		border: 1px solid black;
		display: flex;
		flex-direction: column;
		align-items: center;
	}
	.poke img {
		width: 250px;
		height: 250px;
		object-fit: cover;
		align-items: center;
		display: flex;
	}
	
	.poke h5 {
		width: 100%;
		text-align: left;
	}
	
	.resetPokedex {
		position: absolute;
		top: 10px;
		right: 10px;
	}
	
	.list2 {
		background-color: white;
		border: 1px solid black;
		margin: 0;
		padding: 5px 10px;
		display: inline-block;
		max-width: 100%;
		width: 1483px;
	}

	.list2 p {
		margin: 0;
		padding: 0;
	}
	
	.Normaal {
		background-color: #A8A77A;
		font-weight: normal;
	}
	.Vuur {
		background-color: #EE8130;
		font-weight: normal;
	}
	.Water {
		background-color: #6390F0;
		font-weight: normal;
	}
	.Gras {
		background-color: #7AC74C;
		font-weight: normal;
	}
	.Elektrisch {
		background-color: #F7D02C;
		font-weight: normal;
	}
	.Vecht {
		background-color: #C22E28;
		font-weight: normal;
	}
	.Psychisch {
		background-color: #F95587;
		font-weight: normal;
	}
	.Spook {
		background-color: #735797;
		font-weight: normal;
	}
	.Donker {
		background-color: #705746;
		font-weight: normal;
	}
	.Grond {
		background-color: #E2BF65;
		font-weight: normal;
	}
	.Steen {
		background-color: #B6A136;
		font-weight: normal;
	}
	.Gif {
		background-color: #A33EA1;
		font-weight: normal;
	}
	.IJs {
		background-color: #96D9D6;
		font-weight: normal;
	}
	.Draak {
		background-color: #6F35FC;
		font-weight: normal;
	}
	.Fee {
		background-color: #D685AD;
		font-weight: normal;
	}
	.Insect {
		background-color: #A6B91A;
		font-weight: normal;
	}
	.Vliegend {
		background-color: #A8A77A;
		font-weight: normal;
	}
	.Staal {
		background-color: #A8A77A;
		font-weight: normal;
	}
</style>

<body>
	<form action="" method="POST">
		<div class="container"
			<p style="margin: 0;"><b>Naam:</b></p>
			<input type="text" name="NaamPOKE"><br><br>
			<p style="margin: 0;"><b>Beschrijving:</b></p><br>
			<textarea
				style="width: 30%; min-height: 30px; resize: vertical, horizontal;"
				placeholder="Voer hier je beschrijving in..."
				name="BeschrijvingPOKE"></textarea><br><br>
			<p style="margin: 0;"><b>Afbeelding URL/Link:</b></p><br>
			<input type="text" name="AfbeeldingPOKE"><br><br>
			<p style="margin: 0;"><b>Type:</b></p><br>
			<select id="keuze" name="TypePOKE">
				<option value="Normaal">Normaal</option>
				<option value="Vuur">Vuur</option>
				<option value="Water">Water</option>
				<option value="Gras">Gras</option>
				<option value="Elektrisch">Elektrisch</option>
				<option value="Vecht">Vecht</option>
				<option value="Vliegend">Vliegend</option>
				<option value="Psychisch">Psychisch</option>
				<option value="Spook">Spook</option>
				<option value="Donker">Donker</option>
				<option value="Staal">Staal</option>
				<option value="Grond">Grond</option>
				<option value="Steen">Steen</option>
				<option value="Gif">Gif</option>
				<option value="IJs">IJs</option>
				<option value="Draak">Draak</option>
				<option value="Fee">Fee</option>
				<option value="Insect">Insect</option>
			</select><br><br>
			<input type="submit" value="Opslaan!" name="SavePOKE">
		</div>
	</form>
	<div class="list2">
		<p style="font-size:20px;"><b>Job's Pokedex!</b></p>
	</div>
	<div class="list">
		<?php
			foreach ($_SESSION['pokemon'] as $poke) {
		?>
		<div class="poke ">
				<img src="<?php echo $poke[2]; ?>" width="500" style="max-width:100%"/><br>
			<h5><span style="font-size:30px;"><?php echo $poke[0]; ?></span><br>
				<span style="font-size:14px; font-weight: normal;"><?php echo $poke[1]; ?></span><br>
				<span class="<?php echo $poke[3]; ?>" style="font-size:14px;"><?php echo $poke[3]; ?></span></h5>
		</div>
			<?php } ?>
	</div>
	<div>
	
	<form method="post">
	<input class="resetPokeDex" name="resetPoke" type="submit" value="Reset!">
	</form>
	</div>
</body>
</html>