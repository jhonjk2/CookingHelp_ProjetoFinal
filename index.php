<?php
require 'includes/inicio.php';

$titulo = 'Início';
require 'includes/cabecalho.php';
?>
<h1>Bem-vindo ao Cooking Help</h1>
<p>Esta aplicação organiza as categorias e as receitas culinárias da nossa comunidade.</p>

<p><a href="receitas.php" class="btn">Ver as receitas</a></p>
<?php if (!isset($_SESSION['id_utilizador'])): ?>
    <p>Para criar e gerir as tuas receitas, inicia sessão ou cria uma conta.</p>
    <p>
        <a href="login.php" class="btn">Entrar</a>
        <a href="registo.php" class="btn secundario">Criar conta</a>
    </p>
<?php endif; ?>
<?php require 'includes/rodape.php'; ?>
