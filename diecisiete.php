<?php

$compra = $_POST['compra'];
if($compra > 30)
{
    $descuento = $compra * 0.10;
    $total = $compra - $descuento;

    echo "Descuento aplicado: $" . $descuento;
    echo "<br>";
    echo "Total a pagar: $" . $total;
}
else
{
    echo "No aplica descuento";
}

?>