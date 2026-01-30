<?php
// includes/admin_functions.php

/**
 * Proteção contra inclusão múltipla do ficheiro
 * Evita o erro "Cannot redeclare function"
 */
if (defined('ADMIN_FUNCTIONS_LOADED')) {
    return;
}
define('ADMIN_FUNCTIONS_LOADED', true);

/**
 * Inicia a sessão se ainda não estiver iniciada
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Verifica se o usuário atual é administrador
 * 
 * @return bool True se for admin, false caso contrário
 */
function is_admin() {
    return isset($_SESSION['user_id']) 
        && isset($_SESSION['is_admin']) 
        && $_SESSION['is_admin'] === 1;
}

/**
 * Bloqueia o acesso se o usuário NÃO for administrador
 * Redireciona para o login normal com mensagem de erro
 */
function require_admin() {
    if (!is_admin()) {
        // Pode personalizar o destino ou a mensagem
        header("Location: ../pages/login.php?error=Acesso restrito ao administrador");
        exit;
    }
}

/**
 * Redireciona administradores para o painel se tentarem acessar áreas normais
 * (ex: loja, carrinho, perfil comum)
 */
function redirect_if_admin() {
    if (is_admin()) {
        header("Location: ../admin/index.php");
        exit;
    }
}

/**
 * Opcional: Função para obter o nome do admin logado (com fallback)
 * 
 * @return string Nome do administrador ou "Administrador" se não encontrado
 */
function get_admin_name() {
    return $_SESSION['user_nome'] ?? 'Administrador';
}

/**
 * Opcional: Função para logout específico do admin
 * (podes usar o logout.php normal, mas esta mantém a sessão limpa)
 */
function admin_logout() {
    // Limpa apenas as chaves relacionadas ao admin
    unset($_SESSION['user_id']);
    unset($_SESSION['user_nome']);
    unset($_SESSION['user_email']);
    unset($_SESSION['is_admin']);
    
    // Se quiser destruir toda a sessão:
    // session_destroy();
    
    header("Location: ../admin/login.php?msg=logout");
    exit;
}