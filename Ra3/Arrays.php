<!DOCTYPE html>
<html>
<body>

<?php
echo "<h2> Ejercicio1 </h2><br>";
$Nombres = array("Nombre"=>"Sara", "Apellido"=>"Martinez", "Edad"=> 23, "Ciudad"=>"Barcelona");
$cuenta=1;
foreach ($Nombres as $x) {
  echo "Dato"."º ". $cuenta .": ".$x."<br>";
  $cuenta++;
}
echo "<h2> Ejercicio2 </h2><br>";
foreach ($Nombres as $x => $y) {
  echo "$x: $y <br>";
}
echo "<h2> Ejercicio3 </h2><br>";
$Nombres["Edad"]=24;
foreach ($Nombres as $x => $y) {
  echo "$x: $y <br>";
}
echo "<h2> Ejercicio4 </h2><br>";
unset($Nombres["Ciudad"]);
var_dump($Nombres);

echo "<h2> Ejercicio5 </h2><br>";
$str = "a,b,c,d,e,f";
$lista= explode(",",$str);

for($i=5; $i>=0;$i--){
  echo "Letter ".($i+1),"º: ". $lista[$i]. "<br>";
}

echo "<h2> Ejercicio6 </h2><br>";
$Notas = array("Miguel"=> 5, "Marta"=> 10, "Isabel"=> 8, "Aitor"=> 4, "Pepe"=> 1, "Luis"=> 7);
arsort($Notas);
foreach ($Notas as $x => $y) {
  echo "$x: $y <br>";
}

echo "<h2> Ejercicio7 </h2><br>";
$f=0;
$suma=0;
foreach ($Notas as $x => $y) {
  $suma=$suma+$Notas[$x];
  $f++;
}
$media = $suma/($f);
$media = number_format(num: $media,decimals: 2);
echo "La media de la clase es ". $media."<br>";
echo "Alumnos por encima de la media <br>";
foreach ($Notas as $x => $y) {
  if($y>$media){
    echo $x. "<br>";
  }
}
echo "<h2> Ejercicio8 </h2><br>";
$alta = 0;
$estudiante;
foreach ($Notas as $x => $y) {
  if($alta<$y){
    $alta=$y;
    $estudiante= $x;
  }
}
echo "La nota mas alta es $alta y el mejor alumno es $estudiante <br>";

?>
</body>
</html>