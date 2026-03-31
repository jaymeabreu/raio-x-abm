<?php
// ═══════════════════════════════════════════════════════════
//  RAIO-X ABM · Configurações do Banco de Dados
//  Preencha com os dados da hospedagem SiteGround
// ═══════════════════════════════════════════════════════════

define('DB_HOST', 'localhost');          // normalmente localhost no SiteGround
define('DB_NAME', 'dbmerabuxi9hnw');          // nome do banco que você criar no cPanel
define('DB_USER', 'ud3jnes0zi5uf');     // usuário do banco (cPanel > MySQL Databases)
define('DB_PASS', '32`13t312<)b');  // senha do usuário do banco

define('APP_NAME', 'Raio-X · ABM');
define('SESSION_LIFETIME', 60 * 60 * 8); // 8 horas de sessão

// Conexão PDO (não altere abaixo)
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:40px;color:#ff6b5b;background:#0c0c0d;min-height:100vh;">
                <h2>Erro de conexão com o banco</h2>
                <p>Verifique as configurações em <code>config.php</code></p>
                <small>' . htmlspecialchars($e->getMessage()) . '</small>
            </div>');
        }
    }
    return $pdo;
}
