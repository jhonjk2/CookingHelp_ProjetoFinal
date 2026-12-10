<?php
require 'includes/inicio.php';
require 'includes/auth.php';
require 'includes/admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: utilizadores.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id === (int) $_SESSION['id_utilizador']) {
    mensagem('erro', 'Não podes apagar a tua própria conta por aqui.');
} else {
    $stmt = $pdo->prepare('DELETE FROM utilizadores WHERE id = ?');
    $stmt->execute([$id]);
    mensagem($stmt->rowCount() ? 'sucesso' : 'erro',
             $stmt->rowCount() ? 'Utilizador apagado.' : 'O utilizador já não existia.');
}
header('Location: utilizadores.php');
exit;
