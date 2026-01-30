<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/admin_functions.php';

require_admin();  // ← isto bloqueia quem não for admin

// admin/index.php

require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/admin_functions.php';

require_admin(); // bloqueia se não for admin

$nome_admin = $_SESSION['user_nome'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Mente Nutrida</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/layout.css">
    <style>
    .admin-header {
        background: #0f1e38;
        color: white;
        padding: 20px;
        text-align: center;
    }

    .admin-menu {
        background: #16344d;
        padding: 15px;
    }

    .admin-menu a {
        color: #6ec1e4;
        margin: 0 15px;
        text-decoration: none;
        font-weight: bold;
    }

    .admin-menu a:hover {
        color: white;
    }

    .admin-content {
        max-width: 1200px;
        margin: 40px auto;
        padding: 20px;
    }

    .card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin: 20px 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    </style>
</head>

<body>

    <div class="admin-header">
        <h1>Painel Administrativo</h1>
        <p>Bem-vindo, <?= htmlspecialchars($nome_admin) ?>!</p>
    </div>

    <div class="admin-menu">
        <a href="index.php">Dashboard</a>
        <a href="produtos.php">Gerir Produtos</a>
        <a href="usuarios.php">Gerir Usuários</a>
        <a href="pedidos.php">Pedidos</a>
        <a href="logout.php">Sair</a>
    </div>

    <div class="admin-content">
        <div class="card">
            <h2>Resumo Rápido</h2>
            <p>Aqui virão estatísticas: total de vendas, produtos cadastrados, usuários ativos, etc.</p>
            <p>Por agora é só um dashboard básico. Podemos adicionar gráficos e números reais depois.</p>
        </div>

        <div class="card">
            <h3>Ações rápidas</h3>
            <p><a href="produtos.php">→ Adicionar novo produto</a></p>
            <p><a href="usuarios.php">→ Ver/listar usuários</a></p>
        </div>
    </div>

</body>

</html>