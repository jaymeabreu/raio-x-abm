<?php
// ═══════════════════════════════════════════════════════════
//  RAIO-X ABM · Funções de Autenticação e Sessão
// ═══════════════════════════════════════════════════════════

require_once __DIR__ . '/config.php';

ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Lax');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Verifica se o usuário está logado ────────────────────
function isLoggedIn(): bool {
    return isset($_SESSION['user_id'])
        && isset($_SESSION['last_activity'])
        && (time() - $_SESSION['last_activity']) < SESSION_LIFETIME;
}

// ── Redireciona para login se não estiver autenticado ────
function requireLogin(): void {
    if (!isLoggedIn()) {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;
    }
    // Renova timestamp de atividade
    $_SESSION['last_activity'] = time();
}

// ── Tenta fazer login ────────────────────────────────────
function attemptLogin(string $email, string $password): array {
    $db = getDB();
    $stmt = $db->prepare('SELECT id, name, email, password, role, owner_name FROM users WHERE email = ? AND active = 1 LIMIT 1');
    $stmt->execute([strtolower(trim($email))]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return ['ok' => false, 'error' => 'E-mail ou senha incorretos.'];
    }

    // Regenera session ID por segurança
    session_regenerate_id(true);

    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role'];
    $_SESSION['owner_name'] = $user['owner_name']; // nome que aparece como "owner" nos clientes
    $_SESSION['last_activity'] = time();

    // Registra último login
    $db->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);

    return ['ok' => true];
}

// ── Encerra sessão ───────────────────────────────────────
function logout(): void {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

// ── Retorna dados do usuário logado ──────────────────────
function currentUser(): array {
    return [
        'id'        => $_SESSION['user_id']    ?? 0,
        'name'      => $_SESSION['user_name']  ?? '',
        'email'     => $_SESSION['user_email'] ?? '',
        'role'      => $_SESSION['user_role']  ?? 'analista',
        'ownerName' => $_SESSION['owner_name'] ?? '',
    ];
}
