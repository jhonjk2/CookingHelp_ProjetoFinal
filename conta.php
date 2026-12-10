<?php
require 'includes/inicio.php';
require 'includes/auth.php';

// RGPD — direito ao apagamento (o administrador não pode apagar a própria conta)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['tipo'] === 'admin') {
        mensagem('erro', 'A conta de administrador não pode ser apagada por aqui.');
        header('Location: conta.php');
        exit;
    }

    $stmt = $pdo->prepare('DELETE FROM utilizadores WHERE id = ?');
    $stmt->execute([$_SESSION['id_utilizador']]);

    $_SESSION = [];
    session_destroy();
    session_start();
    mensagem('sucesso', 'A tua conta e os teus dados pessoais foram apagados.');
    header('Location: index.php');
    exit;
}

// RGPD — direito de acesso
$stmt = $pdo->prepare('SELECT nome, email, tipo, consentimento_em, criado_em FROM utilizadores WHERE id = ?');
$stmt->execute([$_SESSION['id_utilizador']]);
$eu = $stmt->fetch();

$titulo = 'A minha conta';
require 'includes/cabecalho.php';
?>
<section class="detalhe">
    <h1>A minha conta</h1>
    <p>Estes são todos os dados pessoais que a aplicação guarda sobre ti:</p>
    <dl>
        <dt>Nome</dt>            <dd><?= htmlspecialchars($eu['nome']) ?></dd>
        <dt>Email</dt>           <dd><?= htmlspecialchars($eu['email']) ?></dd>
        <dt>Tipo de conta</dt>   <dd><?= htmlspecialchars($eu['tipo']) ?></dd>
        <dt>Conta criada em</dt> <dd><?= htmlspecialchars($eu['criado_em']) ?></dd>
        <dt>Consentimento</dt>
        <dd><?= $eu['consentimento_em']
                ? 'Aceitaste a política de privacidade em ' . htmlspecialchars($eu['consentimento_em'])
                : 'Conta criada pelo sistema (sem registo de consentimento)' ?></dd>
    </dl>
    <p>A password não aparece porque não é guardada: guardamos apenas o seu hash.</p>

    <?php if ($eu['tipo'] !== 'admin'): ?>
        <form method="post" action="conta.php"
              onsubmit="return confirm('Apagar a conta? Esta ação não pode ser desfeita.');">
            <button type="submit" class="perigo">Apagar a minha conta</button>
        </form>
    <?php endif; ?>
</section>
<?php require 'includes/rodape.php'; ?>
