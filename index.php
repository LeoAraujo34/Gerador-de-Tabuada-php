<?php
$resultadoTabuada = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero = isset($_POST["numero"]) ? (int) $_POST["numero"] : 0;

    if ($numero >= 1 && $numero <= 10) {

        $resultadoTabuada .= "<h2>Tabuada do número $numero</h2>";

        for ($i = 0; $i <= 10; $i++) {

            $resultado = $numero * $i;
            $classe = ($resultado % 2 == 0) ? "par" : "impar";

            $resultadoTabuada .= "<p class='$classe'>$numero x $i = $resultado</p>";
        }
    } else {
        $resultadoTabuada = "<p style='color:red;'>Digite um número entre 1 e 10.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tabuada em PHP</title>
    <link rel="stylesheet" href="form.css"/>
</head>
<body>
<div class="container">
    <h1>Gerador de Tabuada</h1>

    <form method="POST">
        <input type="number" name="numero" min="1" max="10" required>
        <br>
        <button type="submit">Gerar</button>
    </form>
    <div>
        <?= $resultadoTabuada ?>
    </div>
</div>
</body>
</html>