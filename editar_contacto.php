<?php
include_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">CINEL FIT</a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="listar_aulas.php">Listar Aulas</a></li>
            <li class="nav-item"><a class="nav-link" href="marcar_aula.php">Marcar Aula</a></li>
            <li class="nav-item"><a class="nav-link active" href="editar_contacto.php">Alterar Contacto</a></li>
            <li class="nav-item"><a class="nav-link" href="sair.php">Sair</a></li>
            <li class="nav-item"><span class="nav-link active"><?php echo "olá ".$_SESSION['nomeAluno']; ?></span></li>
          </ul>
        </div>
      </div>
    </nav>
</header>

<?php
    $mensagem = "";
    if(isset($_POST['cinel'])){
        if(!isset($_POST['contacto']) || trim($_POST['contacto']) === ""){
            $mensagem = "<div class='alert alert-danger' role='alert'>Preenche o contacto!</div>";
        }
        else{
            include 'ligacao/acesso.php';
            $contacto = $_POST['contacto'];
            $id = $_SESSION['idAluno'];
            $sql = "UPDATE alunos SET contactoAluno = '$contacto' WHERE idAluno = $id";
            $res = mysqli_query($ligacao, $sql);
            if($res){
                $_SESSION['contactoAluno'] = $contacto;
                $mensagem = "<div class='alert alert-success' role='alert'>Contacto atualizado!</div>";
            }
        }
    }
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <h3>Atualizar Contacto</h3>
            <p class="text-muted">Muda o teu contacto aqui</p>
            <?php echo $mensagem; ?>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label">Novo Contacto</label>
                    <input type="text" name="contacto" class="form-control" value="<?php echo $_SESSION['contactoAluno']; ?>">
                </div>
                <button type="submit" name="cinel" class="btn btn-primary">Guardar</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>