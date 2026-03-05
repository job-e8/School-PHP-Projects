<?php
$text = "Hello World";

for ($i = 1; $i <= 6; $i++) {
    echo "<h$i>$text</h$i>";
}

for ($i = 6; $i >= 1; $i--) {
    echo "<h$i>$text</h$i>";
}

// W + R powershell --> type: " cd "C:\Landstede\Code\PHP-Opdrachten\LocalhostFolder"
// type vervolgens: " php -S localhost:8000 " (S = hoofdletter)
// link zal dan zijn: localhost:8000/PHPOpdracht2.php