<?php
include_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        .gradient-custom {
            background: linear-gradient(to right, rgba(106, 17, 203, 1), rgba(37, 117, 252, 1))
        }
    </style>
</head>
<body>
    <?php
        $mensagem = "";
        if(isset($_POST['cinel'])){
            if(!isset($_POST['dia']) || trim($_POST['dia']) === "" || !isset($_POST['aula']) || trim($_POST['aula']) === "" || !isset($_POST['nomeAluno']) || trim($_POST['nomeAluno']) === "" || !isset($_POST['contactoAluno']) || trim($_POST['contactoAluno']) === ""){
                $mensagem = "<div class='alert alert-danger' role='alert'>Epá, tens de preencher tudo!</div>";
            }
            else if($_POST['dia'] < date("Y-m-d")){
                $mensagem = "<div class='alert alert-danger' role='alert'>A data não pode ser anterior a hoje !!</div>";
            }
            else{
                include 'ligacao/acesso.php';
                $dia = $_POST['dia'];
                $aula = $_POST['aula'];
                $idAluno = $_SESSION['idAluno'];

                $resDia = mysqli_query($ligacao, "SELECT idAula FROM aulas WHERE alunoId = $idAluno AND dataAula = '$dia' AND ativo = 0");
                $resVagas = mysqli_query($ligacao, "SELECT COUNT(*) AS total FROM aulas WHERE nomeAula = '$aula' AND dataAula = '$dia' AND ativo = 0");
                $dadosVagas = mysqli_fetch_assoc($resVagas);

                if(mysqli_num_rows($resDia) > 0){
                    $mensagem = "<div class='alert alert-danger' role='alert'>Já tens aula marcada nesse dia!</div>";
                }
                else if($dadosVagas['total'] >= 8){
                    $mensagem = "<div class='alert alert-danger' role='alert'>Essa aula já está cheia !!</div>";
                }
                else{
                    $res = mysqli_query($ligacao, "INSERT INTO aulas (nomeAula, dataAula, alunoId, ativo) VALUES ('$aula', '$dia', $idAluno, 0)");
                    if($res){
                        header("location: listar_aulas.php?aula_sucesso=OK");
                        exit;
                    }
                }
            }
        }
    ?>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
          <div class="container-fluid">
            <a class="navbar-brand" href="#">CINEL FIT - Marcar</a>
            <div class="collapse navbar-collapse">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="listar_aulas.php">Listar Aulas</a></li>
                <li class="nav-item"><a class="nav-link active" href="marcar_aula.php">Marcar Aula</a></li>
                <li class="nav-item"><a class="nav-link" href="sair.php">Sair</a></li>
                <li class="nav-item"><span class="nav-link active"><?php echo "olá ".$_SESSION['nomeAluno']; ?></span></li>
              </ul>
            </div>
          </div>
        </nav>
    </header>

    <main>
        <section class="gradient-custom vh-100">
            <div class="container py-5">
                <div class="row d-flex justify-content-center align-items-center">
                    <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                        <div class="card bg-dark text-white" style="border-radius: 1rem;">
                            <div class="card-body p-5 text-center">
                                <h2 class="fw-bold mb-4 text-uppercase">Marcar Aula</h2>
                                <?php echo $mensagem; ?>
                                
                                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                                    <div class="form-outline form-white mb-4 text-start">
                                        <label class="form-label">Nome do aluno</label>
                                        <input type="text" class="form-control form-control-lg" name="nomeAluno" value="<?php echo $_SESSION['nomeAluno']; ?>"/>
                                    </div>

                                    <div class="form-outline form-white mb-4 text-start">
                                        <label class="form-label">Contacto do aluno</label>
                                        <input type="text" class="form-control form-control-lg" name="contactoAluno" value="<?php echo $_SESSION['contactoAluno']; ?>"/>
                                    </div>

                                    <div class="form-outline form-white mb-4 text-start">
                                        <label class="form-label">Dia Pretendido</label>
                                        <input type="date" id="dia" class="form-control form-control-lg" name="dia"/>
                                    </div>

                                    <div class="form-outline form-white mb-4 text-start">
                                        <label class="form-label">Aula</label>
                                        <select id="aula" class="form-control form-control-lg" name="aula">
                                            <option value="">Escolha a aula</option>
                                            <option value="BodyPump">BodyPump</option>
                                            <option value="Spinning">Spinning</option>
                                            <option value="Pilates">Pilates</option>
                                        </select>
                                    </div>

                                    <p id="vagas" class="text-warning"></p>
                                    <button class="btn btn-outline-light btn-lg px-5" type="submit" name="cinel">REGISTAR AULA</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        function verVagas(){
          var dia = document.getElementById('dia').value;
          var aula = document.getElementById('aula').value;
          if(!dia || !aula){ return; }
          fetch("verificar_vagas.php?aula=" + encodeURIComponent(aula) + "&dia=" + encodeURIComponent(dia))
            .then(resposta => resposta.text())
            .then(resposta => { document.getElementById('vagas').innerHTML = resposta; })
            .catch(erro => { console.error("Erro: ", erro) })
        }
        document.getElementById('dia').addEventListener('change', verVagas);
        document.getElementById('aula').addEventListener('change', verVagas);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>