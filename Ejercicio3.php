<DOCTYPE html>
    <html lang="en">
        <head>
</head>
<body>
<?php 
$inicio = 12;
$regreso = $inicio;


$number = 118;
$cuenta = 0;

$valor1 = 12;
$valor2 = 10;

for ($cuenta = 0 ;  $number >= $cuenta; $cuenta= $cuenta + 2){
if( $number % 2 == 0){
    echo $cuenta . ",";
}

}

echo "<br>";
while ($regreso >= 0){
echo $regreso . ",";
$regreso= $regreso -1;
}
echo "<br>";
if ($valor1 < $valor2) {

do {
echo $valor1 . ",";
$valor1 ++;
}while ($valor1 <= $valor2);


}
else if ($valor1 > $valor2){

    echo $valor1;
}


?>








</body>