<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classifica produto</title>
</head>
<body>
 
    <form method="POST">
        <label>Quantidade:</label>
        <input type="number" name="qtd" required><br><br>
       
        <label>Validade (dias):</label>
        <input type="number" name="val" required><br><br>
       
        <label>Temperatura (°C):</label>
        <input type="number" name="temp" required><br><br>
       
        <button type="submit">Classificar</button>
    </form>
 
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $qtd = $_POST['qtd'];
        $val = $_POST['val'];
        $temp = $_POST['temp'];
 
        function classificaProduto($quantidade, $validade, $temperatura) {
           
            if ($quantidade <= 0 || $temperatura < -30 || $temperatura > 40) {
                return "erro";
            }
           
            if ($validade <= 0 || $temperatura > 10) {
                return "DESCARTE";
            }
       
            if ($validade >= 1 && $validade <= 3) {
                return "PROMOCAO";
            }
           
            if ($validade > 3) {
                return "PRATELEIRA";
            }
            return "erro";
        }
 
        $resultado = classificaProduto($qtd, $val, $temp);
        echo "<h2>Resultado: $resultado</h2>";
    }
    ?>
 
</body>
</html>