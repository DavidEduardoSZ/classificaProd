<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aff</title>
</head>
 
<body>

 <h2>seguinte,</h2>
 <p>esse codigo nao tem nada front end, veja o back-end!</p>
 <h1 id="carinhafofa">:3</h1>

<?php
 
class ClassificaProd 
{
    public function classificaProduto($quantidade, $validade, $temperatura) 
    {
        if ($quantidade <= 0 || $temperatura < -30 || $temperatura > 40) {
            return "erro";
        }
        if ($validade <= 0 || $temperatura > 10) {
            return "DESCARTE";
        }
        if ($validade >= 1 && $validade <= 3 && $temperatura <= 10) {
            return "PROMOCAO";
        }
        if ($validade > 3 && $temperatura <= 10) {
            return "PRATELEIRA";
        }

        return "erro";
    }
}
 
?>
 
</body>

 
</html>