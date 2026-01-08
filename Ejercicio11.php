<!DOCTYPE html>
<html>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $tamaño = $_POST["extension"] ?? "";
    $maxTam = $_POST["maxSize"] ?? "";
    if (isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["error"] == 0) {
 
        $target_dir = "upload/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
 
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        $uploadOk = 1;
        $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
 
       
        if ($fileType != $tamaño) {
            echo "Su archivo no es compatible seleccione un .jpg .png o .pdf<br>";
            $uploadOk = 0;
        }
 
       
        if ($_FILES["fileToUpload"]["size"] > $maxTam) {
            echo "Su archivo es demasiado grande.<br>";
            $uploadOk = 0;
        }
 
       
        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                echo "El archivo " . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . " se ha subido<br>";
            } else {
                echo "El archivo no se ha subido ERROR.<br>";
            }
        }
    } else {
        echo "Seleccione su archivo.<br>";
    }
}
?>
 
<h2>Subida de un archivo</h2>
 <form action="Ejercicio11.php" method="post" enctype="multipart/form-data">
    Archivo: <input type="file" name="fileToUpload"><br><br>
    Extensión:
    <select name="extension">
        <option value="">-- Selecciona --</option>
        <option value="jpg">jpg</option>
        <option value="png">png</option>
        <option value="pdf">pdf</option>
    </select><br><br>
    Tamaño MAX : <input type="size" name="maxSize" placeholder="Ej: 1000000000000"><br><br>
    <input type="submit" value="Subir">
</form>