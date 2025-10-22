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
                <h3>Movimentação</h3>
            </header>
            <div class="caixa-input">
                <label for="idconta_bancaria">ID Conta Bancaria:</label>
                <select name="idconta_bancaria" id="idconta_bancaria">
                    <?php
                    $sv = "localhost";
                    $user = "root";
                    $pass = "";
                    $db = "benebank";

                    $con = mysqli_connect($sv, $user, $pass, $db);

                    $consulta = "SELECT * FROM conta_bancaria";

                    $executando = mysqli_query($con, $consulta);

                    while ($linha = mysqli_fetch_array($executando)) {
                        echo "<option value='" . $linha['idconta_bancaria'] . "'>" . $linha['numero_conta'] . "</option>";
                    }

                    mysqli_close($con);
                    ?>
                </select>
            </div>
            <div class="caixa-input">
                <label for="idagenda">ID Agênda:</label>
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
            <div class="caixa-input">
                <label for="descricao">Descrição:</label>
                <input type="text" name="descricao" id="descricao">
            </div>
            <div class="caixa-input">
                <label for="valor">Valor:</label>
                <input type="text" name="valor" id="valor">
            </div>
            <div class="caixa-input">
                <label for="tipo">Tipo de Movimentação:</label>
                <select name="tipo" id="tipo">
                    <option value="Debito">Debito</option>
                    <option value="Credito">Credito</option>
                </select>
            </div>
            <div class="caixa-input">
                <label for="data_hora">Data e Hora:</label>
                <input type="datetime-local" name="data_hora" id="data_hora">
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

    $idconta_bancaria = $_POST['idconta_bancaria'];
    $idagencia = $_POST['idagencia'];
    $descricao = $_POST['descricao'];
    $valor = $_POST['valor'];
    $tipo = $_POST['tipo'];
    $data_hora = $_POST['data_hora'];

    $inserindo = "INSERT INTO movimentacao(
            idconta_bancaria,
            idagencia,
            descricao,
            valor,
            tipo,
            data_hora
        )VALUES(
            '$idconta_bancaria',
            '$idagencia',
            '$descricao',
            '$valor',
            '$tipo',
            '$data_hora'
        );";

    mysqli_query($con, $inserindo);

    mysqli_close($con);
}
?>