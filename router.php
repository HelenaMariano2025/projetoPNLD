<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/health' || $path === '/health.php') {
    require_once __DIR__ . '/health.php';
    return true;
}

if ($path === '/') {
    header('Location: /login.php', true, 302);
    return true;
}

return false;
