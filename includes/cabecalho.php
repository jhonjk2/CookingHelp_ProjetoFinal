<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?> · Cooking Help</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<header class="topo">
    <div class="container nav">
        <a href="index.php" class="logo">🍳 Cooking Help</a>
        <nav>
            <a href="receitas.php">Receitas</a>
            <?php if (isset($_SESSION['id_utilizador'])): ?>
                <?php if ($_SESSION['tipo'] === 'admin'): ?>
                    <a href="categorias.php">Categorias</a>
                    <a href="utilizadores.php">Utilizadores</a>
                <?php endif; ?>
                <a href="conta.php">A minha conta</a>
                <span class="ola">Olá, <?= htmlspecialchars($_SESSION['nome']) ?></span>
                <a href="logout.php">Sair</a>
            <?php else: ?>
                <a href="login.php">Entrar</a>
                <a href="registo.php">Criar conta</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
<?php
// Mensagem guardada antes do redirect: mostra-se uma vez e apaga-se da sessão
if (isset($_SESSION['msg'])):
    $msg = $_SESSION['msg'];
    unset($_SESSION['msg']);
?>
    <div class="msg <?= $msg['tipo'] === 'sucesso' ? 'sucesso' : 'erro' ?>"><?= htmlspecialchars($msg['texto']) ?></div>
<?php endif; ?>
