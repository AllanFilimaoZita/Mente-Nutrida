<?php

require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/admin_functions.php';

require_admin();  // ← isto bloqueia quem não for admin

// admin/login_process.php

require __DIR__ . '/../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        header("Location: login.php?error=Preencha todos os campos");
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, nome, email, senha, is_admin 
                           FROM usuarios 
                           WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha']) && $user['is_admin'] === 1) {
        // Login OK e é admin
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_nome']  = $user['nome'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['is_admin']   = 1;

        header("Location: index.php?success=1");
        exit;
    } else {
        header("Location: login.php?error=Credenciais inválidas ou sem permissão de administrador");
        exit;
    }
}

header("Location: login.php");
exit;