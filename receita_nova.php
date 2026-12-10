<?php
require 'includes/inicio.php';
require 'includes/auth.php';
require 'includes/receita_funcoes.php';

$erros   = [];
$receita = ['titulo' => '', 'categoria_id' => 0, 'tempo' => '', 'dificuldade' => '',
            'ingredientes' => '', 'preparacao' => '', 'imagem' => null];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receita = ler_receita();
    $erros   = validar_receita($pdo, $receita);
    $imagem  = guardar_imagem_receita($erros);

    if (!$erros) {
        $stmt = $pdo->prepare(
            'INSERT INTO receitas (titulo, categoria_id, ingredientes, preparacao, tempo, dificuldade, imagem, utilizador_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $receita['titulo'], $receita['categoria_id'], $receita['ingredientes'],
            $receita['preparacao'], $receita['tempo'], $receita['dificuldade'],
            $imagem, $_SESSION['id_utilizador'],
        ]);
        $novoId = $pdo->lastInsertId();

        mensagem('sucesso', 'Receita criada.');
        header("Location: receita_ver.php?id=$novoId");   // Post/Redirect/Get
        exit;
    }

    apagar_imagem_local($imagem);   // não deixa imagem órfã se a validação falhou
    $receita['imagem'] = null;
}

$categorias = lista_categorias($pdo);
$acao       = 'receita_nova.php';
$titulo     = 'Nova receita';
require 'includes/cabecalho.php';
?>
<h1>Nova receita</h1>
<?php require 'includes/receita_form.php'; ?>
<?php require 'includes/rodape.php'; ?>
