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

<h2>Introduce numeros</h2>
<form method="get">
    
  Number1: <input type="int" name="num1"> <br>
  
  Number2: <input type="int" name="num2"> <br>

  <input type="submit" value="Submit">
</form>


<?php
if (isset($_GET['num1'])) {
    $Numero1 = htmlspecialchars($_GET['num1']);
    echo "<br>" ;
    $Numero2 = htmlspecialchars($_GET['num2']);
    
    if ($Numero1 < $Numero2){
        echo "El numero ", $Numero2 , " es mayor que el numero ", $Numero1;
    }
    else if ($Numero1 > $Numero2){
        echo "El numero ", $Numero1 , " es mayor que el numero ", $Numero2;
    }
    else if ($Numero1 == $Numero2){
        echo "El numero ", $Numero1 , " es igual que el numero ", $Numero2;
    }
}
?>
</body>
</html>