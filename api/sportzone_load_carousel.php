<?php // SPORT_ZONE/api/sportzone_load_carousel.php
header('Content-Type: application/json; charset=utf-8');
$file = dirname(__DIR__).'/storage/sportzone_carousel.json';
if (!is_file($file)) { echo json_encode(['updated_at'=>0, 'data'=>['items'=>[]]]); exit; }
$txt = file_get_contents($file);
if ($txt === false) { http_response_code(500); echo json_encode(['error'=>'Read error']); exit; }
echo $txt;
