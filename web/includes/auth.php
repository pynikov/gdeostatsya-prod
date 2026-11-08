<?php
require_once __DIR__ . '/../includes/security.php';
// Функция проверки авторизации администратора
function checkAdminAuth() {
    if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
        header('Location: ' . BASE_URL . '/admin-login');
        exit;
    }
}

// Функция получения информации о текущем администраторе
function getCurrentAdmin() {
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
        return [
            'id' => $_SESSION['admin_id'],
            'username' => $_SESSION['admin_username']
        ];
    }
    return null;
}
?>
