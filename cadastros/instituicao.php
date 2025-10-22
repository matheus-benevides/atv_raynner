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
                <h3>Instituição Financeira</h3>
            </header>
            <div class="caixa-input">
                <label for="nomebanco">Nome Banco:</label>
                <input type="text" name="nomebanco" id="nomebanco">
            </div>
            <div class="caixa-input">
                <label for="codigo">Código:</label>
                <input type="text" name="codigo" id="codigo">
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

    $nomebanco = $_POST['nomebanco'];
    $codigo = $_POST['codigo'];

    $inserindo = "INSERT INTO instituicao_financeira(
            nome_banco,
            codigo
        )VALUES(
            '$nomebanco',
            '$codigo'
        );";

    mysqli_query($con, $inserindo);

    mysqli_close($con);
}
?>