<?php
require 'includes/inicio.php';
require 'includes/auth.php';
require 'includes/receita_funcoes.php';

$id    = (int) ($_GET['id'] ?? 0);
$erros = [];

$stmt = $pdo->prepare('SELECT * FROM receitas WHERE id = ?');
$stmt->execute([$id]);
$atual = $stmt->fetch();

if (!$atual) {
    mensagem('erro', 'Essa receita não existe.');
    header('Location: receitas.php');
    exit;
}
// Só o autor ou o administrador podem alterar (verificado no servidor)
if (!pode_alterar($atual)) {
    mensagem('erro', 'Só podes alterar as tuas próprias receitas.');
    header('Location: receitas.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receita = ler_receita();
    $erros   = validar_receita($pdo, $receita);
    $nova    = guardar_imagem_receita($erros);

    if (!$erros) {
        $stmt = $pdo->prepare(
            'UPDATE receitas
             SET titulo = ?, categoria_id = ?, ingredientes = ?, preparacao = ?, tempo = ?, dificuldade = ?, imagem = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $receita['titulo'], $receita['categoria_id'], $receita['ingredientes'],
            $receita['preparacao'], $receita['tempo'], $receita['dificuldade'],
            $nova ?: $atual['imagem'], $id,
        ]);

        if ($nova) {
            apagar_imagem_local($atual['imagem']);
        }
        mensagem('sucesso', 'Alterações guardadas.');
        header("Location: receita_ver.php?id=$id");
        exit;
    }

    apagar_imagem_local($nova);
    $receita['imagem'] = $atual['imagem'];
} else {
    $receita = $atual;
}

$categorias = lista_categorias($pdo);
$acao       = "receita_editar.php?id=$id";
$titulo     = 'Alterar receita';
require 'includes/cabecalho.php';
?>
<h1>Alterar receita</h1>
<?php require 'includes/receita_form.php'; ?>
<?php require 'includes/rodape.php'; ?>
