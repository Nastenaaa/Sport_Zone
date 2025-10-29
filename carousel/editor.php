<?php // SPORT_ZONE/carousel/editor.php
header('Content-Type: text/html; charset=utf-8');
$x = "SportZone — твій простір сили й енергії";
$y = "© 2025 SportZone • @sportzone.ua";
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <title>SportZone — Галерея (Редактор)</title>
  <link rel="stylesheet" href="../styles.css">
  <style>
    .cz-wrap{display:flex;flex-direction:column;gap:12px}
    .cz-toolbar{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
    .cz-btn{padding:8px 12px;border:1px solid #c7d7ff;border-radius:8px;background:#e8f0ff;color:#0f3b9d;font-weight:600;cursor:pointer}
    .cz-btn.danger{background:#ffe7e7;border-color:#ffc6c6;color:#a31919}
    .cz-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px}
    .cz-card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:12px;box-shadow:var(--shadow)}
    .cz-card label{display:block;font-size:.9rem;color:#374151;margin:.4rem 0 .25rem}
    .cz-card input,.cz-card textarea{width:100%;padding:8px;border:1px solid #d1d5db;border-radius:8px}
    .cz-actions{display:flex;gap:8px;margin-top:8px}
    .cz-preview img{max-width:100%;display:block;border:1px solid #e5e7eb;border-radius:8px}
    .cz-note{font-size:.9rem;color:#6b7280}
    .menu a.active{background:#e8f0ff;border-color:#c7d7ff;color:#0f3b9d}
    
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
        <li><a class="active" href="editor.php">Редактор</a></li>
        <li><a href="viewer.php">Перегляд</a></li>
      </ul></nav>
    </section>

    <section class="block area-center bg-white">
      <div class="content">
        <div class="cz-wrap">
          <div class="cz-toolbar">
            <button id="cz-add" class="cz-btn">+ Додати слайд</button>
            <button id="cz-save" class="cz-btn">💾 Зберегти</button>
            <span id="cz-status" class="cz-note"></span>
          </div>
          <section id="cz-slides" class="cz-grid"></section>
        </div>
      </div>
    </section>

    <section class="block area-right bg-peach"><div class="content"><p><b>Порада:</b> використовуй або зовнішні прямі JPG/PNG, або свої файли з <code>../images/...</code></p></div></section>
    <section class="block area-bottom bg-blue"><div class="badge badge-y"><?=htmlspecialchars($y)?></div></section>
  </div>

<script>
const $wrap   = document.getElementById('cz-slides');
const $status = document.getElementById('cz-status');

function tplSlide({url='',caption='',duration=3000}={}){
  return `
    <div class="cz-card">
      <label>URL зображення</label>
      <input type="url" name="url" placeholder="https://... або ../images/..." value="${url}">
      <label>Підпис</label>
      <textarea name="caption" rows="2" placeholder="Короткий опис">${caption}</textarea>
      <label>Тривалість (мс)</label>
      <input type="number" name="duration" min="500" step="100" value="${duration}">
      <div class="cz-actions">
        <button type="button" class="cz-btn up">↑</button>
        <button type="button" class="cz-btn down">↓</button>
        <button type="button" class="cz-btn danger del">Видалити</button>
        <button type="button" class="cz-btn prev">👁 Перегляд</button>
      </div>
      <div class="cz-preview" hidden></div>
    </div>`;
}

async function loadInitial(){
  try{
    const r = await fetch('../api/sportzone_load_carousel.php?ts='+Date.now());
    const j = await r.json();
    const items = j?.data?.items || [];
    $wrap.innerHTML = items.map(tplSlide).join('');
  }catch{ $wrap.innerHTML = ''; }
}
loadInitial();

document.getElementById('cz-add').onclick = () => {
  $wrap.insertAdjacentHTML('beforeend', tplSlide());
};

$wrap.addEventListener('click', e=>{
  const card = e.target.closest('.cz-card');
  if(!card) return;
  if(e.target.classList.contains('del')) card.remove();
  if(e.target.classList.contains('up'))  card.previousElementSibling && card.parentNode.insertBefore(card, card.previousElementSibling);
  if(e.target.classList.contains('down')){ const n = card.nextElementSibling; n && card.parentNode.insertBefore(n, card); }
  if(e.target.classList.contains('prev')){
    const url = card.querySelector('[name=url]').value.trim();
    const cap = card.querySelector('[name=caption]').value.trim();
    const box = card.querySelector('.cz-preview');
    if(!url){ box.innerHTML = ''; box.hidden = true; return; }
    box.innerHTML = `<img src="${url}" alt=""><div class="cz-note">${cap.replace(/</g,'&lt;')}</div>`;
    box.hidden = false;
  }
});

document.getElementById('cz-save').onclick = async ()=>{
  const items = [...$wrap.querySelectorAll('.cz-card')].map(c=>({
    url: c.querySelector('[name=url]').value.trim(),
    caption: c.querySelector('[name=caption]').value.trim(),
    duration: Math.max(500, parseInt(c.querySelector('[name=duration]').value,10)||3000)
  })).filter(x=>x.url);
  const payload = {updated_at: Date.now(), items};
  try{
    $status.textContent = 'Зберігаю...';
    const r = await fetch('../api/sportzone_save_carousel.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});
    if(!r.ok) throw new Error('HTTP '+r.status);
    const j = await r.json();
    $status.textContent = 'Збережено: '+new Date(j.updated_at).toLocaleString();
  }catch(err){
    $status.textContent = 'Помилка: '+err.message;
  }
};
</script>
</body>
</html>
