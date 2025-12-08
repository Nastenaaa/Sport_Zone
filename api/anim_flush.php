<?php
header('Content-Type: application/json; charset=utf-8');

$dir = dirname(__DIR__).'/storage';
if (!is_dir($dir)) {
    mkdir($dir, 0775, true);
}
$file = $dir.'/anim_batch.json';

$body  = json_decode(file_get_contents('php://input') ?? '[]', true);
$batch = isset($body['batch']) && is_array($body['batch']) ? $body['batch'] : [];

$now = (int) round(microtime(true) * 1000);
foreach ($batch as &$e) {
    $e['t_server'] = $now;
}
unset($e);

$all = [];
if (is_file($file)) {
    $all = json_decode(file_get_contents($file), true) ?: [];
}
$all = array_merge($all, $batch);

file_put_contents(
    $file,
    json_encode($all, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)
);

echo json_encode(['ok' => 1, 'saved' => count($all)]);
