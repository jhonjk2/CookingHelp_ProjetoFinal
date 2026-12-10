<?php
require 'includes/inicio.php';

$erros = [];
$nome  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nome === '' || mb_strlen($nome) > 100) {
        $erros[] = 'O nome é obrigatório e não pode ter mais de 100 caracteres.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $erros[] = 'O email não é válido.';
    }
    if (strlen($password) < 8) {
        $erros[] = 'A password tem de ter pelo menos 8 caracteres.';
    }
    if (!isset($_POST['consentimento'])) {
        $erros[] = 'Tens de aceitar a política de privacidade.';
    }

    if (!$erros) {
        $stmt = $pdo->prepare('SELECT id FROM utilizadores WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erros[] = 'Já existe uma conta com esse email.';
        }
    }

    if (!$erros) {
        // A password nunca é guardada: só o hash. O consentimento fica com data.
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            'INSERT INTO utilizadores (nome, email, password, consentimento_em)
             VALUES (?, ?, ?, NOW())'
        );
        $stmt->execute([$nome, $email, $hash]);

        mensagem('sucesso', 'Conta criada. Já podes iniciar sessão.');
        header('Location: login.php');
        exit;
    }
}

$titulo = 'Criar conta';
require 'includes/cabecalho.php';
?>
<h1>Criar conta</h1>
<?php require 'includes/erros.php'; ?>

<form method="post" action="registo.php" id="form-principal" class="formulario pequeno" novalidate>
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" maxlength="100" required
           value="<?= htmlspecialchars($nome) ?>">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="150" required
           value="<?= htmlspecialchars($email) ?>">

    <label for="password">Password (mínimo 8 caracteres)</label>
    <input type="password" id="password" name="password" required data-minimo="8">

    <label class="check" for="consentimento">
        <input type="checkbox" id="consentimento" name="consentimento" required>
        <span>Li e aceito a <a href="privacidade.php" target="_blank">política de privacidade</a>.</span>
    </label>

    <button type="submit">Criar conta</button>
</form>
<?php require 'includes/rodape.php'; ?>
