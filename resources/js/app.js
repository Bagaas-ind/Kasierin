const sidebar = document.getElementById('sidebar');
const menuToggle = document.getElementById('menuToggle');
menuToggle?.addEventListener('click', () => sidebar?.classList.toggle('open'));

document.querySelectorAll('.nav-item').forEach((item) => {
    item.addEventListener('click', () => sidebar?.classList.remove('open'));
});

const dateLabel = document.getElementById('todayLabel');
if (dateLabel) {
    dateLabel.textContent = new Intl.DateTimeFormat('id-ID', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
    }).format(new Date());
}

const THEME_KEY = 'kasierin-theme';
const applyTheme = (theme) => {
    const dark = theme === 'dark';
    document.body.classList.toggle('dark', dark);
    document.documentElement.dataset.theme = dark ? 'dark' : 'light';
    const icon = document.querySelector('#themeToggle i');
    if (icon) icon.className = dark ? 'bi bi-sun' : 'bi bi-moon';
};
let savedTheme = 'light';
try { savedTheme = localStorage.getItem(THEME_KEY) || 'light'; } catch (error) {}
applyTheme(savedTheme);

document.getElementById('themeToggle')?.addEventListener('click', () => {
    const next = document.body.classList.contains('dark') ? 'light' : 'dark';
    try { localStorage.setItem(THEME_KEY, next); } catch (error) {}
    applyTheme(next);
});
