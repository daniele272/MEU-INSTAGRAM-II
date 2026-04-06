<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Meu Instagram</title>

<link rel="stylesheet" href="css/style.css">

<script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="app">

<!-- SIDEBAR -->
<nav class="sidebar">
<i data-lucide="home"></i>
<i data-lucide="search"></i>
<i data-lucide="plus"></i>
<i data-lucide="user"></i>
</nav>

<main class="content">

<!-- CRIAR POST -->
<section class="card create-post">

<div class="user-header">
<img src="img/user.JPG">

<div class="user-info">
<strong>Daniele Nascimento</strong>
<span>@duda_anascimento</span>
</div>

<a href="logout.php">
<i data-lucide="log-out"></i>
</a>

</div>

<textarea id="postTexto" placeholder="Quais são as novidades?"></textarea>

<button class="icon-btn" onclick="publicarPost()">
<i data-lucide="send"></i>
</button>

</section>

<!-- FEED -->
<section id="feed"></section>

</main>
</div>

<script src="js/script.js"></script>

<script>
lucide.createIcons();
</script>

</body>
</html>