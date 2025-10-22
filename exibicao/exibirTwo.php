<?php 
$sv = "localhost";
$user = "root";
$pass = "";
$db = "benebank";

$sql = "SELECT movimetacao.idconta_bancaria,
            movimentacao.idagencia
        FROM
            movimentacao
        INNER JOIN
            movimentacao on movimentacao.idconta 
"

// select conta_bancaria.idcliente,
//        conta_bancaria.numero_conta,
//        conta_bancaria.idagencia,
//        agencia.endereco,
// 	   cliente_correntista.nome, 
//        cliente_correntista.endereco
// from 
//        conta_bancaria
// inner join
//        cliente_correntista on conta_bancaria.idcliente = cliente_correntista.idcliente_correntista
// inner join
//        agencia on conta_bancaria.idagencia = agencia.idagencia;

?>