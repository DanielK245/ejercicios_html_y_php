<?php

$nombre = $_POST['nombre'];
$horas = $_POST['horas'];
$pago = $_POST['pago'];

$salario = $horas * $pago;

echo "Empleado: " . $nombre;
echo "<br>";
echo "Salario total: $" . $salario;

?>