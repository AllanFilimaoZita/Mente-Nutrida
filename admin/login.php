<?php

require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/admin_functions.php';

require_admin();  // ← isto bloqueia quem não for admin

// admin/login.php

require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/admin_functions.php';

if (is_admin()) {
    header("Location: index.php");
    exit;
}

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador - Mente Nutrida</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/login.css">
</head>

<body>

    <div class="form-container">
        <h2>Login Administrador</h2>

        <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="admin@mentenutrida.com">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <button type="submit" class="btn-submit">Entrar no Painel</button>
        </form>
    </div>

</body>

</html>