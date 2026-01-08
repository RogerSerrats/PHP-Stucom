<!DOCTYPE html>
<html>
<body>
<?php
// GET
// get information, parameters in url -> SELECT DATA
// non sensitive data
// limit input data
// possible bookmark page
?>

<h2>Datos personales</h2>
<form method="get">
    
  Nombre: <input type="text" name="name"> <br>
  
  Apellido: <input type="text" name="surname"> <br>

  <input type="submit" value="Submit">
</form>


<?php
if (isset($_GET['name'])) {
    $name = htmlspecialchars($_GET['name']);
    echo "<br>" ;
    $surname = htmlspecialchars($_GET['surname']);
    echo "Nombre: ",$name;
    echo "<br>" ;
    echo "Apellido: ", $surname; 
}
?>
</body>
</html>