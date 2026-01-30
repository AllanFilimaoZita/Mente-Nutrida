<?php
// pages/perfil.php

require __DIR__ . '/../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php?error=Acesse sua conta para ver o perfil");
    exit;
}

$user_id = $_SESSION['user_id'];

// Busca os dados atuais do usuário
$stmt = $pdo->prepare("SELECT nome, email, telefone FROM usuarios WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    // Caso raro: usuário logado mas não encontrado no banco
    session_destroy();
    header("Location: ../pages/login.php?error=Sessão inválida. Faça login novamente");
    exit;
}

// Mensagem de sucesso/erro via GET (após redirect)
$mensagem = '';
$tipo = 'success';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'atualizado') {
        $mensagem = "Dados atualizados com sucesso!";
    } elseif ($_GET['msg'] === 'erro') {
        $mensagem = "Ocorreu um erro ao atualizar os dados. Tente novamente.";
        $tipo = 'error';
    }
}

// Processa o formulário de atualização
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    // Validações básicas
    if (empty($nome)) {
        $mensagem = "O nome não pode ficar em branco.";
        $tipo = 'error';
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE usuarios 
                SET nome = ?, telefone = ? 
                WHERE id = ?
            ");
            $stmt->execute([$nome, $telefone, $user_id]);

            // Atualiza a sessão com o novo nome
            $_SESSION['user_nome'] = $nome;

            header("Location: perfil.php?msg=atualizado");
            exit;
        } catch (PDOException $e) {
            $mensagem = "Erro ao atualizar: " . $e->getMessage();
            $tipo = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Mente Nutrida</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/login.css"> <!-- reaproveitamos o estilo de formulário -->
    <style>
    .profile-container {
        max-width: 600px;
        margin: 80px auto;
        padding: 40px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .profile-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .form-group.readonly {
        background: #f8f9fa;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .form-group.readonly label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
    }

    .form-group.readonly span {
        font-size: 1.1em;
        color: #0f1e38;
    }

    .message {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
    }

    .message.success {
        background: #d4edda;
        color: #155724;
    }

    .message.error {
        background: #f8d7da;
        color: #721c24;
    }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="profile-container">
        <div class="profile-header">
            <h2>Meu Perfil</h2>
            <p>Altere seus dados pessoais quando necessário.</p>
        </div>

        <?php if ($mensagem): ?>
        <div class="message <?= $tipo ?>">
            <?= htmlspecialchars($mensagem) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required>
            </div>

            <div class="form-group readonly">
                <label>Email</label>
                <span><?= htmlspecialchars($user['email']) ?></span>
                <small>(O email não pode ser alterado)</small>
            </div>

            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="tel" id="telefone" name="telefone" value="<?= htmlspecialchars($user['telefone'] ?? '') ?>"
                    placeholder="+258 87 950 0324">
            </div>

            <button type="submit" class="btn-submit">Salvar Alterações</button>
        </form>

        <div style="margin-top: 30px; text-align: center;">
            <a href="logout.php" style="color: #d9534f; text-decoration: none; font-weight: bold;">
                → Sair da conta
            </a>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>