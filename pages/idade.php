<?php

$nome = $_GET['nome'] ?? '';
$idade = $_GET['idade'] ?? '';

if (empty($nome)) {
    $mensagem = "Por favor, informe o nome.";
} elseif (!is_numeric($idade) || $idade < 0) {
    $mensagem = "Idade inválida!";
} else {
    $idade = (int)$idade;

    // Determinar faixa etária
    if ($idade < 12) {
        $faixa = "Criança";
    } elseif ($idade <= 18) {
        $faixa = "Adolescente";
    } elseif ($idade <= 25) {
        $faixa = "Jovem";
    } elseif ($idade <= 60) {
        $faixa = "Adulto";
    } else {
        $faixa = "Melhor idade";
    }

    // Verificar acesso
    if ($idade >= 18) {
        $acesso = "Bem-vindo, $nome!";
    } else {
        $acesso = "Acesso Negado! Apenas maiores de 18 podem ingressar!";
    }

    $mensagem = "<p>Nome: <strong>$nome</strong></p>" .
                "<p>Idade: <strong>$idade anos</strong></p>" .
                "<p>Faixa etária: <strong>$faixa</strong></p>" .
                "<p>$acesso</p>";
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="./../css/style.css">
</head>

<body>

    <div id="resultado">
        <h1>Resultado</h1>
        <p><?= $mensagem; ?></p>
    </div>

</body>

</html>
