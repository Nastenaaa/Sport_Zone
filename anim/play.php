<?php 
header('Content-Type: text/html; charset=utf-8');
$x = "SportZone — анімаційний об’єкт";
$y = "© 2025 SportZone • @sportzone.ua";
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <title>SportZone — Анімація</title>
  <link rel="stylesheet" href="../styles.css">
  <link rel="stylesheet" href="anim.css">
</head>
<body>
  <div class="page">
   
    <section class="block area-top bg-blue" aria-label="Блок 1">
      <div class="badge badge-x"><?= htmlspecialchars($x) ?></div>
    </section>

    <section class="block area-left bg-peach" aria-label="Блок 2">
      <nav class="menu" aria-label="Головне меню">
        <ul>
          <li><a href="../index.php?page=home">Головна</a></li>
          <li><a href="../index.php?page=workouts">Тренування</a></li>
          <li><a href="../index.php?page=nutrition">Харчування</a></li>
          <li><a href="../index.php?page=tips">Поради</a></li>
          <li><a href="../index.php?page=contacts">Контакти</a></li>
          <li><a class="active" href="play.php">Анімація</a></li>
        </ul>
      </nav>
    </section>

    <section class="block area-strip bg-green" aria-label="Блок 3">
      <div class="content"><b>Завдання:</b> Play → з’являється «work» у центрі (блок 4). Close → «work» зникає, нижче показується таблиця подій (LocalStorage vs Server).</div>
    </section>
 
    <section class="block area-center bg-white" aria-label="Блок 4">
      <div class="content">
        
        <div class="anim-toolbar">
          <button id="btnPlay" class="btn btn-primary">▶ Play</button>
        </div>
        <div id="afterClose"></div>
        
        <div id="results"></div>
        
        <div id="workHost"></div>
      </div>
    </section>
   
    <section class="block area-right bg-peach" aria-label="Блок 5">
      <div class="content">
        <p><b>Підказка:</b> квадрат 10×10px стартує з центру «anim», крок збільшується на +1 px кожен тик. Дотику до стінки — <i>stop → reload</i>, повний виліт — стоп анімації.</p>
      </div>
    </section>

    <section class="block area-bottom bg-blue" aria-label="Блок 6">
      <div class="badge badge-y"><?= htmlspecialchars($y) ?></div>
    </section>
  </div>

  <script>
    
    window.ANIM_API = {
      stream:  '../api/anim_log.php',     
      flush:   '../api/anim_flush.php',   
      getBoth: '../api/anim_logs.php'     
    };
  </script>
  <script src="anim.js"></script>
</body>
</html>
