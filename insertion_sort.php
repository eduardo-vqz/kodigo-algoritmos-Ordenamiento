<?php
function insertionSort($arr)
{
    for ($i = 1; $i < count($arr); $i++) {
        $key = $arr[$i];
        $j = $i - 1;

        while ($j >= 0 && strtolower($arr[$j]) > strtolower($key)) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }
        $arr[$j + 1] = $key;
    }
    return $arr;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Insertion Sort</title>
    <link rel="stylesheet" href="Css/styles.css">
</head>

<body>

    <div class="container">
        <h1>Insertion Sort (Nombres)</h1>

        <div class="card">
            <form method="POST">
                <label>Ingrese nombres separados por coma:</label>
                <input type="text" name="nombres" placeholder="Ej: María, Juan, Pedro, Alicia">
                <button type="submit">Ordenar</button>
            </form>

            <?php
            if (isset($_POST['nombres'])) {
                $input = explode(",", $_POST['nombres']);
                $original = array_map('trim', $input);
                $ordenada = insertionSort($original);

                echo "<h3>Lista original:</h3><pre>";
                print_r($original);
                echo "</pre>";

                echo "<h3>Lista ordenada alfabéticamente:</h3><pre>";
                print_r($ordenada);
                echo "</pre>";
            }
            ?>

            <a href="index.php" class="btn">Volver al inicio</a>
        </div>

    </div>
</body>

</html>