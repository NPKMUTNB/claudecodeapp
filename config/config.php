<?php

// Base URL configuration
define('BASE_URL', 'http://localhost/claudecodeapp/public');

// Site name
define('SITE_NAME', 'PHP MVC Login System');

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
