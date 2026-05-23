<?php
/**
 * Application Configuration
 * PHP 8+ Modern Configuration
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// App Constants
define('APP_NAME', 'RAMENKU');
define('APP_URL', 'http://localhost/ramen');
define('APP_VERSION', '2.0.0');

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('PAGES_PATH', ROOT_PATH . '/pages');
define('ASSETS_PATH', ROOT_PATH . '/assets');

// Database
require_once CONFIG_PATH . '/database.php';

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting (Development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper Functions
function redirect(string $url): never {
    header("Location: " . APP_URL . "/" . $url);
    exit();
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function getUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

function getUsername(): string {
    return $_SESSION['username'] ?? 'Guest';
}

function setFlashMessage(string $type, string $message): void {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlashMessage(): ?array {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'];
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_type'], $_SESSION['flash_message']);
        return ['type' => $type, 'message' => $message];
    }
    return null;
}

// Security
function sanitize(string $data): string {
    return htmlspecialchars(strip_tags(trim($data)));
}

function generateToken(): string {
    return bin2hex(random_bytes(32));
}
?>
