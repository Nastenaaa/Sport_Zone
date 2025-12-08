<?php
header('Content-Type: application/json; charset=utf-8');

$dir    = dirname(__DIR__).'/storage';
$stream = $dir.'/anim_stream.json';
$batch  = $dir.'/anim_batch.json';

$out = [
  'stream' => is_file($stream) ? (json_decode(file_get_contents($stream), true) ?: []) : [],
  'batch'  => is_file($batch)  ? (json_decode(file_get_contents($batch),  true) ?: []) : [],
];

echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
