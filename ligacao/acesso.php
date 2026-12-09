<?php
$servidor = "localhost";
$utilizador = "root";
$password = "";
$bd = "cinelfit";

$ligacao = mysqli_connect($servidor, $utilizador, $password, $bd);

if (!$ligacao) {
    die("Erro na ligacao: " . mysqli_connect_error());
}

mysqli_set_charset($ligacao, "utf8mb4");
?>