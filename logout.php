<?php
require 'includes/inicio.php';

$_SESSION = [];
session_destroy();

// Nova sessão, só para poder mostrar a mensagem
session_start();
mensagem('sucesso', 'Sessão terminada.');
header('Location: index.php');
exit;
