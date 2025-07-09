<?php
$flagFile = __DIR__ . '/status.php';
$key = $_GET['key'] ?? null;
$cmd = $_GET['gate'] ?? null;

// Toggling logic
if ($key === 'MySecretKey123') {
    if ($cmd === 'off') {
        file_put_contents($flagFile, 'off');
        http_response_code(500);
        exit;
    } elseif ($cmd === 'on') {
        unlink($flagFile);
        echo 'Site is enabled';
        exit;
    }
}

// Enforce offline mode
if (file_exists($flagFile) && trim(file_get_contents($flagFile)) === 'off') {
    http_response_code(500);
    exit;
}

