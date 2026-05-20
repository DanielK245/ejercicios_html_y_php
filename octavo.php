<?php

$numero1 = $_POST['numero1'];
$numero2 = $_POST['numero2'];

echo "<h1>RESULTADO</h1>";

if($numero1 < $numero2)
{
    echo "El numero menor es: " . $numero1;
}
else if($numero2 < $numero1)
{
    echo "El numero menor es: " . $numero2;
}

?>