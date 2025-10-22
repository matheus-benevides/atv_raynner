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
    <button onclick="window.location.href='../index.php'"><i class="bi bi-arrow-left"></i></button>
    <?php
    $sv = "localhost";
    $user = "root";
    $pass = "";
    $db = "benebank";

    $con = mysqli_connect($sv, $user, $pass, $db);

    $coletando = "SELECT * FROM cliente_correntista";

    $executando = mysqli_query($con, $coletando);

    echo "<table>";
    echo "<thead>";
    echo "<th>ID Cliente</th>";
    echo "<th>Nome</th>";
    echo "<th>Endereço</th>";
    echo "<th>CPF</th>";
    echo "<th>Telefone</th>";
    echo "<th>Data</th>";
    echo "<th>Ações</th>";
    echo "</thead>";
    echo "<tbody>";
    while ($linha = mysqli_fetch_array($executando)) {
        echo "<tr>";
        echo "<td>" . $linha['idcliente_correntista'] . "</td>";
        echo "<td>" . $linha['nome'] . "</td>";
        echo "<td>" . $linha['endereco'] . "</td>";
        echo "<td>" . $linha['cpf'] . "</td>";
        echo "<td>" . $linha['telefone'] . "</td>";
        echo "<td>" . $linha['data_nascimento'] . "</td>";
        echo "<td><div class='btns_acoes'><a href='deletar.php?id=" . $linha['idcliente_correntista'] . "&para=idcliente_correntista'>Deletar</a></div></td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";

    ?>

    <script src="../_js/script.js" defer></script>
</body>

</html>