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
  
  Numero1: <input type="int" name="num1"> <br>
  
  Numero2: <input type="int" name="num2"> <br>

  <input type="submit" value="Submit">
</form>


<?php
if (isset($_GET['name'])) {
    $name = htmlspecialchars($_GET['name']);
    echo "<br>" ;
    echo "Bienvenido: ",$name;
    echo "<br>" ;
    $Numero1 = htmlspecialchars($_GET['num1']);
    echo "<br>" ;
    $Numero2 = htmlspecialchars($_GET['num2']);
    
    if($Numero1 % 2 == 0){
        $Par1= "par";
    }
    else{
        $Par1= "impar";
    }
    if($Numero2 % 2 == 0){
        $Par2= "par";
    }
    else{
        $Par2= "impar"; 
    }
    if($Par1== "par"){
        $color1= "green";
        $color3= "yellow";
    }
    if($Par1== "impar"){
        $color1= "yellow";
        $color3= "green";
    }
    if($Par2== "par"){
        $color2= "green";
        $color4= "yellow";
    }
    if($Par2== "impar"){
        $color2= "yellow";
        $color4= "green";
    }




    echo "El numero ", $Numero1 ," es ", $Par1, " y el numero " , $Numero2, " es ", $Par2;
    echo "<br>" ; 
    while ($Numero1 >= $Numero2){
                echo "<font color = '$color2' >· $Numero2</font> <br>";
                if($Numero1 == $Numero2){
                    break;
                }
                $Numero2 ++;
                echo "<font color = '$color4' >· $Numero2</font> <br>";
                $Numero2 ++;
            }
     while ($Numero2 >= $Numero1){
                echo "<font color = '$color1' >· $Numero1</font> <br>";
               if($Numero1 == $Numero2){
                    break;
                } 
                $Numero1 ++;
                
                echo "<font color = '$color3' >· $Numero1</font> <br>";
                $Numero1 ++;
            }
}
?>
</body>
</html>