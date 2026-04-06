<head>
<meta charset="UTF-8">
<title>Cadastro</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Cadastro</h2>

<form method="POST">

<input type="text" name="nome" placeholder="Nome completo">
<input type="text" name="username" placeholder="Username">
<input type="email" name="email" placeholder="Email">
<input type="password" name="senha" placeholder="Senha">
<input type="password" name="confirmar" placeholder="Confirmar senha">
<input type="date" name="data">

<select name="genero">
    <option value="">Gênero</option>
    <option>Feminino</option>
    <option>Masculino</option>
    <option>Outro</option>
</select>

<button type="submit">Cadastrar</button>

</form>

<a href="index.php">Voltar para login</a>

</div>

</body>