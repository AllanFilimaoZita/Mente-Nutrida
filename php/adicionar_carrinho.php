<?php
// php/adicionar_carrinho.php

require __DIR__ . '/../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

// Dados esperados do formulário (vindos de index.php ou loja.php)
$produto_id    = trim($_POST['produto_id'] ?? '');
$nome          = trim($_POST['nome'] ?? '');
$preco         = floatval($_POST['preco'] ?? 0);
$quantidade    = max(1, intval($_POST['quantidade'] ?? 1)); // mínimo 1

if (empty($produto_id) || empty($nome) || $preco <= 0) {
    // Dados inválidos → redireciona com erro (opcional)
    header("Location: ../index.php?erro_carrinho=1");
    exit;
}

// Inicializa o carrinho na sessão se não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Verifica se o produto já está no carrinho
$encontrado = false;
foreach ($_SESSION['carrinho'] as &$item) {
    if ($item['id'] === $produto_id) {
        $item['quantidade'] += $quantidade;
        $encontrado = true;
        break;
    }
}

// Se não encontrou, adiciona novo
if (!$encontrado) {
    $_SESSION['carrinho'][] = [
        'id'         => $produto_id,
        'nome'       => $nome,
        'preco'      => $preco,
        'quantidade' => $quantidade
    ];
}

// Redireciona de volta (pode ser para carrinho ou mesma página)
header("Location: ../pages/carrinho.php?adicionado=1");
exit;