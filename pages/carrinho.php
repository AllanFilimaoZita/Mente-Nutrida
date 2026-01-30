<?php
// pages/carrinho.php

require __DIR__ . '/../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_logged_in = isset($_SESSION['user_id']);

// Inicializa carrinho se não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Remover item
if (isset($_GET['remover'])) {
    $id_remover = $_GET['remover'];
    foreach ($_SESSION['carrinho'] as $key => $item) {
        if ($item['id'] === $id_remover) {
            unset($_SESSION['carrinho'][$key]);
            break;
        }
    }
    $_SESSION['carrinho'] = array_values($_SESSION['carrinho']); // reindexa
    header("Location: carrinho.php?removido=1");
    exit;
}

// Calcular total
$total = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total += $item['preco'] * $item['quantidade'];
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho - Mente Nutrida</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/components.css">
    <style>
    .carrinho-container {
        max-width: 1100px;
        margin: 60px auto;
        padding: 0 20px;
    }

    .carrinho-vazio {
        text-align: center;
        padding: 80px 20px;
        font-size: 1.3em;
        color: #666;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }

    th,
    td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    th {
        background: #f8f9fa;
    }

    .total {
        font-size: 1.5em;
        text-align: right;
        margin: 30px 0;
        font-weight: bold;
    }

    .btn-remover {
        color: #d9534f;
        text-decoration: none;
        font-weight: bold;
    }

    .btn-remover:hover {
        text-decoration: underline;
    }

    .mensagem {
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        text-align: center;
    }

    .sucesso {
        background: #d4edda;
        color: #155724;
    }

    .info {
        background: #e9f7ff;
        color: #0c5460;
    }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="carrinho-container">

        <?php if (isset($_GET['adicionado'])): ?>
        <div class="mensagem sucesso">Produto adicionado ao carrinho com sucesso!</div>
        <?php endif; ?>

        <?php if (isset($_GET['removido'])): ?>
        <div class="mensagem info">Produto removido do carrinho.</div>
        <?php endif; ?>

        <h1>Seu Carrinho</h1>

        <?php if (empty($_SESSION['carrinho'])): ?>
        <div class="carrinho-vazio">
            <p>Seu carrinho está vazio.</p>
            <a href="../index.php" class="btn-submit" style="display:inline-block; margin-top:20px;">Continuar
                Comprando</a>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Preço Unitário</th>
                    <th>Quantidade</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['carrinho'] as $item): 
                    $subtotal = $item['preco'] * $item['quantidade'];
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['nome']) ?></td>
                    <td><?= number_format($item['preco'], 2, ',', '.') ?> MT</td>
                    <td><?= $item['quantidade'] ?></td>
                    <td><?= number_format($subtotal, 2, ',', '.') ?> MT</td>
                    <td><a href="?remover=<?= urlencode($item['id']) ?>" class="btn-remover">Remover</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total">
            Total: <?= number_format($total, 2, ',', '.') ?> MT
        </div>

        <div style="text-align: right;">
            <a href="../index.php" class="btn-submit" style="background:#6c757d; margin-right:15px;">Continuar
                Comprando</a>
            <button class="btn-submit" onclick="alert('Finalização de compra ainda não implementada.')">Finalizar
                Compra</button>
        </div>
        <?php endif; ?>

    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>