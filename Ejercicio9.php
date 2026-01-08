<!DOCTYPE html>
<html>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Se almacene en una carpeta de nombre "upload" en la misma ruta que el fichero php.
    $target_dir = "upload/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;

    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        echo "El archivo" . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . " se ha subido";
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}
?>

<!-- Crea un formulario que permita subir un archivo -->
<form action="Ejercicio9.php" method="post" enctype="multipart/form-data">
    Seleccione su archivo:<br><br>
    <input type="file" name="fileToUpload" id="fileToUpload"><br><br>
    <input type="submit" value="Upload Image" name="submit"><br>
</form>
