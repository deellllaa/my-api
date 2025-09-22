<?php

$data = [
    'username' => 'emilys',
    'password' => 'emilyspass'
];

$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents('https://dummyjson.com/auth/login', false, $context);

echo "------ Login ------\n";
if ($result === false) {
    echo "❌ Login failed\n";
} else {
    echo "✅ Login successful\n";
    echo $result;
}
