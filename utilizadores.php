<?php
require 'includes/inicio.php';
require 'includes/auth.php';
require 'includes/admin.php';

$stmt = $pdo->query(
    'SELECT u.id, u.nome, u.email, u.tipo, COUNT(r.id) AS total_receitas
     FROM utilizadores u
     LEFT JOIN receitas r ON r.utilizador_id = u.id
     GROUP BY u.id, u.nome, u.email, u.tipo
     ORDER BY u.id DESC'
);
$utilizadores = $stmt->fetchAll();

$titulo = 'Utilizadores';
require 'includes/cabecalho.php';
?>
<h1>Utilizadores</h1>

<table>
    <tr><th>ID</th><th>Nome</th><th>Email</th><th>Tipo</th><th>Receitas</th><th>Ações</th></tr>
    <?php foreach ($utilizadores as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nome']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['tipo']) ?></td>
            <td><?= (int) $u['total_receitas'] ?></td>
            <td class="acoes">
                <?php if ((int) $u['id'] !== (int) $_SESSION['id_utilizador']): ?>
                    <form method="post" action="utilizador_apagar.php" class="inline"
                          onsubmit="return confirm('Apagar este utilizador?');">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <button type="submit" class="perigo">Apagar</button>
                    </form>
                <?php else: ?>
                    Conta atual
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require 'includes/rodape.php'; ?>
