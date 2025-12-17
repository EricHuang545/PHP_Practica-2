<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
    if (isset($_GET["number1"])){
        $number1 = htmlspecialchars(string: $_GET["number1"]);
        $number2 = htmlspecialchars(string: $_GET["number2"]);
        if ($number1>$number2){
            echo "El numero ".$number1." es mas grande que el numero ".$number2;
        } else if ($number1<$number2){
            echo "El numero ".$number1." es mas pequeño que el numero ".$number2;
        } else {
            echo "El numero ".$number1." es igual que el numero ".$number2;
        }
    }
    ?>

    <h2>Introduce Numeros</h2>
    <form method="get">
        Numero 1<br>
        <input type="number" name="number1"><br>
        Numero 2<br>
        <input type="number" name="number2"><br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>