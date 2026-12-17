(() => {
  const root = document.documentElement;
  const bot = document.querySelector('#byte');
  const switcher = document.querySelector('#style-switch');
  const greeting = document.querySelector('#greeting');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  function read(key, storage = 'localStorage') {
    try { return window[storage].getItem(key); } catch { return null; }
  }
  function save(key, value, storage = 'localStorage') {
    try { window[storage].setItem(key, value); } catch {}
  }
  let timer, started, done = false;
  let elapsed = Number(read('byteElapsed','sessionStorage')) || 0;

  function style(dev) {
    root.classList.toggle('dev', dev);
    document.dispatchEvent(new Event('portfolio-mode'));
    switcher.textContent = dev ? '☾  Switch to Chill Mode' : '</>  Switch to Serious Mode';
    switcher.hidden = false;
  }
  function finish() {
    done = true;
    clearTimeout(timer);
    save('byteDone','yes');
  }
  function dismiss() {
    finish();
    bot.hidden = true;
  }
  function choose(dev) {
    finish();
    save('byteStyle', dev ? 'dev' : 'lake');
    if (root.classList.contains('dev') === dev) return;
    if (!reduced.matches && document.startViewTransition) {
      document.startViewTransition(() => style(dev));
    } else {
      style(dev);
      if (!reduced.matches) {
        root.classList.add('mode-fade');
        setTimeout(() => root.classList.remove('mode-fade'), 460);
      }
    }
  }
  function answer(dev) {
    bot.querySelector('.choices').hidden = true;
    bot.classList.add('answered');
    greeting.textContent = dev
      ? "Switching to professional mode! 💼 Let's keep things classy. You can always switch back to Chill Mode whenever you want!"
      : "Awesome! Glad you like it! 😎 Chill mode stays on. I've got some cool things here for you to explore!";
    choose(dev);
    setTimeout(() => bot.hidden = true, 9500);
  }
  switcher.onclick = () => {
    bot.hidden = true;
    choose(!root.classList.contains('dev'));
  };
  bot.querySelector('.hide-byte').onclick = dismiss;
  bot.querySelector('#keep-view').onclick = () => answer(false);
  bot.querySelector('#try-dev').onclick = () => answer(true);
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && !bot.hidden && !document.querySelector('dialog[open]')) dismiss();
  });

  // Carry only visible time across page navigations in this tab.
  function pause() {
    clearTimeout(timer);
    if (started == null || done) return;
    elapsed += performance.now() - started;
    started = null;
    save('byteElapsed', elapsed, 'sessionStorage');
  }
  function schedule() {
    clearTimeout(timer);
    if (done || document.hidden || !bot.hidden) return;
    started ??= performance.now();
    const remaining = 60000 - elapsed - (performance.now() - started);
    if (remaining > 0) {
      timer = setTimeout(schedule, Math.ceil(remaining));
      return;
    }
    if (document.querySelector('dialog[open],nav.open') || document.activeElement?.closest('form')) {
      timer = setTimeout(schedule, 1200);
      return;
    }
    bot.hidden = false;
    greeting.textContent = "Hey bro! 👋 I'm Roky Hossain. How are you liking this chill mode of my website? 😎";
  }
  function restore() {
    const preference = read('byteStyle');
    if (preference) style(preference === 'dev');
    if (preference || read('byteDone')) {
      done = true;
      clearTimeout(timer);
      bot.hidden = true;
    } else {
      elapsed = Number(read('byteElapsed','sessionStorage')) || elapsed;
      schedule();
    }
  }
  document.addEventListener('visibilitychange', () => document.hidden ? pause() : schedule());
  window.addEventListener('pagehide', pause);
  window.addEventListener('pageshow', restore);
  window.addEventListener('storage', e => {
    if (e.key === 'byteStyle' || e.key === 'byteDone') restore();
  });
  style(root.classList.contains('dev'));
  restore();
})();