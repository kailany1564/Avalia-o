<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h2>Resultado do Aluno</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nota1 = $_POST["nota1"];
        $nota2 = $_POST["nota2"];
        $nota3 = $_POST["nota3"];
        $nota4 = $_POST["nota4"];

        // Cálculo da média
        $media = ($nota1 + $nota2 + $nota3 + $nota4) / 4;

        echo "<p>Média: <strong>" . number_format($media, 2, ',', '.') . "</strong></p>";

        // Verifica situação
        if ($media >= 7) {
            echo "<p>Status: <span style='color:green;'>Aprovado ✅</span></p>";
        } elseif ($media >= 4) {
            echo "<p>Status: <span style='color:orange;'>Prova Final ⚠️</span></p>";
        } else {
            echo "<p>Status: <span style='color:red;'>Reprovado ❌</span></p>";
        }
    } else {
        echo "<p>Nenhuma nota enviada.</p>";
    }
    ?>
</body>
</html>
