<?php
require_once __DIR__ . '/../config/database.php';

function getSetting(string $key, string $default = ''): string {
    $db = getDB();
    if (!$db) return $default;
    $stmt = $db->prepare('SELECT value FROM settings WHERE `key` = ? LIMIT 1');
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['value'] : $default;
}

function getServices(): array {
    $db = getDB();
    if (!$db) return [];
    $stmt = $db->query('SELECT * FROM services WHERE active = 1 ORDER BY sort_order ASC');
    return $stmt->fetchAll();
}

function getClients(): array {
    $db = getDB();
    if (!$db) return [];
    $stmt = $db->query('SELECT * FROM clients WHERE active = 1 ORDER BY sort_order ASC');
    return $stmt->fetchAll();
}

function getStats(): array {
    $db = getDB();
    if (!$db) return [];
    $stmt = $db->query('SELECT * FROM stats WHERE active = 1 ORDER BY sort_order ASC');
    return $stmt->fetchAll();
}

function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function isInstalled(): bool {
    $db = getDB();
    if (!$db) return false;
    try {
        $db->query('SELECT 1 FROM settings LIMIT 1');
        return true;
    } catch (PDOException $e) {
        return false;
    }
}
