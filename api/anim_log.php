<?php
header('Content-Type: application/json; charset=utf-8');

$dir = dirname(__DIR__).'/storage';
if (!is_dir($dir)) {
    mkdir($dir, 0775, true);
}

$file = $dir.'/anim_stream.json';
$body = json_decode(file_get_contents('php://input') ?? '[]', true);

if (!is_array($body)) {
    http_response_code(400);
    echo json_encode(['error' => 'bad payload']);
    exit;
}

$now = (int) round(microtime(true) * 1000);
$body['t_server'] = $now;

$all = [];
if (is_file($file)) {
    $all = json_decode(file_get_contents($file), true) ?: [];
}
$all[] = $body;

file_put_contents(
    $file,
    json_encode($all, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)
);

echo json_encode(['ok' => 1, 'saved' => count($all), 'last' => $body]);
