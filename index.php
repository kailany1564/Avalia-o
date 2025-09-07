<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Média</title>
</head>
<body>
    <h2>Calcular Média do Aluno</h2>
    <form action="resultado.php" method="post">
        <label>Nota 1:</label>
        <input type="number" name="nota1" step="0.01" min="0" max="10" required><br><br>
        
        <label>Nota 2:</label>
        <input type="number" name="nota2" step="0.01" min="0" max="10" required><br><br>
        
        <label>Nota 3:</label>
        <input type="number" name="nota3" step="0.01" min="0" max="10" required><br><br>
        
        <label>Nota 4:</label>
        <input type="number" name="nota4" step="0.01" min="0" max="10" required><br><br>
        
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
