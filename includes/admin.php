<?php
// Controlo de acesso das páginas só de administrador.
// Incluído a seguir a auth.php: verifica o perfil guardado na sessão.
if ($_SESSION['tipo'] !== 'admin') {
    mensagem('erro', 'Só o administrador pode aceder a essa página.');
    header('Location: receitas.php');
    exit;
}
