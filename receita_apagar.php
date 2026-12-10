<?php
require 'includes/inicio.php';
require 'includes/auth.php';
require 'includes/receita_funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: receitas.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM receitas WHERE id = ?');
$stmt->execute([$id]);
$receita = $stmt->fetch();

if (!$receita) {
    mensagem('erro', 'A receita já não existia.');
} elseif (!pode_alterar($receita)) {
    mensagem('erro', 'Só podes apagar as tuas próprias receitas.');
} else {
    $stmt = $pdo->prepare('DELETE FROM receitas WHERE id = ?');
    $stmt->execute([$id]);
    apagar_imagem_local($receita['imagem']);
    mensagem('sucesso', 'Receita apagada.');
}
header('Location: receitas.php');
exit;
