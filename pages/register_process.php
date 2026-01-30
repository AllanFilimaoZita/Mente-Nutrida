<?php
    require __DIR__ . '/../includes/config.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome     = trim($_POST['nome'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $senha    = $_POST['senha'] ?? '';
        $telefone = trim($_POST['telefone'] ?? '');

        // Validações básicas
        if (empty($nome) || empty($email) || empty($senha)) {
            header("Location: register.php?error=Todos os campos obrigatórios devem ser preenchidos");
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: register.php?error=Email inválido");
            exit;
        }

        if (strlen($senha) < 6) {
            header("Location: register.php?error=Senha deve ter pelo menos 6 caracteres");
            exit;
        }

        // Verifica se email já existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            header("Location: register.php?error=Email já cadastrado");
            exit;
        }

        // Hash da senha (seguro!)
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        // Insere o usuário
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, telefone) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$nome, $email, $senha_hash, $telefone])) {
            header("Location: register.php?success=1");
        } else {
            header("Location: register.php?error=Erro ao cadastrar. Tente novamente");
        }
        exit;
    }

    header("Location: register.php");
?>