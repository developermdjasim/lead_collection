<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_HOST = '127.0.0.1';
$DB_NAME = 'leadflow_bd';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

function is_super_admin(): bool {
    return ($_SESSION['user_role'] ?? '') === 'super_admin';
}

function require_login_page(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_login_api(): void {
    if (!is_logged_in()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
        exit;
    }
}

function log_user_activity(PDO $pdo, string $actionType, string $details): void {
    $uid = $_SESSION['user_id'] ?? null;
    $uname = $_SESSION['user_name'] ?? 'Unknown';
    $urole = $_SESSION['user_role'] ?? 'general_admin';
    $stmt = $pdo->prepare("
        INSERT INTO user_activity_logs (user_id, user_name, user_role, action_type, details, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$uid, $uname, $urole, $actionType, $details]);
}

function log_lead_history(PDO $pdo, string $leadId, string $actionType, string $description): void {
    $uname = $_SESSION['user_name'] ?? 'Unknown';
    $urole = $_SESSION['user_role'] ?? 'general_admin';
    $stmt = $pdo->prepare("
        INSERT INTO lead_history (lead_id, action_type, description, actor_name, actor_role, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$leadId, $actionType, $description, $uname, $urole]);
}