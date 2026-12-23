<?php
/*
 * Full Name: Sukminttra A/P Wirat
 * Student Reg. Number: 18DIT25F1099
 * Class: DIT4D
 * Track & Group: Software & G3
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function requireLogin(): void
{
    // Redirect unauthenticated users
    if (empty($_SESSION['userEmail'])) {
        header('Location: login.php');
        exit;
    }

    // Session timeout: 10 minutes
    $timeout = 600;

    if (
        isset($_SESSION['lastActivity']) &&
        time() - (int) $_SESSION['lastActivity'] > $timeout
    ) {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax'
            ]);
        }

        session_destroy();

        header('Location: login.php?status=timeout');
        exit;
    }

    // Update last activity time
    $_SESSION['lastActivity'] = time();
}