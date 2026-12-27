(() => {
  const root = document.documentElement;
  const bot = document.querySelector('#byte');
  const panel = bot?.querySelector('.speech');
  const switcher = document.querySelector('#style-switch');
  const invite = document.querySelector('#mode-invite');
  const mode = invite.querySelector('#byte-mode');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  function read(key, storage = 'sessionStorage') {
    try { return window[storage].getItem(key); } catch { return null; }
  }
  function save(key, value, storage = 'sessionStorage') {
    try { window[storage].setItem(key, value); } catch {}
  }
  function style(dev) {
    root.classList.toggle('dev', dev);
    document.dispatchEvent(new Event('portfolio-mode'));
    switcher.textContent = dev ? '☾  Switch to Chill Mode' : '</>  Switch to Professional Mode';
    invite.querySelector('p').textContent = "Hey! 👋 I’m Roky Hossain. Are you enjoying " +
      (dev ? 'Professional Mode?' : 'Chill Mode?');
    mode.textContent = dev ? 'Try Chill Mode 😎' : 'Try Professional Mode 💼';
    switcher.hidden = false;
  }

  let switching = false;
  // Changing mode always opens the home page from the top, like a first visit.
  async function choose() {
    if (switching) return;
    dismissInvite();
    switching = true;
    const dev = !root.classList.contains('dev');
    const remember = () => save('byteStyle', dev ? 'dev' : 'lake', 'localStorage');
    if (!document.body.classList.contains('index')) {
      remember();
      return openHome();
    }
    const update = () => {
      style(dev);
      remember();
      document.activeElement?.blur();
      if (location.hash) history.replaceState(history.state, '', location.pathname + location.search);
      scrollTo({top:0, behavior:'instant'});
    };
    try {
      if (reduced.matches) return update();
      if (document.startViewTransition) {
        await document.startViewTransition(update).finished;
      } else if (document.body.animate) {
        await document.body.animate([{opacity:1},{opacity:0}], {duration:320, easing:'ease-in'}).finished;
        update();
        await document.body.animate([{opacity:0},{opacity:1}], {duration:600, easing:'ease-out'}).finished;
      } else update();
    } finally {
      switching = false;
    }
  }

  async function openHome() {
    if (!reduced.matches) {
      // The head script on the home page reads this to finish the fade.
      save('modeArrive', 'yes');
      if ('CSSViewTransitionRule' in window) {
        const rule = document.createElement('style');
        rule.className = 'mode-fade';
        rule.textContent = '@view-transition{navigation:auto}';
        document.head.append(rule);
      } else if (document.body.animate) {
        await document.body.animate([{opacity:1},{opacity:0}], {duration:320, easing:'ease-in', fill:'forwards'}).finished;
      }
    }
    location.href = new URL('./', document.baseURI);
  }
  // Only the mode change itself fades between pages, not the navigation after it.
  const endFade = () => document.querySelectorAll('style.mode-fade').forEach(rule => rule.remove());
  window.addEventListener('pageshow', event => {
    setTimeout(endFade, 1500);
    if (!event.persisted) return;
    endFade();
    // Going back restores this page as it was left, partway through the switch.
    switching = false;
    for (const animation of document.body.getAnimations?.() ?? []) animation.cancel();
  });
  switcher.onclick = mode.onclick = choose;
  invite.querySelector('.hide-byte').onclick = invite.querySelector('.keep-mode').onclick = dismissInvite;
  window.addEventListener('storage', e => {
    if (e.key === 'byteStyle') style(e.newValue === 'dev');
  });

  // A cache-bypassing reload starts a fresh invitation in this browser.
  const navigation = performance.getEntriesByType('navigation')[0];
  const hardReload = navigation?.type === 'reload' && invite.hasAttribute('data-bypass-cache');
  const inviteDelay = 30000;
  let inviteTimer, nextInvite;
  let invited = false;
  if (hardReload) {
    save('modeInviteSeen', 'no', 'localStorage');
    save('inviteRemaining', inviteDelay);
  }
  function dismissInvite() {
    invite.hidden = true;
  }
  function startInvite() {
    if (document.hidden || nextInvite != null || invited || read('modeInviteSeen','localStorage') === 'yes') return;
    const delay = Number(read('inviteRemaining')) || inviteDelay;
    nextInvite = performance.now() + delay;
    inviteTimer = setTimeout(showInvite, delay);
  }
  function showInvite() {
    if (document.hidden || read('modeInviteSeen','localStorage') === 'yes') return;
    if ((panel && !panel.hidden) || document.querySelector('dialog[open],nav.open') ||
        document.activeElement?.closest('form')) {
      inviteTimer = setTimeout(showInvite, 1000);
      return;
    }
    nextInvite = null;
    invited = true;
    save('modeInviteSeen', 'yes', 'localStorage');
    save('inviteRemaining', inviteDelay);
    invite.hidden = false;
  }

  function pause() {
    if (nextInvite != null) {
      save('inviteRemaining', Math.max(1, nextInvite - performance.now()));
      nextInvite = null;
      clearTimeout(inviteTimer);
      dismissInvite();
    }
  }

  function restore() {
    const preference = read('byteStyle','localStorage');
    style(preference ? preference === 'dev' : root.classList.contains('dev'));
    startInvite();
  }
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') dismissInvite();
  });
  document.addEventListener('visibilitychange', () => document.hidden ? pause() : startInvite());
  window.addEventListener('pagehide', () => { pause(); dismissInvite(); });
  window.addEventListener('pageshow', restore);
  restore();

  if (bot) initChat();

  function initChat() {
    const launcher = bot.querySelector('.byte-launch');
    const form = bot.querySelector('form');
    const log = bot.querySelector('#byte-log');
    const input = form.elements.message;
    const suggestions = bot.querySelectorAll('.choices button');

    function greet() {
      const hour = new Date().getHours();
      const time = hour < 12 ? 'morning' : hour < 17 ? 'afternoon' : 'evening';
      const greeting = 'Good ' + time + '! 👋';
      for (const label of bot.querySelectorAll('.byte-salutation')) {
        if (label.textContent !== greeting) label.textContent = greeting;
      }
    }
    function openChat(open) {
      if (open) dismissInvite();
      greet();
      bot.hidden = false;
      panel.hidden = !open;
      launcher.setAttribute('aria-expanded', String(open));
      save('byteSeen', 'yes');
      log.scrollTop = log.scrollHeight;
    }
    launcher.onclick = () => {
      openChat(panel.hidden);
      if (!panel.hidden) input.focus();
    };
    bot.querySelector('.hide-byte').onclick = () => {
      openChat(false);
      launcher.focus({preventScroll:true});
    };
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && !bot.hidden && !panel.hidden && !document.querySelector('dialog[open]')) openChat(false);
    });

    function bubble(text, type) {
      const node = document.createElement('div');
      node.className = type;
      node.textContent = text;
      log.append(node);
      while (log.childElementCount > 25) log.firstElementChild.remove();
      log.scrollTop = log.scrollHeight;
      return node;
    }
    async function ask(message) {
      if (!message || form.matches('[aria-busy=true]')) return;
      form.setAttribute('aria-busy','true');
      for (const button of [...suggestions,form.querySelector('button')]) button.disabled = true;
      bubble(message, 'visitor');
      const pending = bubble('Byte is typing…', 'pending');
      const controller = new AbortController();
      const timeout = setTimeout(() => controller.abort(), 40000);
      try {
        const response = await fetch(form.action, {
          method:'POST', signal:controller.signal,
          headers:{'Content-Type':'application/json','X-Byte-Chat':'1'},
          body:JSON.stringify({message})
        });
        const data = await response.json();
        if (typeof data.reply !== 'string') throw new Error();
        pending.textContent = data.reply;
        pending.className = data.source === 'ai' ? 'ai-reply' : data.source === 'guide' ? 'guide' : 'reply';
      } catch {
        pending.className = 'reply';
        pending.textContent = 'I couldn’t connect. Please try again or use Request a quote.';
      } finally {
        clearTimeout(timeout);
        log.scrollTop = log.scrollHeight;
        form.removeAttribute('aria-busy');
        for (const button of [...suggestions,form.querySelector('button')]) button.disabled = false;
      }
    }
    form.onsubmit = event => {
      event.preventDefault();
      if (form.hasAttribute('aria-busy')) return;
      ask(input.value.trim());
      input.value = '';
    };
    for (const button of suggestions) button.onclick = () => ask(button.textContent);

    // The right-hand chat launcher still appears after ten visible seconds.
    let timer, started;
    let elapsed = Number(read('byteElapsed')) || 0;
    function pause() {
      clearTimeout(timer);
      if (started == null || !bot.hidden) return;
      elapsed += performance.now() - started;
      started = null;
      save('byteElapsed', elapsed);
    }
    function schedule() {

      clearTimeout(timer);
      if (document.hidden || !bot.hidden) return;
      if (read('byteSeen')) return openChat(false);
      started ??= performance.now();
      const remaining = 10000 - elapsed - (performance.now() - started);
      if (remaining > 0) timer = setTimeout(schedule, Math.ceil(remaining));
      else if (document.querySelector('dialog[open],nav.open') || document.activeElement?.closest('form')) {
        timer = setTimeout(schedule, 1000);
      } else openChat(false);
    }
    function restore() {
      elapsed = Number(read('byteElapsed')) || elapsed;
      schedule();
    }
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) return pause();
      greet();
      schedule();
    });
    setInterval(() => {
      if (!document.hidden && !bot.hidden && panel.hidden) greet();
    }, 60000);
    window.addEventListener('pagehide', pause);
    window.addEventListener('pageshow', restore);
    restore();
  }
})();
