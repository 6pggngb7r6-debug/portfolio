(() => {
  const cv = document.getElementById('bg');
  const ctx = cv.getContext('2d');
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const REFRACTORY = 0.4, RATE = reduce ? 0.8 : 2.2;
  let W = 0, H = 0, neurons = [], edges = [], pulses = [], lastMove = 0;

  const stops = [[176, 18, 111], [236, 47, 155], [139, 61, 214]];
  function color(t) {
    const s = t * 2, i = Math.min(1, Math.floor(s)), f = s - i;
    return stops[i].map((v, k) => Math.round(v + (stops[i + 1][k] - v) * f));
  }
  const rgba = (c, a) => `rgba(${c[0]},${c[1]},${c[2]},${a})`;

  function build() {
    const dpr = Math.min(devicePixelRatio || 1, 2);
    W = innerWidth; H = innerHeight;
    cv.width = W * dpr; cv.height = H * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const n = Math.max(30, Math.min(80, Math.round(W * H / 16000)));
    const minD = Math.sqrt(W * H / n) * 0.6;
    neurons = []; edges = []; pulses = [];
    for (let tries = 0; neurons.length < n && tries < 6000; tries++) {
      const x = 20 + Math.random() * (W - 40), y = 20 + Math.random() * (H - 40);
      if (neurons.every(o => Math.hypot(o.x - x, o.y - y) > minD))
        neurons.push({ x, y, v: 0, t: Infinity, flash: 0, col: color(Math.random()) });
    }
    neurons.forEach((a, i) => {
      neurons.map((b, j) => ({ j, d: Math.hypot(a.x - b.x, a.y - b.y) }))
        .filter(o => o.j !== i).sort((p, q) => p.d - q.d).slice(0, 3)
        .forEach(o => {
          const b = neurons[o.j], dx = b.x - a.x, dy = b.y - a.y, len = Math.hypot(dx, dy);
          const bend = (Math.random() < 0.5 ? -1 : 1) * len * 0.18;
          edges.push({ a: i, b: o.j, len, cx: (a.x + b.x) / 2 - dy / len * bend, cy: (a.y + b.y) / 2 + dx / len * bend });
        });
    });
  }

  function fire(i) {
    const n = neurons[i];
    if (n.t < REFRACTORY) return;
    n.t = 0; n.v = 0; n.flash = 1;
    edges.forEach(e => { if (e.a === i) pulses.push({ e, p: 0 }); });
  }

  function step(dt) {
    if (Math.random() < RATE * dt) fire(Math.floor(Math.random() * neurons.length));
    neurons.forEach(n => {
      n.t += dt; n.v = Math.max(0, n.v - n.v * dt * 0.9); n.flash = Math.max(0, n.flash - dt * 2.2);
    });
    const speed = reduce ? 150 : 260;
    for (let k = pulses.length - 1; k >= 0; k--) {
      const p = pulses[k];
      p.p += speed / p.e.len * dt;
      if (p.p >= 1) {
        const t = neurons[p.e.b];
        if (t.t >= REFRACTORY) { t.v += 0.5; if (t.v >= 1) fire(p.e.b); }
        pulses.splice(k, 1);
      }
    }
  }

  function draw() {
    const g = ctx.createRadialGradient(W * .5, H * .45, 0, W * .5, H * .45, Math.max(W, H) * .75);
    g.addColorStop(0, '#fffafc'); g.addColorStop(1, '#ffd6ea');
    ctx.globalCompositeOperation = 'source-over';
    ctx.fillStyle = g; ctx.fillRect(0, 0, W, H);
    ctx.lineWidth = 1;
    edges.forEach(e => {
      const a = neurons[e.a];
      ctx.strokeStyle = rgba(a.col, 0.3);
      ctx.beginPath(); ctx.moveTo(a.x, a.y);
      ctx.quadraticCurveTo(e.cx, e.cy, neurons[e.b].x, neurons[e.b].y); ctx.stroke();
    });
    pulses.forEach(p => {
      const a = neurons[p.e.a], b = neurons[p.e.b], q = 1 - p.p;
      const x = q * q * a.x + 2 * q * p.p * p.e.cx + p.p * p.p * b.x;
      const y = q * q * a.y + 2 * q * p.p * p.e.cy + p.p * p.p * b.y;
      ctx.fillStyle = rgba(a.col, 0.28); ctx.beginPath(); ctx.arc(x, y, 11, 0, 6.283); ctx.fill();
      ctx.fillStyle = 'rgba(157,15,102,0.95)'; ctx.beginPath(); ctx.arc(x, y, 3, 0, 6.283); ctx.fill();
    });
    neurons.forEach(n => {
      const r = 5 + n.flash * 7, glow = 14 + n.flash * 30;
      const h = ctx.createRadialGradient(n.x, n.y, 0, n.x, n.y, glow);
      h.addColorStop(0, rgba(n.col, 0.35 + n.flash * 0.5)); h.addColorStop(1, rgba(n.col, 0));
      ctx.fillStyle = h; ctx.beginPath(); ctx.arc(n.x, n.y, glow, 0, 6.283); ctx.fill();
      ctx.fillStyle = n.flash > 0.05 ? 'rgba(255,20,147,1)' : rgba(n.col, 0.95);
      ctx.beginPath(); ctx.arc(n.x, n.y, r, 0, 6.283); ctx.fill();
    });
  }

  function poke(x, y, reach) {
    let best = -1, bd = reach;
    neurons.forEach((n, i) => { const d = Math.hypot(n.x - x, n.y - y); if (d < bd) { bd = d; best = i; } });
    if (best >= 0) fire(best);
  }
  addEventListener('pointerdown', e => poke(e.clientX, e.clientY, 40));
  addEventListener('pointermove', e => {
    const now = performance.now();
    if (now - lastMove > 90) { lastMove = now; poke(e.clientX, e.clientY, 26); }
  });

  let rw = innerWidth;
  addEventListener('resize', () => {
    if (innerWidth !== rw || Math.abs(innerHeight - H) > 160) { rw = innerWidth; build(); }
  });

  build();
  let last = performance.now();
  (function loop(now) {
    const dt = Math.min(0.05, (now - last) / 1000); last = now;
    if (!document.hidden) { step(dt); draw(); }
    requestAnimationFrame(loop);
  })(last);
})();
