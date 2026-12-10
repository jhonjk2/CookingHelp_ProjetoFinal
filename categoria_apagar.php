<?php
require 'includes/inicio.php';
require 'includes/auth.php';
require 'includes/admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: categorias.php');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM categorias WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    mensagem('sucesso', 'Categoria apagada.');
} catch (PDOException $e) {
    // ON DELETE RESTRICT impede apagar uma categoria que tem receitas
    mensagem('erro', 'Não é possível apagar esta categoria, porque tem receitas registadas.');
}
header('Location: categorias.php');
exit;
