<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Exercici7.css">
</head>

<body>
    <?php
    if (isset($_GET['submit'])) {
        $j1 = htmlspecialchars($_GET['jugador1']);
        $j2 = htmlspecialchars($_GET['jugador2']);
        $o1 = htmlspecialchars($_GET['objeto1']);
        $o2 = htmlspecialchars($_GET['objeto2']);
        $rondas = intval($_GET['num']);
        $number = htmlspecialchars($_GET['num']);
        if ($number <= 0 || $number > 10) {
            echo "Introduce un número de rondas válido (1-10).";
        } else {
            $victorias1 = 0;
            $victorias2 = 0;

            echo "<div class='tabla'>";
            echo "<h2>Resultados por ronda</h2>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr>
            <th>Ronda</th>
            <th>$j1</th>
            <th>$j2</th>
            <th>Ganador</th>
          </tr>";

            for ($i = 1; $i <= $rondas; $i++) {

                if ($o1 == "Salten") {
                    $p1 = rand(1, 8);
                } else {
                    $p1 = rand(1, 4) + rand(1, 4);
                }

                if ($o2 == "Salten") {
                    $p2 = rand(1, 8);
                } else {
                    $p2 = rand(1, 4) + rand(1, 4);
                }


                if ($p1 > $p2) {
                    $ganador = $j1;
                    $victorias1++;
                } elseif ($p2 > $p1) {
                    $ganador = $j2;
                    $victorias2++;
                } else {
                    $ganador = "Empate";
                }

                echo "<tr>
                <td>$i</td>
                <td>$p1</td>
                <td>$p2</td>
                <td>$ganador</td>
              </tr>";
            }

            echo "</table>";

            echo "<h2>Ganador Final:</h2>";

            if ($victorias1 > $victorias2) {
                echo "¡Ha ganado $j1!";
            } elseif ($victorias2 > $victorias1) {
                echo "¡Ha ganado $j2!";
            } else {
                echo "¡La partida terminó en empate!";
            }
            echo "</div>";
        }
    }
    ?>

    <form method="get">
        <div class="titulo">
            <h1>Exercise 7</h1>
        </div>
        <div class="jugador1">
            <div class="cuadro">
                <h3>Jugador 1</h3>
                Luchador:<br>
                <select name="jugador1" id="jugador1">
                    <option value="Doraemon">Doraemon</option>
                    <option value="Nobita">Nobita</option>
                </select><br>
                Objecto:<br>
                <select name="objeto1" id="objeto1">
                    <option value="Salten">Salten 1d8</option>
                    <option value="Nobita">Dorayaki 2d4</option>
                </select><br>
            </div>
        </div>
        <div class="jugador2">
            <div class="cuadro">
                <h3>Jugador 2</h3>
                Luchador:<br>
                <select name="jugador2" id="jugador2">
                    <option value="Doraemon">Doraemon</option>
                    <option value="Nobita">Nobita</option>
                </select><br>
                Objecto:<br>
                <select name="objeto2" id="objeto2">
                    <option value="Salten">Salten 1d8</option>
                    <option value="Nobita">Dorayaki 2d4</option>
                </select><br>
            </div>
        </div>
        <div class="ronda">
            Rondas (1-10):<br>
            <input type="number" name="num"><br>
            <input type="submit" name="submit" value="¡Luchar!">
        </div>
    </form>
</body>

</html>