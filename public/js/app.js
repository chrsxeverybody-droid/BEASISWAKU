function hidePreloader() {
    const pre = document.getElementById('preloader');
    if (pre) pre.classList.add('hide');
}

function initHeroParticles() {
    const canvas = document.getElementById('hero-particles');
    if (!canvas || !canvas.parentElement) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let w = 0, h = 0, pts = [];
    const mouse = { x: null, y: null };

    function resize() {
        w = canvas.width = canvas.parentElement.offsetWidth || window.innerWidth;
        h = canvas.height = canvas.parentElement.offsetHeight || 540;
    }

    resize();
    window.addEventListener('resize', resize);
    canvas.parentElement.addEventListener('mousemove', e => {
        const r = canvas.getBoundingClientRect();
        mouse.x = e.clientX - r.left;
        mouse.y = e.clientY - r.top;
    });

    for (let i = 0; i < 45; i++) {
        pts.push({
            x: Math.random() * w,
            y: Math.random() * h,
            r: Math.random() * 2 + 0.8,
            vx: (Math.random() - 0.5) * 0.45,
            vy: (Math.random() - 0.5) * 0.45
        });
    }

    function draw() {
        ctx.clearRect(0, 0, w, h);
        pts.forEach(p => {
            p.x += p.vx;
            p.y += p.vy;
            if (p.x < 0 || p.x > w) p.vx *= -1;
            if (p.y < 0 || p.y > h) p.vy *= -1;

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(255,255,255,0.45)';
            ctx.fill();

            if (mouse.x !== null) {
                const d = Math.hypot(mouse.x - p.x, mouse.y - p.y);
                if (d < 110) {
                    ctx.beginPath();
                    ctx.moveTo(p.x, p.y);
                    ctx.lineTo(mouse.x, mouse.y);
                    ctx.strokeStyle = `rgba(217,38,78,${1 - d / 110})`;
                    ctx.lineWidth = 0.7;
                    ctx.stroke();
                }
            }
        });
        requestAnimationFrame(draw);
    }
    draw();
}

function launchConfetti() {
    const c = document.getElementById('confetti-canvas');
    if (!c) return;
    const ctx = c.getContext('2d');
    c.width = window.innerWidth;
    c.height = window.innerHeight;
    c.classList.remove('hidden');

    const colors = ['#A61C3C', '#D9264E', '#F43F5E', '#FBBF24', '#FFFFFF', '#0F172A'];
    const pcs = Array.from({ length: 110 }, () => ({
        x: Math.random() * c.width,
        y: -20 - Math.random() * 140,
        w: Math.random() * 9 + 4,
        h: Math.random() * 5 + 3,
        color: colors[Math.floor(Math.random() * colors.length)],
        vy: Math.random() * 4 + 3,
        vx: (Math.random() - 0.5) * 3,
        rot: Math.random() * 360
    }));

    let f = 0;
    function step() {
        ctx.clearRect(0, 0, c.width, c.height);
        pcs.forEach(p => {
            p.x += p.vx;
            p.y += p.vy;
            p.rot += 5;
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rot * Math.PI / 180);
            ctx.fillStyle = p.color;
            ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
            ctx.restore();
        });
        if (++f < 105) requestAnimationFrame(step);
        else c.classList.add('hidden');
    }
    step();
}

window.addEventListener('scroll', () => {
    const bar = document.getElementById('scroll-progress');
    if (!bar) return;
    const h = document.documentElement;
    bar.style.width = `${(h.scrollTop / (h.scrollHeight - h.clientHeight || 1)) * 100}%`;
});

['modal-auth-mhs', 'modal-auth-admin', 'modal-detail', 'modal-verif', 'modal-beasiswa-form', 'modal-revisi'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
        el.addEventListener('click', e => {
            if (e.target.id === id) closeModal(id);
        });
    }
});

setTimeout(hidePreloader, 2500);

window.addEventListener('load', async () => {
    try {
        if (typeof initAdminHashes === 'function') await initAdminHashes();
        await muatData();   
        if (typeof updateNavbarAuth === 'function') updateNavbarAuth();
        if (typeof renderHomePreview === 'function') renderHomePreview();
        initHeroParticles();
    } catch (err) {
        console.error('Init error:', err);
    } finally {
        setTimeout(hidePreloader, 850);
    }
});
