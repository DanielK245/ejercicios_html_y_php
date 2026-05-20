<?php

$cliente = $_POST['cliente'];
$producto = $_POST['producto'];
$cantidad = $_POST['cantidad'];
$precio = $_POST['precio'];

$subtotal = $cantidad * $precio;

echo "Cliente: " . $cliente;
echo "<br>";
echo "Producto: " . $producto;
echo "<br>";
echo "Subtotal: $" . $subtotal;
echo "<br>";
echo "Total a pagar: $" . $subtotal;

?>