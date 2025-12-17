<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    if (isset($_GET["number1"])) {
        $number1 = htmlspecialchars($_GET["number1"]);
        $number2 = htmlspecialchars($_GET["number2"]);
        if ($number1 >= 0 && $number2 <= 20 || $number1 <= 20 && $number2 >= 0) {
            if ($number1 < $number2) {
                echo "Lista de menor a mayor" . "<br>";
                for ($i = $number1; $i <= $number2; $i++) {
                    echo "· " . "<span style='color:blue;'>$i</span><br>";
                }
                echo "Lista de mayor a menor" . "<br>";
                for ($i = $number2; $i >= $number1; $i--) {
                    echo "· " . "<span style='color:red;'>$i</span><br>";
                }
            } else if ($number1 > $number2) {
                echo "Lista de menor a mayor" . "<br>";
                for ($i = $number2; $i <= $number1; $i++) {
                    echo "· " . "<span style='color:red;'>$i</span><br>";
                }
                echo "Lista de mayor a menor" . "<br>";
                for ($i = $number1; $i >= $number2; $i--) {
                    echo "· " . "<span style='color:blue;'>$i</span><br>";
                }
            }
        }
    }

    ?>

    <h2>Introcude Numeros Entre 0 y 20</h2>
    <form method="get">
        Numero 1
        <input type="number" name="number1"><br>
        Numero 2
        <input type="number" name="number2"><br>
        <input type="submit" value="Enviar">
    </form>
</body>

</html>