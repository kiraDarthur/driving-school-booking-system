<?php
$aula = $_GET['aula'];
$dia = $_GET['dia'];

include 'ligacao/acesso.php';

$res = mysqli_query($ligacao, "SELECT COUNT(*) AS total FROM aulas WHERE nomeAula = '$aula' AND dataAula = '$dia' AND ativo = 0");
$dados = mysqli_fetch_assoc($res);

$vagas = 8 - $dados['total'];
if($vagas < 0){
    $vagas = 0;
}

echo "Vagas disponíveis: " . $vagas . " de 8";
?>