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
    <title>Login - Mente Nutrida</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/login.css">
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="form-container">
        <h2>Entrar na sua conta</h2>
        <p>Nutra sua mente com livros incríveis. Faça login para acessar sua conta.</p>

        <?php if (isset($_GET['error'])): ?>
        <p class="error"><?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
        <p class="success">Login realizado com sucesso! Bem-vindo de volta.</p>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="allan@exemplo.com">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required placeholder="Sua senha">
            </div>
            <button type="submit" class="btn-submit">Entrar</button>
        </form>

        <div class="link-cadastro">
            <p>Ainda não tem conta? <a href="register.php">Crie uma agora</a></p>
            <p><a href="#">Esqueci minha senha</a> (em breve)</p>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>