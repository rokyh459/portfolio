(() => {
  const root = document.documentElement;
  const panel = document.querySelector('#byte-panel');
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
    answerInvite();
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
  invite.querySelector('.hide-byte').onclick = invite.querySelector('.keep-mode').onclick = answerInvite;
  window.addEventListener('storage', e => {
    if (e.key === 'byteStyle') style(e.newValue === 'dev');
  });

  // Ask about the mode after 30 seconds, then wait 30 seconds longer after every answer: 60, 90, 120…
  // The countdown follows the visitor between pages. A new visit or a hard reload starts it again.
  const navigation = performance.getEntriesByType('navigation')[0];
  const hardReload = navigation?.type === 'reload' && invite.hasAttribute('data-bypass-cache');
  const inviteStep = 30000;
  let inviteTimer, nextInvite = null, answers = 0;
  const inviteDelay = () => inviteStep * (answers + 1);
  if (hardReload) {
    save('inviteAnswers', 0);
    save('inviteRemaining', inviteStep);
  }
  function waitForInvite() {
    invite.hidden = true;
    clearTimeout(inviteTimer);
    nextInvite = null;
    save('inviteRemaining', inviteDelay());
    startInvite();
  }
  // Choosing a mode anywhere, keeping the current one or closing the card all count as an answer.
  function answerInvite() {
    save('inviteAnswers', ++answers);
    waitForInvite();
  }
  function startInvite() {
    if (document.hidden || nextInvite != null || !invite.hidden) return;
    const delay = Number(read('inviteRemaining')) || inviteDelay();
    nextInvite = performance.now() + delay;
    inviteTimer = setTimeout(showInvite, delay);
  }
  function showInvite() {
    if (document.hidden) return;
    if ((panel && !panel.hidden) || document.querySelector('dialog[open],nav.open') ||
        document.activeElement?.closest('form')) {
      inviteTimer = setTimeout(showInvite, 1000);
      return;
    }
    nextInvite = null;
    // Leaving without an answer brings the question back shortly on the next page.
    save('inviteRemaining', 1500);
    invite.hidden = false;
  }

  function pause() {
    if (nextInvite == null) return;
    save('inviteRemaining', Math.max(1500, nextInvite - performance.now()));
    nextInvite = null;
    clearTimeout(inviteTimer);
  }

  function restore() {
    const preference = read('byteStyle','localStorage');
    style(preference ? preference === 'dev' : root.classList.contains('dev'));
    answers = Number(read('inviteAnswers')) || answers;
    startInvite();
  }
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && !invite.hidden) answerInvite();
  });
  document.addEventListener('visibilitychange', () => document.hidden ? pause() : startInvite());
  window.addEventListener('pagehide', () => { pause(); invite.hidden = true; });
  window.addEventListener('pageshow', restore);
  restore();

  // Opening the chat puts the question away for now.
  document.addEventListener('byte-open', () => { if (!invite.hidden) waitForInvite(); });
})();
