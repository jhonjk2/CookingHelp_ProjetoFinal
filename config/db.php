<?php
// Ligação à base de dados.
// É o ÚNICO ficheiro com as credenciais: se mudarem, muda-se só aqui.
$host  = 'localhost';
$porta = 3306;            // no XAMPP, por omissão, é 3306 (muda aqui se usares outra, ex.: 3307)
$bd    = 'cooking_help';
$user  = 'root';
$pass  = '';              // no XAMPP, por omissão, o root não tem password

$pdo = new PDO("mysql:host=$host;port=$porta;dbname=$bd;charset=utf8mb4", $user, $pass);

// Se uma consulta falhar, o PDO lança uma exceção (em vez de falhar em silêncio)
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
