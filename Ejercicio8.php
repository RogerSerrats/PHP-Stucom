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
    
    if ($Numero1 > 20 | $Numero2 > 20){
        echo "<h2>Numero incompatible</h2>";
    }
    else{
        if ($Numero1 > $Numero2){
            $Numero3 = $Numero1;
            $Numero4 = $Numero2;
            echo "<h2> Lista de menor a mayor </h2>";
            while ($Numero1 >= $Numero2){
                echo "<font color = 'blue' >· $Numero2</font> <br>";
                $Numero2 ++;
            }
            echo "<h2> Lista de mayor a menor </h2>";
            while ($Numero4 <= $Numero3){
                echo "<font color = 'red' >· $Numero3</font> <br>";
                $Numero3 --;
            }    

        }
        else if ($Numero1 < $Numero2){
            $Numero3 = $Numero1;
            $Numero4 = $Numero2;
        echo "<h2> Lista de menor a mayor </h2>";
         while ($Numero2 >= $Numero1){
                echo "<font color = 'red' >· $Numero1</font> <br>";
                $Numero1 ++;
            }
          echo "<h2> Lista de mayor a menor </h2>";
          while ($Numero4 >= $Numero3){
                echo "<font color = 'blue' >· $Numero4</font> <br>";
                $Numero4 --;
            }    
        }

    }
}
?>
</body>
</html>