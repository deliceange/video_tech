<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return !empty($_SESSION['userid']);
}

function current_role(): string {
    return $_SESSION['role'] ?? '';
}

function is_admin(): bool {
    return current_role() === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * @param string|string[] $roles
 */
function require_role($roles): void {
    require_login();
    if (is_admin()) {
        return;
    }
    $roles = (array) $roles;
    if (!in_array(current_role(), $roles, true)) {
        header('Location: roleexec.php');
        exit;
    }
}

function require_staff_or_redirect(): void {
    require_login();
    $role = current_role();
    if (!in_array($role, ['admin', 'hr', 'hod', 'register', 'lecturer', 'student'], true)) {
        header('Location: login.php');
        exit;
    }
}
