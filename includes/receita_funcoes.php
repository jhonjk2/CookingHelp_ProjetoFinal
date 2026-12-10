<?php
// Funções partilhadas pelas páginas das receitas.

function lista_categorias($pdo)
{
    return $pdo->query('SELECT id, nome FROM categorias ORDER BY nome')->fetchAll();
}

function lista_dificuldades()
{
    return ['Fácil', 'Média', 'Difícil'];
}

// Lê e limpa os campos do formulário da receita
function ler_receita()
{
    return [
        'titulo'       => trim($_POST['titulo'] ?? ''),
        'categoria_id' => (int) ($_POST['categoria_id'] ?? 0),
        'tempo'        => trim($_POST['tempo'] ?? ''),
        'dificuldade'  => trim($_POST['dificuldade'] ?? ''),
        'ingredientes' => trim($_POST['ingredientes'] ?? ''),
        'preparacao'   => trim($_POST['preparacao'] ?? ''),
    ];
}

// Validação NO SERVIDOR (o JavaScript pode ser desligado). Devolve a lista de erros.
function validar_receita($pdo, $r)
{
    $erros = [];

    if ($r['titulo'] === '' || mb_strlen($r['titulo']) > 150) {
        $erros[] = 'O título é obrigatório e não pode ter mais de 150 caracteres.';
    }

    $stmt = $pdo->prepare('SELECT 1 FROM categorias WHERE id = ?');
    $stmt->execute([$r['categoria_id']]);
    if (!$stmt->fetch()) {
        $erros[] = 'Escolhe uma categoria válida.';
    }

    if (!ctype_digit($r['tempo']) || (int) $r['tempo'] < 1 || (int) $r['tempo'] > 32767) {
        $erros[] = 'O tempo de preparo tem de ser um número de minutos (1 ou mais).';
    }
    if (!in_array($r['dificuldade'], lista_dificuldades(), true)) {
        $erros[] = 'Escolhe uma dificuldade válida.';
    }
    if ($r['ingredientes'] === '') {
        $erros[] = 'Os ingredientes são obrigatórios.';
    }
    if ($r['preparacao'] === '') {
        $erros[] = 'O modo de preparação é obrigatório.';
    }
    return $erros;
}

// Valida e guarda a imagem carregada. Devolve o nome do ficheiro, ou null se não
// foi enviada imagem. Se algo falhar, acrescenta o erro a $erros.
function guardar_imagem_receita(&$erros)
{
    if (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
        $erros[] = 'Não foi possível carregar a imagem.';
        return null;
    }
    if ($_FILES['imagem']['size'] > 3 * 1024 * 1024) {
        $erros[] = 'A imagem não pode ter mais de 3 MB.';
        return null;
    }

    // Verifica o tipo REAL do ficheiro (o conteúdo), e não só a extensão
    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['imagem']['tmp_name']);
    if (!isset($tipos[$mime])) {
        $erros[] = 'A imagem tem de ser JPG, JPEG, PNG ou WEBP.';
        return null;
    }

    $nome = 'receita_' . bin2hex(random_bytes(8)) . '.' . $tipos[$mime];
    if (!move_uploaded_file($_FILES['imagem']['tmp_name'], __DIR__ . '/../imagem/' . $nome)) {
        $erros[] = 'Não foi possível guardar a imagem.';
        return null;
    }
    return $nome;
}

// Só apaga ficheiros desta pasta (ignora endereços externos)
function apagar_imagem_local($nome)
{
    if (!$nome || preg_match('#^https?://#i', $nome)) {
        return;
    }
    $ficheiro = __DIR__ . '/../imagem/' . basename($nome);
    if (is_file($ficheiro)) {
        unlink($ficheiro);
    }
}

// Endereço da imagem: ficheiro da pasta imagem/ ou endereço completo (receitas de exemplo)
function caminho_imagem_receita($nome)
{
    if (!$nome) {
        return '';
    }
    if (preg_match('#^https?://#i', $nome)) {
        return $nome;
    }
    return 'imagem/' . rawurlencode($nome);
}

// Quem pode alterar ou apagar uma receita: o autor ou o administrador
function pode_alterar($receita)
{
    return isset($_SESSION['id_utilizador'])
        && ($_SESSION['tipo'] === 'admin' || (int) $receita['utilizador_id'] === (int) $_SESSION['id_utilizador']);
}
