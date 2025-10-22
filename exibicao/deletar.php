<?php
$sv = "localhost";
$user = "root";
$pass = "";
$db = "benebank";

$con = mysqli_connect($sv, $user, $pass, $db);

$id = $_GET['id'];
$para = $_GET['para'];

if ($para == "idagencia") {
    $sql = "DELETE FROM agencia WHERE idagencia = $id";
    mysqli_query($con, $sql); 
} else if ($para == "idcliente_correntista") {
    $sql = "DELETE FROM cliente_correntista WHERE idcliente_correntista = $id";
    mysqli_query($con, $sql);
} else if ($para == "conta_bancaria") {
    $sql = "DELETE FROM conta_bancaria WHERE idconta_bancaria = $id";
    mysqli_query($con, $sql);
} else if ($para == "instituicao_financeira") {
    $sql = "DELETE FROM instituicao_financeira WHERE idinstituicao_financeira = $id";
    mysqli_query($con, $sql);
} else if ($para == "movimentacao") {
    $sql = "DELETE FROM movimentacao WHERE idmovimentacao = $id";
    mysqli_query($con, $sql);
}

header('Location: ../index.php');
