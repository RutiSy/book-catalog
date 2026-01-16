<?php

$params = [
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
];

$localConfig = __DIR__ . '/params-local.php';
if (file_exists($localConfig)) {
    $localParams = require $localConfig;
    $params = array_merge($params, $localParams);
}

return $params;