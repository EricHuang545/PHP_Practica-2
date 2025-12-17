<!DOCTYPE html>
<html lang="en">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload</title>
</head>
 
<body>
 
    <?php
    if (isset($_POST['num']) && isset($_POST["extension"]) && isset($_FILES["fileToUpload"])) {
 
        $num = (int)$_POST['num'];
        $fileType = $_POST['extension'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, flags: PATHINFO_EXTENSION));
 
 
        $maxSizeBytes = $num * 1024 * 1024;
 
        if (file_exists($target_file)) {
            echo "El archivo ya existe.";
        }
       
        elseif ($_FILES["fileToUpload"]["size"] <= $maxSizeBytes && $imageFileType == $fileType) {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                echo "La imagen se ha guardado en: " . $target_file;
            } else {
                echo "Error al guardar la imagen.";
            }
        } else {
            echo "Archivo inválido: extensión o tamaño incorrecto.";
        }
    }
    ?>
 
    <form action="" method="post" enctype="multipart/form-data">
        Archivo: <input type="file" name="fileToUpload" id="fileToUpload"><br>
        Extensión:
        <select name="extension" id="extension">
            <option value="jpg">jpg</option>
            <option value="png">png</option>
            <option value="pdf">pdf</option>
        </select><br>
        Tamaño MAX (MB): <input type="number" name="num" required><br>
        <input type="submit" value="Upload Image" name="submit">
    </form>
 
</body>
 
</html>
 