<?php
session_start();

// variável de erro
$erro = "";

// usuário fixo para teste
$email_valido = "teste@email.com";
$senha_valida = "123456";

// verifica se enviou o formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $senha = $_POST["senha"];

    // validação simples
    if ($email == $email_valido && $senha == $senha_valida) {

        // cria sessão
        $_SESSION["usuario"] = $email;

        // redireciona para o feed
        header("Location: feed.php");
        exit;

    } else {
        $erro = "Email ou senha inválidos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h2>Login</h2>

<form method="POST">

    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="senha" placeholder="Senha" required>

    <button type="submit">Entrar</button>

</form>

<!-- só mostra erro se existir -->
<p style="color:red;">
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($erro)) {
    echo $erro;
}
?>
</p>

<a href="cadastro.php">Criar conta</a>

</div>

</body>
</html>