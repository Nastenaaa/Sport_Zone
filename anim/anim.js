// ===== Налаштування збереження подій =====
const LS_KEY = 'sportzone_anim_events_v2';
let events = [];
let seq = 1;

const nowISO = () => new Date().toISOString();

// Запис однієї події: у пам’ять + на сервер (stream)
const pushEvent = (type, message) => {
  const item = { seq: seq++, type, message, client_time: nowISO() };

  events.push(item);
  localStorage.setItem(LS_KEY, JSON.stringify(events));

  fetch('../api/anim_log.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(item)
  }).catch(() => {});
};

// Відправка всього журналу на сервер (batch)
const saveBatchToServer = () =>
  fetch('../api/anim_flush.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({
      batch: JSON.parse(localStorage.getItem(LS_KEY) || '[]')
    })
  });


// очистити локальний журнал
function clearStorage() {
  events = [];
  localStorage.removeItem(LS_KEY);
  seq = 1;
}

// ===== Побудова інтерфейсу =====
function mkBtn(label, cls) {
  const b = document.createElement('button');
  b.className = 'btn ' + cls;
  b.textContent = label;
  return b;
}

function renderWork(host) {
  host.innerHTML = '';

  const work = document.createElement('div');
  work.id = 'work';
  work.className = 'work';

  // --- Controls (верхня частина) ---
  const controls = document.createElement('div');
  controls.className = 'controls';

  const msg = document.createElement('div');
  msg.id = 'msg';
  msg.textContent = 'Готово до старту';

  const btnStart  = mkBtn('Start',  'primary');
  const btnStop   = mkBtn('Stop',   'ghost'); btnStop.hidden   = true;
  const btnReload = mkBtn('Reload', 'ghost'); btnReload.hidden = true;
  const btnClose  = mkBtn('Close ✖','danger');

  const btns = document.createElement('div');
  btns.append(btnStart, btnStop, btnReload, btnClose);

  controls.append(msg, btns);

  // --- Область анімації ---
  const anim = document.createElement('div');
  anim.className = 'anim';
  anim.id = 'anim';

  const sq = document.createElement('div');
  sq.className = 'square';
  anim.append(sq);

  host.append(controls);
  host.append(work);
  work.append(anim);

  // ===== Логіка анімації =====
  const S = 10;          
  let x = 0, y = 0;      
  let dir = 0;          
  let speed = 80;       
  const accel = 40;      
  let running = false;
  let rafId = null;
  let flownOut = false;

  function centerSquare() {
    const w = anim.clientWidth;
    const h = anim.clientHeight;
    x = (w - S) / 2;
    y = (h - S) / 2;
    sq.style.transform = `translate3d(${x}px, ${y}px, 0)`;
  }

  centerSquare();
  window.addEventListener('resize', centerSquare);

  function report(text) {
    msg.textContent = text;
    pushEvent('info', text);
  }

  const dirVec = () => ([
    [ 1, 0],  // →
    [ 0, 1],  // ↓
    [-1, 0],  // ←
    [ 0,-1]   // ↑
  ][dir]);

  function stepLoop() {
    let last = performance.now();

    const loop = (t) => {
      const dt = (t - last) / 1000;
      last = t;

      // прискорення
      speed += accel * dt;

      const [dx, dy] = dirVec();
      x += dx * speed * dt;
      y += dy * speed * dt;

      sq.style.transform = `translate3d(${x}px, ${y}px, 0)`;

      const w = anim.clientWidth;
      const h = anim.clientHeight;

      const touch =
        (x <= 0 || y <= 0 || x + S >= w || y + S >= h);
      const fullOut =
        (x < -S || y < -S || x > w || y > h);

      if (touch) {
        stop(false);
        btnStop.hidden   = true;
        btnReload.hidden = false;
        report('дотик до стінки');
      }
      if (fullOut && !flownOut) {
        flownOut = true;
        stop(false);
        report('виліт за межі anim — анімацію зупинено');
      }

      if (running) {
        rafId = requestAnimationFrame(loop);
      }
    };

    rafId = requestAnimationFrame(loop);
  }

  function start() {
    if (running || flownOut) return;
    running = true;
    btnStart.hidden = true;
    btnStop.hidden  = false;
    report('start');
    stepLoop();
  }

  function stop(byUser = true) {
    if (!running && !rafId) return;
    running = false;
    if (rafId) {
      cancelAnimationFrame(rafId);
      rafId = null;
    }
    if (byUser) report('stop');
    btnStart.hidden = false;
    btnStop.hidden  = true;
  }

  function reload() {
    // Переходимо до наступного напрямку
    dir = (dir + 1) % 4;
    speed = 80;
    centerSquare();
    btnReload.hidden = true;
    btnStart.hidden  = false;
    report('reload — квадрат повернено в центр');
  }

  // Прив’язка кнопок
  btnStart.onclick  = start;
  btnStop.onclick   = () => stop(true);
  btnReload.onclick = reload;
  btnClose.onclick  = async () => {
  pushEvent('close','користувач закрив work');
  await saveBatchToServer();
  showComparison();

  
  host.innerHTML = '';
};


  pushEvent('open', 'відкрито work');
}

function showComparison() {
  const box = document.getElementById('eventsCompare');

  // --- LocalStorage ---
  const loc = JSON.parse(localStorage.getItem(LS_KEY) || '[]');
  const tbL = box.querySelector('#tblLocal tbody');
  tbL.innerHTML = '';

  loc.forEach(e => {
    const tr = document.createElement('tr');
    tr.innerHTML =
      `<td>${e.seq}</td>` +
      `<td>${e.type}</td>` +
      `<td>${e.message}</td>` +
      `<td>${e.client_time}</td>`;
    tbL.appendChild(tr);
  });

  // --- Server події ---
  const tbS = box.querySelector('#tblServer tbody');
  tbS.innerHTML = '';

  fetch('../api/load_events.php')
    .then(r => r.json())
    .then(j => {
     
      let serverEvents = [];
      if (Array.isArray(j)) {
        serverEvents = j;
      } else {
        serverEvents = j.events || j.stream || j.batch || [];
      }

      if (!serverEvents.length) {
        const tr = document.createElement('tr');
        tr.innerHTML =
          '<td colspan="4" style="text-align:center; color:#888;">Немає подій на сервері</td>';
        tbS.appendChild(tr);
        return;
      }

      // якщо лише останній прогін
      // const sliceCount = loc.length || serverEvents.length;
      // serverEvents = serverEvents.slice(-sliceCount);

      serverEvents.forEach(e => {
        const tr = document.createElement('tr');
        tr.innerHTML =
          `<td>${e.seq || ''}</td>` +
          `<td>${e.type || ''}</td>` +
          `<td>${e.message || ''}</td>` +
          `<td>${e.server_time || e.t_server || e.time || ''}</td>`;
        tbS.appendChild(tr);
      });
    })
    .catch(err => {
      console.warn('Помилка завантаження server подій:', err);
      const tr = document.createElement('tr');
      tr.innerHTML =
        '<td colspan="4" style="text-align:center; color:#888;">Помилка читання серверних подій</td>';
      tbS.appendChild(tr);
    });

  box.hidden = false;
}




window.addEventListener('DOMContentLoaded', () => {
  events = JSON.parse(localStorage.getItem(LS_KEY) || '[]');
  if (events.length) {
    seq = Math.max(...events.map(x => x.seq)) + 1;
  }

  const host = document.getElementById('workHost');
  const btnPlay = document.getElementById('btnPlay');

  btnPlay.onclick = () => {
    const box = document.getElementById('eventsCompare');
    if (box) box.hidden = true;

    clearStorage();
    renderWork(host);
  };
});

