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
        $name = htmlspecialchars(string: $_GET["name"]);
        $number1 = htmlspecialchars($_GET["number1"]);
        $number2 = htmlspecialchars($_GET["number2"]);
        echo "Welcome " . $name . "<br>";
        if ($number1>=0 && $number2<=15){
            if ($number1 % 2 ==0 && $number2 % 2 == 0){
                echo $number1 . " is even and " . $number2 . " is even.". "<br>";
            }else if ($number1 % 2 ==0 && $number2 % 2 != 0){
                echo $number1 . " is even and " . $number2 . " is odd.". "<br>";
            }else if ($number1 % 2 !=0 && $number2 % 2 == 0){
                echo $number1 . " is odd and " . $number2 . " is even.". "<br>";
            } else if ($number1 % 2 !=0 && $number2 % 2 != 0){
                echo $number1 . " is odd and " . $number2 . " is odd.". "<br>";
            }
            for ($i=$number1; $i<=$number2;$i++){
                if ($i % 2 == 0){
                    echo "<span style='color:green;'>$i</span><br>";
                } else {
                    echo "<span style='color:yellow;'>$i</span><br>";
                }
            }
        } else {
            echo "Esta fuera de parametro. Hay que ser numero entre 0 y 15.";
        }
}

    ?>

<h2>Datos personales</h2>
    <form method="get">
        Nombre
        <input type="text" name="name"><br>
        Numero 1
        <input type="number" name="number1"><br>
        Numero 2
        <input type="number" name="number2"><br>
        <input type="submit" value="Enviar">
    </form>
</body>

</html>