<?php
session_start();

if(!isset($_SESSION['idAluno']) || !isset($_SESSION['nomeAluno']))
{
    header("location: index.php");
    exit;
}
?>