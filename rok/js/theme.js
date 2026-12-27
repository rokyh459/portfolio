(() => {
  const key = 'rokThemeOverride';
  let override, timer, professionalLight = true;
  try { professionalLight = localStorage.rokProfessionalTheme !== 'dark'; } catch {}
  try { override = sessionStorage.getItem(key); } catch {}

  function refresh(toggle = false) {
    const now = new Date();
    const hour = now.getHours();
    const daytime = hour >= 6 && hour < 18;
    // Identify the local period by its end, keeping each night across midnight.
    const end = new Date(now);
    end.setHours(hour < 6 ? 6 : daytime ? 18 : 30, 0, 0, 0);
    const period = String(end.getTime());
    if (override && override !== period) override = null;
    const professional = document.documentElement.classList.contains('dev');
    if (toggle && professional) {
      professionalLight = !professionalLight;
      try { localStorage.rokProfessionalTheme = professionalLight ? 'light' : 'dark'; } catch {}
    } else if (toggle) override = override ? null : period;
    try {
      if (override) sessionStorage.setItem(key, override);
      else sessionStorage.removeItem(key);
    } catch {}

    const light = professional ? professionalLight : (override ? !daytime : daytime);
    document.documentElement.classList.toggle('light', light);
    document.querySelector('#theme')?.setAttribute('aria-pressed', String(light));
    clearTimeout(timer);
    // Recheck device clock changes and wake precisely at the next boundary.
    timer = setTimeout(refresh, Math.min(60000, end - now));
  }

  function toggleTheme() {
    const root = document.documentElement;
    if (!document.startViewTransition || matchMedia('(prefers-reduced-motion: reduce)').matches) return refresh(true);
    root.dataset.fade = 'theme';
    document.startViewTransition(() => refresh(true)).finished.finally(() => delete root.dataset.fade);
  }

  document.addEventListener('portfolio-mode', () => refresh());
  refresh();
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelector('#theme')?.addEventListener('click', toggleTheme);
    refresh();
  });
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) refresh();
  });
  window.addEventListener('pageshow', () => {
    try { override = sessionStorage.getItem(key); } catch {}
    refresh();
  });
})();
