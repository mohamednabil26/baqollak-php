const KEY = 'bk_theme';
const darkQuery = matchMedia('(prefers-color-scheme: dark)');

export function currentTheme() {
  try { return localStorage.getItem(KEY) || 'auto'; } catch { return 'auto'; }
}

export function applyTheme() {
  const pref = currentTheme();
  const dark = pref === 'dark' || (pref === 'auto' && darkQuery.matches);
  document.documentElement.dataset.theme = dark ? 'dark' : 'light';
  document.querySelector('meta[name=theme-color]')?.setAttribute('content', dark ? '#14101F' : '#FFF6E9');
}

export function setTheme(value) {
  try { localStorage.setItem(KEY, value); } catch { }
  applyTheme();
}

export function watchSystemTheme() {
  darkQuery.addEventListener('change', applyTheme);
}
