/* ENAGOL — Main JavaScript */

/* ── Header scroll behaviour ── */
const header = document.getElementById('header');
const onScroll = () => {
  header.classList.toggle('scrolled', window.scrollY > 40);
};
window.addEventListener('scroll', onScroll, { passive: true });

/* ── Mobile menu ── */
const hamburger = document.querySelector('.hamburger');
const mobileMenu = document.querySelector('.mobile-menu');

hamburger?.addEventListener('click', () => {
  hamburger.classList.toggle('active');
  mobileMenu.classList.toggle('open');
  document.body.style.overflow = mobileMenu.classList.contains('open') ? 'hidden' : '';
});

mobileMenu?.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    hamburger.classList.remove('active');
    mobileMenu.classList.remove('open');
    document.body.style.overflow = '';
  });
});

/* ── Scroll reveal ── */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

/* ── Counter animation ── */
const animateCounter = (el) => {
  const target = parseFloat(el.dataset.target);
  const duration = 2000;
  const step = 16;
  const increment = target / (duration / step);
  let current = 0;
  const isFloat = String(target).includes('.');
  const suffix = el.dataset.suffix || '';
  const prefix = el.dataset.prefix || '';

  const timer = setInterval(() => {
    current += increment;
    if (current >= target) {
      current = target;
      clearInterval(timer);
    }
    el.textContent = prefix + (isFloat ? current.toFixed(1) : Math.floor(current)) + suffix;
  }, step);
};

const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting && !entry.target.dataset.counted) {
      entry.target.dataset.counted = 'true';
      animateCounter(entry.target);
      counterObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });

document.querySelectorAll('[data-target]').forEach(el => counterObserver.observe(el));

/* ── Hero animated lines ── */
(function spawnLines() {
  const container = document.querySelector('.hero-particles');
  if (!container) return;

  const spawn = () => {
    const line = document.createElement('div');
    line.className = 'hero-line';
    const left = Math.random() * 100;
    const height = 80 + Math.random() * 120;
    const delay = Math.random() * 2;
    const duration = 6 + Math.random() * 6;
    line.style.cssText = `left:${left}%;height:${height}px;animation-delay:${delay}s;animation-duration:${duration}s;top:${Math.random() * 50}%`;
    container.appendChild(line);
    setTimeout(() => line.remove(), (delay + duration) * 1000 + 500);
  };

  for (let i = 0; i < 8; i++) spawn();
  setInterval(spawn, 1400);
})();

/* ── Smooth scroll for anchor links ── */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (!target) return;
    e.preventDefault();
    const offset = header ? header.offsetHeight : 0;
    window.scrollTo({ top: target.offsetTop - offset, behavior: 'smooth' });
  });
});

/* ── Contact form ── */
const contactForm = document.getElementById('contactForm');
contactForm?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn    = contactForm.querySelector('.form-submit');
  const msgEl  = contactForm.querySelector('.form-msg');
  const orig   = btn.textContent;

  btn.disabled = true;
  btn.textContent = 'A enviar...';
  msgEl.className = 'form-msg';

  try {
    const res  = await fetch('api/contact.php', {
      method: 'POST',
      body: new FormData(contactForm),
    });
    const data = await res.json();

    if (data.success) {
      msgEl.className = 'form-msg success';
      msgEl.textContent = data.message || 'Mensagem enviada com sucesso. Entraremos em contacto brevemente.';
      contactForm.reset();
    } else {
      msgEl.className = 'form-msg error';
      msgEl.textContent = data.message || 'Erro ao enviar. Tente novamente.';
    }
  } catch {
    msgEl.className = 'form-msg error';
    msgEl.textContent = 'Erro de ligação. Tente novamente.';
  } finally {
    btn.disabled = false;
    btn.textContent = orig;
    msgEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
});

/* ── Donut chart draw ── */
const drawDonut = () => {
  const svg = document.querySelector('.donut-chart');
  if (!svg) return;

  const size = 240, cx = 120, cy = 120, r = 96, stroke = 20;
  const circ = 2 * Math.PI * r;
  const pct  = 72;
  const dash = (pct / 100) * circ;

  svg.setAttribute('viewBox', `0 0 ${size} ${size}`);
  svg.innerHTML = `
    <circle cx="${cx}" cy="${cy}" r="${r}" fill="none" stroke="rgba(0,0,0,0.06)" stroke-width="${stroke}"/>
    <circle cx="${cx}" cy="${cy}" r="${r}" fill="none"
      stroke="url(#dg)" stroke-width="${stroke}"
      stroke-linecap="round"
      stroke-dasharray="${dash} ${circ - dash}"
      stroke-dashoffset="0"/>
    <defs>
      <linearGradient id="dg" x1="0%" y1="0%" x2="100%" y2="0%">
        <stop offset="0%"   stop-color="#C0392B"/>
        <stop offset="100%" stop-color="#9B1C1C"/>
      </linearGradient>
    </defs>
  `;
};

drawDonut();

/* ── Cookie banner ── */
const cookieBanner = document.getElementById('cookie-banner');
const cookieKey = 'enagol_cookies_accepted';

if (!localStorage.getItem(cookieKey) && cookieBanner) {
  setTimeout(() => { cookieBanner.style.display = 'block'; }, 2000);
}

document.querySelector('.cookie-btn.accept')?.addEventListener('click', () => {
  localStorage.setItem(cookieKey, '1');
  cookieBanner.style.display = 'none';
});

document.querySelector('.cookie-btn.reject')?.addEventListener('click', () => {
  localStorage.setItem(cookieKey, '0');
  cookieBanner.style.display = 'none';
});
