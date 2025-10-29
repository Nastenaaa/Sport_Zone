<?php // SPORT_ZONE/api/sportzone_save_carousel.php
header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
if ($raw === false) { http_response_code(400); echo json_encode(['error'=>'No body']); exit; }
$data = json_decode($raw, true);
if (!is_array($data) || !isset($data['items'])) { http_response_code(422); echo json_encode(['error'=>'Invalid payload']); exit; }

$items = [];
foreach ($data['items'] as $it) {
  $u = trim((string)($it['url'] ?? '')); if ($u==='') continue;
  $items[] = [
    'url' => $u,
    'caption' => (string)($it['caption'] ?? ''),
    'duration' => max(500, (int)($it['duration'] ?? 3000)),
  ];
}
$payload = ['updated_at'=>time()*1000,'data'=>['items'=>$items]];

$dir = dirname(__DIR__).'/storage';
$file = $dir.'/sportzone_carousel.json';
if (!is_dir($dir)) mkdir($dir, 0775, true);
$tmp = $file.'.tmp';
file_put_contents($tmp, json_encode($payload, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT));
rename($tmp, $file);

echo json_encode($payload);
