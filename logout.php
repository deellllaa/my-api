<?php

$token = 'توکن دریافتی از login.php';
$options = [
    'http' => [
        'header'  => "Authorization: Bearer $token\r\nContent-type: application/json\r\n",
        'method'  => 'POST'
    ]
];

$context  = stream_context_create($options);
$result = file_get_contents('http://127.0.0.1:8000/api/logout', false, $context);

if ($result === FALSE) {
    echo "❌ Logout failed\n";
    exit;
}

$response = json_decode($result, true);
echo "✅ " . $response['message'];
