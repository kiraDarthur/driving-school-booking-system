<?php
include_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html>
<head>
        <meta charset="utf-8">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anv3fM4OaYgVJcEtxJ1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">CINEL FIT</a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="home.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="listar_aulas.php">Listar Aulas</a>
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
<?php
    $mensagem = "";
    $hoje = date("Y-m-d");

    if(isset($_GET['aula_sucesso']) && $_GET['aula_sucesso'] == "OK"){
        $mensagem = "<div class='alert alert-success' role='alert'>Aula marcada! Vemo-nos lá 💪</div>";
    }

    include 'ligacao/acesso.php';

    if(isset($_GET['cancelar'])){
        $idCancelar = $_GET['cancelar'];
        $idAluno = $_SESSION['idAluno'];
        mysqli_query($ligacao, "UPDATE aulas SET ativo = 1 WHERE idAula = $idCancelar AND alunoId = $idAluno AND dataAula >= '$hoje'");
        header("location: listar_aulas.php");
        exit;
    }

    $idAluno = $_SESSION['idAluno'];
    //echo "SELECT * FROM aulas WHERE alunoId = $idAluno";
    // TODO: talvez usar prepare() aqui depois
    $res = mysqli_query($ligacao, "SELECT * FROM aulas WHERE ativo = 0 AND alunoId = $idAluno");
?>
<section>
    <div class="container py-5">
        <?php echo $mensagem; ?>
        <h3>As minhas aulas marcadas</h3>
        <p class="text-muted">Aqui podes ver e cancelar as tuas aulas</p>
        <table class="table table-striped">
            <thead>
                <tr style="text-align:center;">
                    <th>Id Aula</th>
                    <th>Aula</th>
                    <th>Data Aula</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php while($aulas = mysqli_fetch_assoc($res)): ?>
                <tr style="text-align:center;">
                    <td><?php echo $aulas['idAula']; ?></td>
                    <td><?php echo $aulas['nomeAula']; ?></td>
                    <td><?php echo $aulas['dataAula']; ?></td>
                    <td>
                        <?php if($aulas['dataAula'] >= $hoje): ?>
                            <a href="listar_aulas.php?cancelar=<?php echo $aulas['idAula']; ?>" class="btn btn-danger">Cancelar</a>
                        <?php else: ?>
                            <span>Aula já ocorreu</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>