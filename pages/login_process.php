<?php
    require __DIR__ . '/../includes/config.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        // Validações básicas
        if (empty($email) || empty($senha)) {
            header("Location: login.php?error=Preencha email e senha");
            exit;
        }

        // Busca o usuário pelo email
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Verifica se existe e senha está correta
        if ($user && password_verify($senha, $user['senha'])) {
            // Login OK → cria sessão
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_nome']  = $user['nome'];
            $_SESSION['user_email'] = $user['email'];

            // Redireciona para perfil ou página inicial
            header("Location: ../index.php?success=1");  // ou para perfil.php
            exit;
        } else {
            header("Location: login.php?error=Email ou senha incorretos");
            exit;
        }
    }

    // Se não for POST, redireciona de volta
    header("Location: login.php");
    exit;
?>