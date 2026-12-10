<?php
require 'includes/inicio.php';
require 'includes/auth.php';
require 'includes/admin.php';

$id        = (int) ($_GET['id'] ?? 0);
$erros     = [];
$categoria = ['nome' => '', 'descricao' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoria = [
        'nome'      => trim($_POST['nome'] ?? ''),
        'descricao' => trim($_POST['descricao'] ?? ''),
    ];

    if ($categoria['nome'] === '' || mb_strlen($categoria['nome']) > 100) {
        $erros[] = 'O nome é obrigatório e não pode ter mais de 100 caracteres.';
    }
    if (mb_strlen($categoria['descricao']) > 200) {
        $erros[] = 'A descrição não pode ter mais de 200 caracteres.';
    }

    if (!$erros) {
        try {
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE categorias SET nome = ?, descricao = ? WHERE id = ?');
                $stmt->execute([$categoria['nome'], $categoria['descricao'] ?: null, $id]);
                mensagem('sucesso', 'Categoria atualizada.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO categorias (nome, descricao) VALUES (?, ?)');
                $stmt->execute([$categoria['nome'], $categoria['descricao'] ?: null]);
                mensagem('sucesso', 'Categoria criada.');
            }
            header('Location: categorias.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $erros[] = 'Já existe uma categoria com esse nome.';   // UNIQUE
            } else {
                throw $e;
            }
        }
    }
} elseif ($id > 0) {
    $stmt = $pdo->prepare('SELECT nome, descricao FROM categorias WHERE id = ?');
    $stmt->execute([$id]);
    $categoria = $stmt->fetch();
    if (!$categoria) {
        mensagem('erro', 'Essa categoria não existe.');
        header('Location: categorias.php');
        exit;
    }
}

$titulo = $id > 0 ? 'Alterar categoria' : 'Nova categoria';
$acao   = $id > 0 ? "categoria_form.php?id=$id" : 'categoria_form.php';
require 'includes/cabecalho.php';
?>
<h1><?= htmlspecialchars($titulo) ?></h1>
<?php require 'includes/erros.php'; ?>

<form method="post" action="<?= $acao ?>" id="form-principal" class="formulario pequeno" novalidate>
    <label for="nome">Nome da categoria</label>
    <input type="text" id="nome" name="nome" maxlength="100" required
           value="<?= htmlspecialchars($categoria['nome']) ?>">

    <label for="descricao">Descrição (opcional)</label>
    <input type="text" id="descricao" name="descricao" maxlength="200"
           value="<?= htmlspecialchars($categoria['descricao'] ?? '') ?>">

    <button type="submit">Guardar</button>
</form>
<?php require 'includes/rodape.php'; ?>
