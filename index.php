<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeneBank</title>
    <!-- Css -->
    <link rel="stylesheet" href="_css/style.css">
    <!-- Icones Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <section class="caixa-principal">
        <div class="caixa-items">
            <button id="btnSS" onclick="window.location.href='cadastros/instituicao.php'">Cadastrar Instituição</button>
            <button id="btnSS" onclick="window.location.href='cadastros/agencia.php'">Cadastrar Agência</button>
            <button id="btnSS" onclick="window.location.href='cadastros/cliente.php'">Cadastrar Cliente</button>
            <button id="btnSS" onclick="window.location.href='cadastros/conta.php'">Cadastrar Conta Bancaria</button>
            <button id="btnSS" onclick="window.location.href='cadastros/movimentacao.php'">Cadastrar Movimentação</button>
            <button id="btnSS" onclick="window.location.href='exibicao/exibirInstituicao.php'">Exibir Instituições</button>
            <button id="btnSS" onclick="window.location.href='exibicao/exibirAgencia.php'">Exibir Agências</button>
            <button id="btnSS" onclick="window.location.href='exibicao/exibirCliente.php'">Exibir Clientes</button>
            <button id="btnSS" onclick="window.location.href='exibicao/exibirContas.php'">Exibir Contas Bancarias</button>
            <button id="btnSS" onclick="window.location.href='exibicao/exibirMovimentacao.php'">Exibir Movimentações</button>
        </div>
    </section>

    <!-- Js -->
    <script src="_js/script.js" defer></script>
</body>

</html>