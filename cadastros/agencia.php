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
                <h3>Agência</h3>
            </header>
            <div class="caixa-input">
                <label for="numero_agencia">N° Agência:</label>
                <input type="number" name="numero_agencia" id="numero_agencia">
            </div>
            <div class="caixa-input">
                <label for="idinstituicao_financeira">ID Instituição:</label>
                <select name="idinstituicao_financeira" id="idinstituicao_financeira">
                    <?php
                    $sv = "localhost";
                    $user = "root";
                    $pass = "";
                    $db = "benebank";

                    $con = mysqli_connect($sv, $user, $pass, $db);

                    $coletando = "SELECT * FROM instituicao_financeira";

                    $executando = mysqli_query($con, $coletando);

                    while ($linha = mysqli_fetch_array($executando)) {
                        echo "<option value='" . $linha['idinstituicao_financeira'] . "'>" . $linha['nome_banco'] . "</option>";
                    }

                    mysqli_close($con);
                    ?>
                </select>
            </div>
            <div class="caixa-input">
                <label for="endereco">Endereço:</label>
                <input type="text" name="endereco" id="endereco">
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

    $numero_agencia = $_POST['numero_agencia'];
    $idinstituicao_financeira = $_POST['idinstituicao_financeira'];
    $endereco = $_POST['endereco'];

    $inserindo = "INSERT INTO agencia(
            numero_agencia,
            idinstituicao_financeira,
            endereco
        )VALUES(
            '$numero_agencia',
            '$idinstituicao_financeira',
            '$endereco'
        )";

    mysqli_query($con, $inserindo);

    mysqli_close($con);
}
?>