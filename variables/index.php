
<?php

//declarar variables
$numero = 8;
$nombre = 'ricardo';
$altura = 1.72;
$x = 888;
$_b ='esta es prueba variable $_b';

#$prueba;
echo $_b;


$_b =1596;
echo $_b;

echo "\n";
// estas son variables por referencia

$nom1 = 'Ana uno';
$nom2 = &$nom1;

echo $nom1;
echo $nom2;


?>