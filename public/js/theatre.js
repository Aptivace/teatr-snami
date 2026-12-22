const toggle = document.querySelector('.burger');
const menu = document.getElementById('menu');

function setMenu(open) {
    toggle.setAttribute('aria-expanded', String(open));
    toggle.textContent = open ? 'Закрыть' : 'Меню';
}

toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
document.addEventListener('click', event => {
    if (!toggle.contains(event.target)) setMenu(false);
});
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
        setMenu(false);
        toggle.focus();
    }
});
menu.addEventListener('focusout', event => {
    if (!menu.contains(event.relatedTarget) && event.relatedTarget !== toggle) setMenu(false);
});

if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            entry.target.classList.add('enter');
            observer.unobserve(entry.target);
        }
    });
    document.querySelectorAll('.sec h2, .card .ph, .person .ph, .gallery-item').forEach(element => {
        if (element.getBoundingClientRect().top > innerHeight) observer.observe(element);
    });
}

const theme = document.querySelector('.theme');
const root = document.documentElement;
function syncTheme(mode) {
    applyTheme(mode);
    const dark = root.dataset.theme === 'dark';
    theme.setAttribute('aria-pressed', String(dark));
    theme.title = dark ? 'Включить светлую тему' : 'Включить тёмную тему';
}
syncTheme(root.dataset.themeMode);
theme.addEventListener('click', () => {
    syncTheme(root.dataset.theme === 'dark' ? 'light' : 'dark');
    try { localStorage.setItem('snami-theme', root.dataset.theme); } catch {}
});
systemTheme.addEventListener('change', () => {
    if (root.dataset.themeMode === 'system') syncTheme('system');
});
window.addEventListener('storage', event => {
    if (event.key === 'snami-theme' || event.key === null) syncTheme(event.newValue);
});

document.querySelector('.print-show')?.addEventListener('click', () => window.print());

const stage = document.querySelector('.overture');
if (stage) {
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    let frame;
    function draw() {
        frame = null;
        const {top, height} = stage.getBoundingClientRect();
        const progress = motion.matches ? 0 : Math.min(1, Math.max(0, -top / height));
        stage.style.setProperty('--shift', progress.toFixed(4));
    }
    function schedule() {
        if (!frame) frame = requestAnimationFrame(draw);
    }
    window.addEventListener('scroll', schedule, {passive: true});
    window.addEventListener('resize', schedule);
    motion.addEventListener('change', schedule);
    draw();
}
