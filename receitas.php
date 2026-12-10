<?php
require 'includes/inicio.php';
require 'includes/receita_funcoes.php';

// Pesquisa: o texto vem do URL (?q=...), por isso lê-se em $_GET
$q = trim($_GET['q'] ?? '');
// \% e \_ são escapados para o utilizador não os usar como "curingas"
$termo = '%' . addcslashes($q, '%_\\') . '%';

// JOIN: junta a cada receita o nome da respetiva categoria
$stmt = $pdo->prepare(
    'SELECT r.id, r.titulo, r.tempo, r.dificuldade, r.imagem, c.nome AS categoria
     FROM receitas r
     JOIN categorias c ON r.categoria_id = c.id
     WHERE r.titulo LIKE ? OR c.nome LIKE ?
     ORDER BY r.id DESC'
);
$stmt->execute([$termo, $termo]);
$receitas = $stmt->fetchAll();

$titulo = 'Receitas';
require 'includes/cabecalho.php';
?>
<h1>Receitas</h1>

<div class="barra">
    <form method="get" action="receitas.php" class="pesquisa">
        <input type="search" id="q" name="q" placeholder="Pesquisar por título ou categoria"
               value="<?= htmlspecialchars($q) ?>" aria-label="Pesquisar receitas">
        <button type="submit">Pesquisar</button>
    </form>
    <?php if (isset($_SESSION['id_utilizador'])): ?>
        <a href="receita_nova.php" class="btn">+ Nova receita</a>
    <?php endif; ?>
</div>

<?php if (count($receitas) === 0): ?>
    <p class="vazio">Não foi encontrada nenhuma receita.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($receitas as $r): ?>
            <article class="card">
                <?php if ($r['imagem']): ?>
                    <img src="<?= htmlspecialchars(caminho_imagem_receita($r['imagem'])) ?>"
                         alt="<?= htmlspecialchars($r['titulo']) ?>" loading="lazy">
                <?php endif; ?>
                <div class="card-body">
                    <span class="categoria"><?= htmlspecialchars($r['categoria']) ?></span>
                    <h2><?= htmlspecialchars($r['titulo']) ?></h2>
                    <p><?= (int) $r['tempo'] ?> min · <?= htmlspecialchars($r['dificuldade']) ?></p>
                    <a href="receita_ver.php?id=<?= $r['id'] ?>" class="btn">Ver receita</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require 'includes/rodape.php'; ?>
