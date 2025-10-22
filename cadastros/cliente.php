<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeneBank</title>
    <!-- Css -->
    <link rel="stylesheet" href="../_css/style.css">
    <!-- Icones Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <section class="caixa-principal">
        <form class="caixa-form" method="POST">
            <header>
                <h3>Cliente</h3>
            </header>
            <div class="caixa-input">
                <label for="nome">Nome:</label>
                <input type="text" name="nome" id="nome">
            </div>
            <div class="caixa-input">
                <label for="endereco">Endereço:</label>
                <input type="text" name="endereco" id="endereco">
            </div>
            <div class="caixa-input">
                <label for="cpf">CPF:</label>
                <input type="text" name="cpf" id="cpf">
            </div>
            <div class="caixa-input">
                <label for="telefone">Telefone:</label>
                <input type="tel" name="telefone" id="telefone">
            </div>
            <div class="caixa-input">
                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" name="data_nascimento" id="data_nascimento">
            </div>
            <div class="caixa-btn">
                <button>Cadastrar</button>
            </div>
        </form>
    </section>

    <!-- Js -->
    <script src="_js/script.js" defer></script>
</body>

</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sv = "localhost";
    $user = "root";
    $pass = "";
    $db = "benebank";

    $con = mysqli_connect($sv, $user, $pass, $db);

    $nome = $_POST['nome'];
    $endereco = $_POST['endereco'];
    $cpf = $_POST['cpf'];
    $telefone = $_POST['telefone'];
    $data_nascimento = $_POST['data_nascimento'];

    $inserindo = "INSERT INTO cliente_correntista(
            nome,
            endereco,
            cpf,
            telefone,
            data_nascimento
        )VALUES(
            '$nome',
            '$endereco',
            '$cpf',
            '$telefone',
            '$data_nascimento'
        )";

    mysqli_query($con, $inserindo);

    mysqli_close($con);
}
?>