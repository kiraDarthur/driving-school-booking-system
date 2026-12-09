<?php
session_start();
if(!isset($_SESSION['idAluno']) || $_SESSION['nivelAluno'] != 0){
    header("location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container py-5">
        <div class="alert alert-warning" role="alert">
            A remoção de utilizadores não está disponível nesta versão.
        </div>
        <a href="home.php" class="btn btn-dark">Voltar ao Painel Admin</a>
    </div>
</body>
</html>