<?php
require 'includes/inicio.php';

$erros = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, nome, password, tipo FROM utilizadores WHERE email = ?');
    $stmt->execute([$email]);
    $utilizador = $stmt->fetch();

    if ($utilizador && password_verify($password, $utilizador['password'])) {
        session_regenerate_id(true);   // novo identificador de sessão depois do login
        $_SESSION['id_utilizador'] = $utilizador['id'];
        $_SESSION['nome']          = $utilizador['nome'];
        $_SESSION['tipo']          = $utilizador['tipo'];

        mensagem('sucesso', 'Sessão iniciada. Bem-vindo, ' . $utilizador['nome'] . '!');
        header('Location: receitas.php');
        exit;
    }

    // A mesma mensagem para email inexistente e password errada
    $erros[] = 'Email ou password errados.';
}

$titulo = 'Entrar';
require 'includes/cabecalho.php';
?>
<h1>Entrar</h1>
<?php require 'includes/erros.php'; ?>

<form method="post" action="login.php" id="form-principal" class="formulario pequeno" novalidate>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Entrar</button>
</form>
<p>Ainda não tens conta? <a href="registo.php">Cria uma aqui</a>.</p>
<?php require 'includes/rodape.php'; ?>
