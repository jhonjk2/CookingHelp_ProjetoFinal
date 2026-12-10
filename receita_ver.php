<?php
require 'includes/inicio.php';
require 'includes/receita_funcoes.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT r.*, c.nome AS categoria
     FROM receitas r
     JOIN categorias c ON r.categoria_id = c.id
     WHERE r.id = ?'
);
$stmt->execute([$id]);
$receita = $stmt->fetch();

if (!$receita) {
    http_response_code(404);
    $titulo = 'Receita não encontrada';
    require 'includes/cabecalho.php';
    echo '<h1>Receita não encontrada</h1><p><a href="receitas.php">Voltar à lista</a></p>';
    require 'includes/rodape.php';
    exit;
}

$titulo = $receita['titulo'];
require 'includes/cabecalho.php';
?>
<section class="detalhe">
    <?php if ($receita['imagem']): ?>
        <img class="imagem-detalhe" src="<?= htmlspecialchars(caminho_imagem_receita($receita['imagem'])) ?>"
             alt="<?= htmlspecialchars($receita['titulo']) ?>">
    <?php endif; ?>
    <span class="categoria"><?= htmlspecialchars($receita['categoria']) ?></span>
    <h1><?= htmlspecialchars($receita['titulo']) ?></h1>
    <dl>
        <dt>Tempo de preparo</dt>
        <dd><?= (int) $receita['tempo'] ?> minutos</dd>
        <dt>Dificuldade</dt>
        <dd><?= htmlspecialchars($receita['dificuldade']) ?></dd>
        <dt>Ingredientes</dt>
        <dd><?= nl2br(htmlspecialchars($receita['ingredientes'])) ?></dd>
        <dt>Preparação</dt>
        <dd><?= nl2br(htmlspecialchars($receita['preparacao'])) ?></dd>
    </dl>

    <div class="acoes">
        <?php if (pode_alterar($receita)): ?>
            <a href="receita_editar.php?id=<?= $receita['id'] ?>" class="btn">Alterar</a>
            <!-- Apagar altera dados: é um formulário POST, nunca um simples link -->
            <form method="post" action="receita_apagar.php"
                  onsubmit="return confirm('Apagar esta receita?');">
                <input type="hidden" name="id" value="<?= $receita['id'] ?>">
                <button type="submit" class="perigo">Apagar</button>
            </form>
        <?php endif; ?>
        <a href="receitas.php" class="btn secundario">Voltar</a>
    </div>
</section>
<?php require 'includes/rodape.php'; ?>
