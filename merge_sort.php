<?php
function mergeSort($arr)
{
    if (count($arr) <= 1) return $arr;

    $middle = floor(count($arr) / 2);
    $left = array_slice($arr, 0, $middle);
    $right = array_slice($arr, $middle);

    return merge(mergeSort($left), mergeSort($right));
}

function merge($left, $right)
{
    $result = [];
    while (count($left) > 0 && count($right) > 0) {
        if (strtolower($left[0]) < strtolower($right[0])) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }
    return array_merge($result, $left, $right);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Merge Sort</title>
    <link rel="stylesheet" href="Css/styles.css">
</head>

<body>

    <div class="container">
        <h1>Merge Sort (Palabras)</h1>

        <div class="card">
            <form method="POST">
                <label>Ingrese palabras separadas por coma:</label>
                <input type="text" name="palabras" placeholder="Ej: perro, árbol, sol, luna">
                <button type="submit">Ordenar</button>
            </form>

            <?php
            if (isset($_POST['palabras'])) {
                $input = explode(",", $_POST['palabras']);
                $original = array_map('trim', $input);
                $ordenada = mergeSort($original);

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