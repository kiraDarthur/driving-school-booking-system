<!DOCTYPE html>
<html>
<head>
        <meta charset="utf-8">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anv3fM4OaYgVJcEtxJ1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <style>
            .gradient-custom {
                background: #6a11cb;
                background: -webkit-linear-gradient(to right, rgba(106, 17, 203, 1), rgba(37, 117, 252, 1));
                background: linear-gradient(to right, rgba(106, 17, 203, 1), rgba(37, 117, 252, 1))
            }
        </style>
</head>
<body>
    <?php
        $mensagem = "";

        if(isset($_POST['cinel'])){
            if(!isset($_POST['nome']) || trim($_POST['nome']) === "" || !isset($_POST['email']) || trim($_POST['email']) === "" || !isset($_POST['contacto']) || trim($_POST['contacto']) === "" || !isset($_POST['pass']) || trim($_POST['pass']) === ""){
                $mensagem = "<div class='alert alert-danger' role='alert'>Falta preencher campos!</div>";
            }
            else{
                include 'ligacao/acesso.php';

                $nome = $_POST['nome'];
                $email = $_POST['email'];
                $contacto = $_POST['contacto'];
                $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);

                // TODO: talvez usar prepare() aqui depois
                //echo "INSERT INTO alunos (nomeAluno, emailAluno, contactoAluno, passwordAluno, nivelAluno) VALUES ('$nome', '$email', '$contacto', '$pass', 1)";
                $sql = "INSERT INTO alunos (nomeAluno, emailAluno, contactoAluno, passwordAluno, nivelAluno) VALUES ('$nome', '$email', '$contacto', '$pass', 1)";
                $res = mysqli_query($ligacao, $sql);

                if($res){
                    header("location: index.php?conta_criada=OK");
                    exit;
                }
                else{
                    $mensagem = "<div class='alert alert-danger' role='alert'>Erro ao criar conta (email já registado ou dados inválidos) !!</div>";
                }
            }
        }
    ?>
    <section class="vh-100 gradient-custom">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card bg-dark text-white" style="border-radius: 1rem;">
                        <div class="card-body p-5 text-center">
                            <div class="mb-md-5 mt-md-4 pb-5">
                                <h2 class="fw-bold mb-2 text-uppercase">Criar Conta</h2>
                                <p class="text-white-50 mb-5">Preencha os dados para registar no CINEL FIT</p>
                                <?php echo $mensagem; ?>

                                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                                    <div class="form-outline form-white mb-4">
                                        <input type="text" class="form-control form-control-lg" name="nome"/>
                                        <label class="form-label">Nome</label>
                                    </div>

                                    <div class="form-outline form-white mb-4">
                                        <input type="email" class="form-control form-control-lg" name="email"/>
                                        <label class="form-label">Email</label>
                                    </div>

                                    <div class="form-outline form-white mb-4">
                                        <input type="text" class="form-control form-control-lg" name="contacto"/>
                                        <label class="form-label">Contacto</label>
                                    </div>

                                    <div class="form-outline form-white mb-4">
                                        <input type="password" class="form-control form-control-lg" name="pass"/>
                                        <label class="form-label">Password</label>
                                    </div>

                                    <button class="btn btn-outline-light btn-lg px-5" type="submit" name="cinel">CRIAR CONTA</button>
                                </form>
                            </div>

                            <div>
                                <p class="mb-0">Já tem conta? <a href="index.php" class="text-white-50 fw-bold">Entrar</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>