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
                <h3>Conta Bancaria</h3>
            </header>
            <div class="caixa-input">
                <label for="numero_conta">N° da Conta:</label>
                <input type="number" name="numero_conta" id="numero_conta">
            </div>
            <div class="caixa-input">
                <label for="idcliente">ID Cliente:</label>
                <select name="idcliente" id="idcliente">
                    <?php
                    $sv = "localhost";
                    $user = "root";
                    $pass = "";
                    $db = "benebank";

                    $con = mysqli_connect($sv, $user, $pass, $db);

                    $consulta = "SELECT * FROM cliente_correntista";

                    $executando = mysqli_query($con, $consulta);

                    while ($linha = mysqli_fetch_array($executando)) {
                        echo "<option value='" . $linha['idcliente_correntista'] . "'>" . $linha['nome'] . "</option>";
                    }

                    mysqli_close($con);
                    ?>
                </select>
            </div>
            <div class="caixa-input">
                <label for="idagencia">ID Agência:</label>
                <select name="idagencia" id="idagencia">
                    <?php
                    $sv = "localhost";
                    $user = "root";
                    $pass = "";
                    $db = "benebank";

                    $con = mysqli_connect($sv, $user, $pass, $db);

                    $consulta = "SELECT * FROM agencia";

                    $executando = mysqli_query($con, $consulta);

                    while ($linha = mysqli_fetch_array($executando)) {
                        echo "<option value='" . $linha['idagencia'] . "'>" . $linha['numero_agencia'] . "</option>";
                    }

                    mysqli_close($con);
                    ?>
                </select>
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

    $numero_conta = $_POST['numero_conta'];
    $idcliente = $_POST['idcliente'];
    $idagencia = $_POST['idagencia'];

    $inserindo = "INSERT INTO conta_bancaria(
            numero_conta,
            idcliente,
            idagencia
        )VALUES(
            '$numero_conta',
            '$idcliente',
            '$idagencia'
        )";

    mysqli_query($con, $inserindo);

    mysqli_close($con);
}
?>