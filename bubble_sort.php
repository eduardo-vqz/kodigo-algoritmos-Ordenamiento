<?php
function bubbleSortDesc($arr)
{
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] < $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
    return $arr;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Bubble Sort</title>
    <link rel="stylesheet" href="Css/styles.css">
</head>

<body>

    <div class="container">
        <h1>Bubble Sort (Descendente)</h1>

        <div class="card">
            <form method="POST">
                <label>Ingrese números separados por coma:</label>
                <input type="text" name="numeros" placeholder="Ej: 10, -5, 8, 10, 3">
                <button type="submit">Ordenar</button>
            </form>

            <?php
            if (isset($_POST['numeros'])) {
                $input = explode(",", $_POST['numeros']);
                $original = array_map('trim', $input);
                $ordenada = bubbleSortDesc($original);

                echo "<h3>Lista original:</h3><pre>";
                print_r($original);
                echo "</pre>";

                echo "<h3>Lista ordenada (descendente):</h3><pre>";
                print_r($ordenada);
                echo "</pre>";
            }
            ?>

            <a href="index.php" class="btn">Volver al inicio</a>
        </div>

    </div>
</body>

</html>