<?php

# Variáveis da aplicação
$nome = "";
$email = "";
$idade = "";
$cidade = "";
$curso = "";
$mensagem = "";
$sucesso = false;

$cursos = ["Desenvolvimento Web", "Banco de Dados", "Inteligência Artificial"];

# Protege um valor antes de exibi-lo na página
function seguro($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
}

# Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    # Recebe os dados e remove espaços do início e do final
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $idade = trim($_POST["idade"] ?? "");
    $cidade = trim($_POST["cidade"] ?? "");
    $curso = trim($_POST["curso"] ?? "");

    # Validações, na ordem pedida
    if ($nome === "") {
        $mensagem = "O nome é obrigatório.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "Informe um e-mail válido.";
    } elseif (filter_var($idade, FILTER_VALIDATE_INT) === false || (int) $idade < 16) {
        $mensagem = "A idade mínima é 16 anos.";
    } elseif ($cidade === "") {
        $mensagem = "Informe a cidade.";
    } elseif (!in_array($curso, $cursos, true)) {
        $mensagem = "Selecione um curso.";
    } else {
        $mensagem = "Inscrição realizada com sucesso!";
        $sucesso = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrição — Workshop EventTech</title>
</head>
<body>

    <h1>Inscrição — Workshop EventTech</h1>

    <form method="POST">

        <label for="nome">Nome completo:</label>
        <input type="text" id="nome" name="nome" value="<?= seguro($nome) ?>">
        <br><br>

        <label for="email">E-mail:</label>
        <input type="text" id="email" name="email" value="<?= seguro($email) ?>">
        <br><br>

        <label for="idade">Idade:</label>
        <input type="number" id="idade" name="idade" value="<?= seguro($idade) ?>">
        <br><br>

        <label for="cidade">Cidade:</label>
        <input type="text" id="cidade" name="cidade" value="<?= seguro($cidade) ?>">
        <br><br>

        <label for="curso">Curso desejado:</label>
        <select id="curso" name="curso">
            <option value="">Selecione...</option>
            <?php foreach ($cursos as $opcao): ?>
                <option value="<?= seguro($opcao) ?>" <?= $curso === $opcao ? "selected" : "" ?>><?= seguro($opcao) ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <button type="submit">Inscrever-se</button>

    </form>

    <?php if ($mensagem !== ""): ?>
        <p style="color: <?= $sucesso ? "green" : "red" ?>"><?= $mensagem ?></p>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <p>Nome: <?= seguro($nome) ?></p>
        <p>Cidade: <?= seguro($cidade) ?></p>
        <p>Curso: <?= seguro($curso) ?></p>
    <?php endif; ?>

</body>
</html>
