<?php
$magic8ball = [ 
    "Ja", 
    "Nee", 
    "Misschien", 
    "Oke", 
    "Vraag maar aan Thomas", 
    "Zouden de buren dan nog wel van je houden?", 
    "Stuur maar door naar de servicedesk" 
]; 

$random = array_rand($magic8ball);
$antwoord = $magic8ball[$random];
?>
<html>
<head>
	<title>Magic 8-Ball</title>
    <style>
        .container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
		h1 {
			text-align:center;
		}
		.text1 {
			font-size: 25px;
		}
    </style>
</head>
<body>

<div align="center" class="container">
	<h1 style="margin: 0;">Magic 8-Ball zegt:</h1>
	<p class="text1"><?php echo $antwoord; ?></p>
	<a href="PHPOpdracht7.php">Refresh!</a>
</div>

</body>
</html>