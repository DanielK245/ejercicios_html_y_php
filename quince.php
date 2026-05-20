<?php

$celsius = $_POST['celsius'];
$fahrenheit = ($celsius * 9/5) + 32;

echo "La temperatura en Fahrenheit es: " . $fahrenheit;

?>