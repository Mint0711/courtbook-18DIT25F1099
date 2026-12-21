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

// Set the application timezone
date_default_timezone_set('Asia/Kuala_Lumpur');

// Configure secure session cookies
if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Load court data
$courts = require __DIR__ . '/../data/courts.php';

// Load FeeCalculator class
require_once __DIR__ . '/../src/Booking/FeeCalculator.php';

// Create FeeCalculator object
$feeCalculator = new \App\Booking\FeeCalculator($courts);

// Function to prevent XSS
function escapeHtml(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}