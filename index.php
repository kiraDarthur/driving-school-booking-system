<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        body {
            background-color: #16213e;
            color: #ffffff;
        }
        .caixa-login {
            background-color: #0f3460;
            border-left: 8px solid #00b894;
            border-radius: 8px;
            padding: 35px;
            margin-top: 80px;
        }
        .btn-ginasio {
            background-color: #00b894;
            color: #ffffff;
            font-weight: bold;
        }
        .btn-ginasio:hover {
            background-color: #019875;
            color: #ffffff;
        }
    </style>
</head>
<body>
<?php
    $mensagem = "";
    if(isset($_GET['conta_sucesso']) && $_GET['conta_sucesso'] == "OK"){
        $mensagem = "<div class='alert alert-success'>Conta criada com sucesso!</div>";
    }

    if(isset($_POST['entrar'])){
        if(!isset($_POST['contacto']) || trim($_POST['contacto']) === "" || !isset($_POST['password']) || trim($_POST['password']) === ""){
            $mensagem = "<div class='alert alert-danger'>Preencha o contacto e a password.</div>";
        }
        else{
            include 'ligacao/acesso.php';

            $contacto = $_POST['contacto'];
            $sql = "SELECT idAluno, nomeAluno, emailAluno, contactoAluno, passwordAluno, nivelAluno FROM alunos WHERE emailAluno = '$contacto' OR contactoAluno = '$contacto'";
            $res = mysqli_query($ligacao, $sql);
            $dados = mysqli_fetch_assoc($res);

            if(!$dados || !password_verify($_POST['password'], $dados['passwordAluno'])){
                $mensagem = "<div class='alert alert-danger'>Email/telefone ou password incorretos.</div>";
            }
            else{
                session_start();
                $_SESSION['idAluno'] = $dados['idAluno'];
                $_SESSION['nomeAluno'] = $dados['nomeAluno'];
                $_SESSION['contactoAluno'] = $dados['contactoAluno'];

                if($dados['nivelAluno'] == 0){
                    header("location: admin/home.php");
                    exit;
                }
                else{
                    header("location: home.php");
                    exit;
                }
            }
        }
    }
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="caixa-login">
                <h2 class="mb-1" style="color: #00b894;">CINEL FIT</h2>
                <p class="text-light mb-4">Acesso ao portal de marcação de aulas</p>

                <?php echo $mensagem; ?>

                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email ou Telemóvel</label>
                        <input type="text" name="contacto" class="form-control">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" name="entrar" class="btn btn-ginasio px-4">Entrar</button>
                        <a href="criar_conta.php" style="color: #00b894;">Criar nova conta</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>