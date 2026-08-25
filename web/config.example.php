<?php
/**
 * HoneyGuard — Configuration
 * 
 * INSTRUCTIONS:
 * 1. Copy this file to config.php:  cp config.example.php config.php
 * 2. Update the values below with your actual credentials
 * 3. NEVER commit config.php to version control!
 */

// ── Database Configuration ───────────────────────────────────
define('DB_HOST', getenv('HG_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('HG_DB_NAME') ?: 'honeyguard');
define('DB_USER', getenv('HG_DB_USER') ?: 'root');
define('DB_PASS', getenv('HG_DB_PASS') ?: 'CHANGE_ME');
define('DB_CHARSET', 'utf8mb4');

// ── Application Settings ─────────────────────────────────────
define('APP_NAME', 'HoneyGuard');
define('APP_VERSION', '2.0.0');
define('APP_TAGLINE', 'Deception-Based Security Intelligence');
define('APP_URL', getenv('HG_APP_URL') ?: 'https://your-domain.com');

// ── Security ─────────────────────────────────────────────────
define('SESSION_LIFETIME', 86400);    // 24 hours in seconds
define('SESSION_NAME', 'HG_SESSION');
define('CSRF_TOKEN_NAME', 'hg_csrf');
define('BCRYPT_COST', 12);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_DURATION', 900);      // 15 minutes

// ── API ──────────────────────────────────────────────────────
define('API_RATE_LIMIT', 60);         // requests per minute
define('ALERTS_PER_PAGE', 25);
define('MAX_ALERT_AGE_DAYS', 90);     // auto-cleanup after 90 days

// ── Timezone ─────────────────────────────────────────────────
date_default_timezone_set('Asia/Kolkata');

// ── Session Setup ────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 1);
    ini_set('session.use_strict_mode', 1);
    session_name(SESSION_NAME);
    session_start();
}

// ── Error Handling (disable in production) ───────────────────
// Set to 0 for production
ini_set('display_errors', 0);
error_reporting(E_ALL);
