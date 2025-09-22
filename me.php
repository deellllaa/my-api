<?php

$accessToken = 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6MSwidXNlcm5hbWUiOiJlbWlseXMiLCJlbWFpbCI6ImVtaWx5LmpvaG5zb25AeC5kdW1teWpzb24uY29tIiwiZmlyc3ROYW1lIjoiRW1pbHkiLCJsYXN0TmFtZSI6IkpvaG5zb24iLCJnZW5kZXIiOiJmZW1hbGUiLCJpbWFnZSI6Imh0dHBzOi8vZHVtbXlqc29uLmNvbS9pY29uL2VtaWx5cy8xMjgiLCJpYXQiOjE3NTg0NTMwMTMsImV4cCI6MTc1ODQ1NjYxM30.Y1tiL9Yob-vvDHvqxcwG3H2R_GKfXIhZX9qP6dbRS8o';

$options = [
    'http' => [
        'header'  => "Authorization: $accessToken\r\n",
        'method'  => 'GET'
    ]
];

$context = stream_context_create($options);
$result = file_get_contents('https://dummyjson.com/auth/me', false, $context);

echo "------ Me ------\n";
echo $result ? $result : "❌ Failed to fetch user info";
