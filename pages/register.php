<?php
    require __DIR__ . '/../includes/config.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Redireciona se já estiver logado
    if (isset($_SESSION['user_id'])) {
        header("Location: ../index.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Mente Nutrida</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/register.css">
    <!-- Adiciona teu CSS aqui -->
    <style>

    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="form-container">
        <h2>Criar Conta</h2>
        <p>Junte-se à comunidade que nutre mentes através da leitura!</p>

        <?php if (isset($_GET['error'])): ?>
        <p class="error"><?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
        <p style="color: green;">Cadastro realizado! Pode fazer login.</p>
        <?php endif; ?>

        <form action="./register_process.php" method="POST">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" required placeholder="Allan Filimão">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="allan@exemplo.com">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required minlength="6" placeholder="Mínimo 6 caracteres">
            </div>
            <div class="form-group">
                <label for="telefone">Telefone (opcional)</label>
                <input type="tel" id="telefone" name="telefone" placeholder="+258 87 950 0324">
            </div>
            <button type="submit" class="btn-submit">Criar Conta</button>
        </form>

        <p>Já tem conta? <a href="login.php">Faça login</a></p>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>