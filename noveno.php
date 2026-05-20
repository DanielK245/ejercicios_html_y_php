<?php
$numero = $_POST['numero'];
echo "<h1>RESULTADO</h1>";
if($numero % 2 == 0)
{
    echo "El numero es PAR";
}
else
{
    echo "El numero es IMPAR";
}
?>