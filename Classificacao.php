<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dia da Semana</title>
    <link rel="stylesheet" href="stylees.css">
</head>

<body>
    <h2>Informe um número (1 a 7)</h2> <!-- Pegando as informações com o usuário limitando entre 1 à 7 -->
    <form method="post">
        <input type="number" name="numero" min="1" max="7" required>
        <br>
        <input type="submit" value="Verificar Dia">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $numero = $_POST['numero'];
        $dia = "";
        $classe = ""; // Fazendo a operação dos números informados para classificação
    
        switch ($numero) {
            case 1:
                $dia = "Segunda-feira";
                $classe = "valido";
                break;
            case 2:
                $dia = "Terça-feira";
                $classe = "valido";
                break;
            case 3:
                $dia = "Quarta-feira";
                $classe = "valido";
                break;
            case 4:
                $dia = "Quinta-feira";
                $classe = "valido";
                break;
            case 5:
                $dia = "Sexta-feira";
                $classe = "valido";
                break;
            case 6:
                $dia = "Sábado";
                $classe = "valido";
                break;
            case 7:
                $dia = "Domingo";
                $classe = "valido";
                break;
            default:
                $dia = "Número inválido!";
                $classe = "invalido";
        }

        echo "<p class='$classe'>$dia</p>";
    }
    ?>
</body>

</html>