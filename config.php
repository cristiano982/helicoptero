<?php
session_start();

const DB_HOST = 'localhost';
const DB_NAME = 'helicoptero';
const DB_USER = 'root';
const DB_PASS = '';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $erro) {
    die('Erro ao ligar à base de dados: ' . htmlspecialchars($erro->getMessage()));
}

function limpar(string $valor): string {
    return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
}

function exigirAdmin(): void {
    if (empty($_SESSION['admin'])) {
        header('Location: login.php');
        exit;
    }
}
