<?php

$precio = $_POST['precio'];
$iva = $precio * 0.13;
$total = $precio + $iva;

echo "IVA: $" . $iva;
echo "<br>";
echo "Total con IVA incluido: $" . $total;

?>