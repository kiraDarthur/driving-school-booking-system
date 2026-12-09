<?php
include_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html>
<head>
        <meta charset="utf-8">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <style>
            .gradient-custom {
                background: #6a11cb;
                background: -webkit-linear-gradient(to right, rgba(106, 17, 203, 1), rgba(37, 117, 252, 1));
                background: linear-gradient(to right, rgba(106, 17, 203, 1), rgba(37, 117, 252, 1))
            }
        </style>
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">CINEL FIT</a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" href="home.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="listar_aulas.php">Listar Aulas</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="marcar_aula.php">Marcar Aula</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="editar_contacto.php">Alterar Contacto</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="sair.php">Sair</a>
            </li>
            <li class="nav-item">
              <span class="nav-link active"><?php echo "olá ".$_SESSION['nomeAluno']; ?></span>
            </li>
          </ul>
        </div>
      </div>
    </nav>
</header>

<section class="gradient-custom vh-100">
    <div class="container py-5">
        <div class="card bg-dark text-white p-4">
            <h3>CINEL FIT - Área do Aluno</h3>
            <p>Nome: <?php echo $_SESSION['nomeAluno']; ?></p>
            <p>Contacto: <?php echo $_SESSION['contactoAluno']; ?></p>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>