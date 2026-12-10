<?php
require 'includes/inicio.php';
require 'includes/auth.php';
require 'includes/admin.php';

// LEFT JOIN + COUNT: cada categoria com o número de receitas
$stmt = $pdo->query(
    'SELECT c.id, c.nome, c.descricao, COUNT(r.id) AS total_receitas
     FROM categorias c
     LEFT JOIN receitas r ON r.categoria_id = c.id
     GROUP BY c.id, c.nome, c.descricao
     ORDER BY c.nome'
);
$categorias = $stmt->fetchAll();

$titulo = 'Categorias';
require 'includes/cabecalho.php';
?>
<h1>Categorias</h1>

<div class="barra">
    <p><?= count($categorias) ?> categorias registadas</p>
    <a href="categoria_form.php" class="btn">+ Nova categoria</a>
</div>

<table>
    <tr><th>Nome</th><th>Descrição</th><th>Receitas</th><th>Ações</th></tr>
    <?php foreach ($categorias as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['nome']) ?></td>
            <td><?= htmlspecialchars($c['descricao'] ?? '—') ?></td>
            <td><?= (int) $c['total_receitas'] ?></td>
            <td class="acoes">
                <a href="categoria_form.php?id=<?= $c['id'] ?>">Alterar</a>
                <form method="post" action="categoria_apagar.php" class="inline"
                      onsubmit="return confirm('Apagar esta categoria?');">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button type="submit" class="perigo">Apagar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require 'includes/rodape.php'; ?>
