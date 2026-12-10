<?php
// Formulário da receita (criar e alterar).
// Variáveis esperadas: $receita, $categorias, $acao, $erros
?>
<?php require 'includes/erros.php'; ?>

<form method="post" action="<?= htmlspecialchars($acao) ?>" id="form-principal" class="formulario" enctype="multipart/form-data" novalidate>
    <label for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" maxlength="150" required value="<?= htmlspecialchars($receita['titulo']) ?>">

    <label for="categoria_id">Categoria</label>
    <select id="categoria_id" name="categoria_id" required>
        <option value="">--- escolhe ---</option>
        <?php foreach ($categorias as $c): ?>
            <?php $sel = (int) $c['id'] === (int) $receita['categoria_id'] ? 'selected' : ''; ?>
            <option value="<?= $c['id'] ?>" <?= $sel ?>><?= htmlspecialchars($c['nome']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="tempo">Tempo de preparo (minutos)</label>
    <input type="number" id="tempo" name="tempo" min="1" max="32767" required value="<?= htmlspecialchars((string) $receita['tempo']) ?>">

    <label for="dificuldade">Dificuldade</label>
    <select id="dificuldade" name="dificuldade" required>
        <option value="">--- escolhe ---</option>
        <?php foreach (lista_dificuldades() as $d): ?>
            <option value="<?= htmlspecialchars($d) ?>" <?= $receita['dificuldade'] === $d ? 'selected' : '' ?>><?= htmlspecialchars($d) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="ingredientes">Ingredientes (um por linha)</label>
    <textarea id="ingredientes" name="ingredientes" required><?= htmlspecialchars($receita['ingredientes']) ?></textarea>

    <label for="preparacao">Preparação</label>
    <textarea id="preparacao" name="preparacao" required><?= htmlspecialchars($receita['preparacao']) ?></textarea>

    <label for="imagem">Imagem da receita (JPG, PNG ou WEBP, até 3 MB)</label>
    <input type="file" id="imagem" name="imagem" accept="image/jpeg,image/png,image/webp">
    <?php if (!empty($receita['imagem'])): ?>
        <p>Imagem atual (carrega outra só se quiseres substituí-la):</p>
        <img class="preview" src="<?= htmlspecialchars(caminho_imagem_receita($receita['imagem'])) ?>" alt="Imagem atual da receita">
    <?php endif; ?>

    <button type="submit">Guardar</button>
</form>
