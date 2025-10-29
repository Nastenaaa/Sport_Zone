<?php // SPORT_ZONE/carousel/viewer.php
header('Content-Type: text/html; charset=utf-8');
$x = "SportZone — Галерея";
$y = "© 2025 SportZone • @sportzone.ua";
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <title>SportZone — Галерея (Перегляд)</title>
  <link rel="stylesheet" href="../styles.css">
  <style>
  .cz-carousel {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    border: 1px solid #e5e7eb;
    background: #f7f9ff;
    box-shadow: 0 10px 30px rgba(0, 0, 0, .12);
    height: 480px;
    max-width: 100%;
  }

  .cz-slides {
    display: flex;
    transition: transform .6s cubic-bezier(.22, .61, .36, 1);
    height: 100%;
  }

  .cz-slide {
    min-width: 100%;
    position: relative;
    color: #111827;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .cz-slide img {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    display: block;
    border-radius: 12px;
  }

  .cz-cap {
    position: absolute;
    left: 16px;
    right: 16px;
    bottom: 16px;
    padding: 10px 12px;
    border-radius: 10px;
    background: rgba(15, 27, 48, .5);
    color: #fff;
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, .18);
    font-weight: 600;
    line-height: 1.35;
  }

  .cz-nav {
    position: absolute;
    inset: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 8px;
    pointer-events: none;
  }

  .cz-btn {
    pointer-events: auto;
    width: 40px;
    height: 40px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, .35);
    background: rgba(255, 255, 255, .45);
    color: #0f3b9d;
    font-weight: 800;
    cursor: pointer;
    display: grid;
    place-items: center;
    backdrop-filter: blur(6px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, .18);
    transition: transform .15s ease, background .2s;
  }

  .cz-btn:hover {
    transform: scale(1.06);
    background: rgba(255, 255, 255, .7);
  }

  .cz-btn:active {
    transform: scale(.98);
  }

  .cz-dots {
    display: flex;
    gap: 8px;
    justify-content: center;
    margin: 12px 0;
  }

  .cz-dot {
    width: 10px;
    height: 10px;
    border-radius: 999px;
    background: #d1d5db;
    cursor: pointer;
    transition: transform .15s ease, background .2s;
  }

  .cz-dot:hover {
    transform: scale(1.15);
  }

  .cz-dot.active {
    background: #2563eb;
    box-shadow: 0 0 0 6px rgba(37, 99, 235, .18);
  }

  .cz-carousel[data-paused="true"]::after {
    content: "Paused";
    position: absolute;
    top: 10px;
    right: 12px;
    font-size: 12px;
    color: #e5e7eb;
    opacity: .85;
  }

  @media (max-width: 640px) {
    .cz-carousel {
      height: 360px;
    }
  }

  .menu a.active {
    background: #e8f0ff;
    border-color: #c7d7ff;
    color: #0f3b9d;
  }
</style>

</head>
<body>
  <div class="page">
    <section class="block area-top bg-blue"><div class="badge badge-x"><?=htmlspecialchars($x)?></div></section>
    <section class="block area-left bg-peach">
  <nav class="menu" aria-label="Головне меню">
    <ul>
      <li><a href="../index.php?page=home">Головна</a></li>
      <li><a href="../index.php?page=workouts">Тренування</a></li>
      <li><a href="../index.php?page=nutrition">Харчування</a></li>
      <li><a href="../index.php?page=tips">Поради</a></li>
      <li><a href="../index.php?page=contacts">Контакти</a></li>
      <li><a class="active" href="editor.php">Медіа-центр — Редактор</a></li>
      <li><a href="viewer.php">Медіа-центр — Перегляд</a></li>
    </ul>
  </nav>
</section>

    <section class="block area-strip bg-green">
      <nav class="menu"><ul>
        <li><a href="editor.php">Редактор</a></li>
        <li><a class="active" href="viewer.php">Перегляд</a></li>
      </ul></nav>
    </section>

    <section class="block area-center bg-white">
      <div class="content">
        <div id="cz" class="cz-carousel" aria-roledescription="carousel">
          <div id="slides" class="cz-slides"></div>
          <div class="cz-nav">
            <button class="cz-btn" id="prev" aria-label="Попередній">‹</button>
            <button class="cz-btn" id="next" aria-label="Наступний">›</button>
          </div>
        </div>
        <div id="dots" class="cz-dots" role="tablist" aria-label="Позиції"></div>
      </div>
    </section>

    <section class="block area-right bg-peach"><div class="content"><p>Натискай на точки або стрілки. Свайп працює на мобільних.</p></div></section>
    <section class="block area-bottom bg-blue"><div class="badge badge-y"><?=htmlspecialchars($y)?></div></section>
  </div>

<script>
let ST = { items:[], idx:0, timer:null, durations:[], updated_at:0 };

function render(items){
  const slides = document.getElementById('slides');
  const dots   = document.getElementById('dots');
  slides.innerHTML = items.map(s => `
    <div class="cz-slide">
      <img src="${s.url}" alt="">
      <div class="cz-cap">${(s.caption||'').replace(/</g,'&lt;')}</div>
    </div>`).join('');
  dots.innerHTML = items.map((_,i)=>`<div class="cz-dot ${i? '' : 'active'}" data-i="${i}" role="tab" aria-selected="${i? 'false':'true'}"></div>`).join('');
  ST.items = items; ST.idx = 0; ST.durations = items.map(s=>Math.max(500, s.duration|0 || 3000));
  update(); restart();
}
function update(){
  document.getElementById('slides').style.transform = `translateX(${ST.idx*-100}%)`;
  [...document.querySelectorAll('.cz-dot')].forEach((d,i)=>{
    d.classList.toggle('active', i===ST.idx);
    d.setAttribute('aria-selected', i===ST.idx ? 'true' : 'false');
  });
}
function next(){ if(!ST.items.length) return; ST.idx = (ST.idx+1)%ST.items.length; update(); restart(); }
function prev(){ if(!ST.items.length) return; ST.idx = (ST.idx-1+ST.items.length)%ST.items.length; update(); restart(); }
function restart(){ clearTimeout(ST.timer); if(!ST.items.length) return; ST.timer = setTimeout(next, ST.durations[ST.idx]||3000); }

document.getElementById('next').onclick = next;
document.getElementById('prev').onclick = prev;
document.getElementById('dots').onclick = e => { const d=e.target.closest('.cz-dot'); if(!d) return; ST.idx=+d.dataset.i; update(); restart(); };

// пауза при наведенні + свайп + клавіатура
const cz = document.getElementById('cz');
cz.addEventListener('mouseenter', ()=>{ clearTimeout(ST.timer); cz.dataset.paused="true"; });
cz.addEventListener('mouseleave', ()=>{ delete cz.dataset.paused; restart(); });
let startX=null;
cz.addEventListener('touchstart', e=>{ startX = e.touches[0].clientX; }, {passive:true});
cz.addEventListener('touchend',   e=>{ if(startX===null) return; const dx=e.changedTouches[0].clientX-startX; if(Math.abs(dx)>40) (dx<0?next():prev()); startX=null; });
document.addEventListener('keydown', e=>{ if(e.key==='ArrowRight')next(); else if(e.key==='ArrowLeft')prev(); });

async function pull(){
  const r = await fetch('../api/sportzone_load_carousel.php?ts='+Date.now());
  const j = await r.json();
  if(j.updated_at && j.updated_at !== ST.updated_at){
    ST.updated_at = j.updated_at;
    render(j.data.items || []);
  }
}
(async()=>{ await pull(); })();
setInterval(pull, 5000);
</script>
</body>
</html>
