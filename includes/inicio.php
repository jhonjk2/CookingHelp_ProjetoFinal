<?php
// Incluído na PRIMEIRA linha de todas as páginas.
session_start();
require __DIR__ . '/../config/db.php';

// Guarda uma mensagem para mostrar na página seguinte (depois do redirect)
function mensagem($tipo, $texto)
{
    $_SESSION['msg'] = ['tipo' => $tipo, 'texto' => $texto];
}
