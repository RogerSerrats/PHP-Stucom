<!DOCTYPE html>
<html>
<body>

<h1 style= "margin-left: 43%;">LA BATALLA</h1>
 <form style= "margin-left: 43%;"action="Ejercicio12.php" method="post" enctype="multipart/form-data">
   Jugador 1
    <select name="extension1">
        <option value="">-- Selecciona --</option>
        <option value="Doraemon">Doraemon</option>
        <option value="Nobita">Nobita</option>
       
    </select><br><br>
    
    Objeto 1
    <select name="extension2">
        <option value="">-- Selecciona --</option>
        <option value="Sarten">Sarten 1d8</option>
        <option value="Dorayaki">Dorayaki 2d4</option>
        </select><br><br>
    Jugador 2
    <select name="extension3">
        <option value="">-- Selecciona --</option>
        <option value="Doraemon">Doraemon</option>
        <option value="Nobita">Nobita</option>
        </select><br><br>   


    Objeto 2
    <select name="extension4">
        <option value="">-- Selecciona --</option>
        <option value="Sarten">Sarten 1d8</option>
        <option value="Dorayaki">Dorayaki 2d4</option>
        </select><br><br>

        Rondas(1-10) <input type="int" name="Rondas"> <br><br>

        <button type="submit">¡A luchar!</button>
    
</form>

<?php
if (isset($_POST['Rondas'])) {
    $Personaje1 = htmlspecialchars($_POST['extension1']);
    echo "<br>" ;
    $Personaje2= htmlspecialchars($_POST['extension3']);
    $Objeto1= htmlspecialchars($_POST['extension2']);
    $Objeto2= htmlspecialchars($_POST['extension4']);
    $Rondas= htmlspecialchars($_POST['Rondas']);
    $Victorias1=0;
    $Victorias2=0;
    $Empates=0;
    
    if($Rondas<0|$Rondas>10){
        
        echo "<span style= 'margin-left: 37%;'> Numero de rondas incompatible seleccione un numero del 1 al 10</span>";
        echo "<br>";
    }
    else{
        for($i=1;$i<=$Rondas;$i++){
        echo "<span style= 'margin-left: 37%;'> Ronda $i</span>";
       
        if($Objeto1== "Sarten"){
            $Valor1= rand(1,8);
        } 
        else if($Objeto1== "Dorayaki"){  
            $Valor1= rand(1,4)+rand(1,4);

        }
        if($Objeto2== "Sarten"){
            $Valor2= rand(1,8);
        } 
        else if($Objeto2== "Dorayaki"){  
            $Valor2= rand(1,4)+rand(1,4);

        }
         echo "<span style= 'margin-left: 0%;'> $Personaje1 $Valor1 Puntos</span>";
        
         echo "<span style= 'margin-left: 0%;'> $Personaje2 $Valor2 Puntos</span>";
        
    if($Valor1<$Valor2){
        echo "<span style= 'margin-left: 0%;'>Ganador $Personaje2</span>";
        $Victorias2++;
    }
    if($Valor2<$Valor1){
        echo "<span style= 'margin-left: 0%;'>Ganador $Personaje1</span>";
        $Victorias1++;
    }
    if($Valor2==$Valor1){
        echo "<span style= 'margin-left: 0%;'>Empate</span>";
        $Empates++;
    }
    echo "<br>" ;
    }
 if($Victorias1<$Victorias2){
        echo "<h2 style= 'margin-left: 42%;'> Ganador final $Personaje2 </h2>";
        
    }
    if($Victorias1>$Victorias2){
        echo "<h2 style= 'margin-left: 42%;'> Ganador final $Personaje1 </h2>";
        
    }
    if($Victorias1==$Victorias2){
        echo "<h2 style= 'margin-left: 42%;'> Resultado final Empate</h2>";
        
    }   
    
}

}
?>
<?php
echo "<span style='margin-left: 65px;'>Victorias $Victorias1</span>"."<span style='margin-left: 500px;'>Empates $Empates</span>"."<span style='margin-left: 480px;'>Victorias $Victorias2</span>"; 
 echo "<br>" ;
 if($Personaje1=="Doraemon"){
    echo "<img class='Doraemon' src='Doraemon.webp' width='200' height='200' alt='Doraemon'>";
 }
 else if($Personaje1=="Nobita"){
    echo "<img class='Doraemon' src='Nobita.jpg' width='200' height='200' alt='Doraemon'>";
 }
if($Personaje2=="Doraemon"){
    echo "<img class='Doraemon' src='Doraemon.webp' width='200' height='200' style='margin-left: 68%;' alt='Doraemon'>";
 }
 else if($Personaje2=="Nobita"){
    echo "<img class='Doraemon' src='Nobita.jpg' width='200' height='200' style='margin-left: 68%;' alt='Doraemon'>";
 }
 

?>


</body>