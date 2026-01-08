<DOCTYPE html>
    <html lang="en">
        <head>
</head>
<body>
<h1> Nota del RA1 PHP</h1>


<form method="get">
  Nombre: <input type="text" name="name"> <br>
  Apellido: <input type="text" name="surname"> <br>
  <input type="submit" value="Submit">
</form>

<?php
if (isset($_GET['name'])) {
    $name = htmlspecialchars($_GET['name']);
    $surname = htmlspecialchars($_GET['surname']);
    $numero = rand(1,10);
echo $name," ", $surname," ", "tu nota es un ", $numero;
}
echo "<br>";
if ($numero < 5){
    echo "Nooooooo has suspendido";
}
else if ($numero >= 5 & $numero < 7){
    echo "Aprovado raspado";
}
else if ($numero >= 7 & $numero < 9){
    echo "Nota solida";
}
else if ($numero >= 9){
    echo "Diooooooooooooooooooooooooooooooooooooooos eres el GOAT";
}
?>






</body>
