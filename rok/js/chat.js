(() => {
  const bot = document.querySelector('#byte');
  if (!bot) return;
  const find = selector => bot.querySelector(selector);
  const panel = find('.speech'), launcher = find('.byte-launch'), form = find('form');
  const log = find('#byte-log'), greeting = find('#greeting'), latest = find('#byte-latest');
  const input = form.elements.message, count = find('#byte-count'), send = find('#byte-send');
  const status = find('#byte-status'), idle = status.textContent;
  const fresh = find('#byte-new'), size = find('#byte-size');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  function read(key) {
    try { return sessionStorage.getItem(key); } catch { return null; }
  }
  function save(key, value) {
    try { value == null ? sessionStorage.removeItem(key) : sessionStorage.setItem(key, value); } catch {}
  }
  function load(key, fallback) {
    try { return JSON.parse(read(key)) ?? fallback; } catch { return fallback; }
  }
  function el(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text != null) node.textContent = text;
    return node;
  }
  function svg(path, box = '0 0 24 24') {
    const node = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    node.setAttribute('viewBox', box);
    node.setAttribute('aria-hidden', 'true');
    const line = document.createElementNS(node.namespaceURI, 'path');
    line.setAttribute('d', path);
    line.setAttribute('fill-rule', 'evenodd');
    node.append(line);
    return node;
  }

  /* Opening and closing */
  function greet() {
    const hour = new Date().getHours();
    const text = 'Good ' + (hour < 12 ? 'morning' : hour < 17 ? 'afternoon' : 'evening') + '! 👋';
    for (const label of bot.querySelectorAll('.byte-salutation')) {
      if (label.textContent !== text) label.textContent = text;
    }
  }
  function openChat(open) {
    if (open) document.dispatchEvent(new Event('byte-open'));
    greet();
    bot.hidden = false;
    panel.hidden = !open;
    launcher.setAttribute('aria-expanded', String(open));
    save('byteSeen', 'yes');
    if (!open) return;
    launcher.setAttribute('aria-label', 'Chat with Byte');
    grow();
    // A new chat starts at its greeting, a running one at its last message.
    log.scrollTop = turns.length ? log.scrollHeight : 0;
    if (launcher.classList.contains('unread')) follow([...log.querySelectorAll('.turn')].at(-1));
    launcher.classList.remove('unread');
    checkLatest();
  }
  function closeChat() {
    openChat(false);
    launcher.focus({preventScroll:true});
  }
  launcher.onclick = () => { openChat(true); input.focus({preventScroll:true}); };
  find('#byte-close').onclick = closeChat;
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && !panel.hidden && !document.querySelector('dialog[open]')) closeChat();
  });
  function resize(wide) {
    bot.classList.toggle('wide', wide);
    size.setAttribute('aria-pressed', String(wide));
    save('byteWide', wide ? 'yes' : null);
  }
  size.onclick = () => resize(!bot.classList.contains('wide'));
  resize(read('byteWide') === 'yes');
  // Keep the composer above the on-screen keyboard on phones.
  function fit() {
    bot.style.setProperty('--view-height', visualViewport.height + 'px');
    bot.style.setProperty('--view-top', visualViewport.offsetTop + 'px');
  }
  if (window.visualViewport) {
    visualViewport.addEventListener('resize', fit);
    visualViewport.addEventListener('scroll', fit);
    fit();
  }

  /* Drawing messages. Text is always set as text, never as HTML. */
  function inline(node, text, words) {
    text.split(/\*\*(.+?)\*\*/).forEach((part, index) => {
      const target = index % 2 ? node.appendChild(el('strong')) : node;
      for (const piece of part.replaceAll('**', '').split(/(\s+)/)) {
        if (!words || !piece.trim()) { target.append(piece); continue; }
        const word = el('span', 'word', piece);
        word.style.setProperty('--i', words.count++);
        target.append(word);
      }
    });
  }
  function write(node, text, words) {
    let block = null;
    for (const line of text.split('\n')) {
      const item = line.match(/^\s*(?:([-*•])|\d+[.)])\s+(.+)/);
      if (!line.trim()) { if (block?.tagName === 'P') block = null; continue; }
      const tag = item ? (item[1] ? 'UL' : 'OL') : 'P';
      if (block?.tagName !== tag) block = node.appendChild(el(tag));
      else if (tag === 'P') block.append(el('br'));
      inline(item ? block.appendChild(el('li')) : block, item ? item[2] : line, words);
    }
  }
  function whatsapp(link) {
    if (!/^https:\/\/wa\.me\//.test(link || '')) return '';
    const button = find('#byte-whatsapp').content.firstElementChild.cloneNode(true);
    button.href = link;
    return button;
  }
  function cards(projects) {
    const list = el('div', 'byte-cards');
    for (const project of projects) {
      if (!/^projects\/[a-z0-9-]+$/.test(project.url)) continue;
      const card = el('a');
      card.href = project.url;
      card.style.setProperty('--hue', project.accent);
      const emblem = el('span', 'emblem');
      emblem.append(svg(project.shape, '0 0 200 200'));
      const text = el('div');
      text.append(el('strong', '', project.title), el('small', '', project.type));
      card.append(emblem, text);
      list.append(card);
    }
    return list.childElementCount ? list : '';
  }
  function tools(turn) {
    const row = el('div', 'turn-tools');
    if (turn.source === 'ai') row.append(el('span', '', 'AI answer'));
    if (turn.source === 'guide') row.append(el('span', '', 'Saved answer'));
    if (turn.source !== 'error' && navigator.clipboard) {
      const copy = el('button');
      copy.type = 'button';
      copy.append(svg('M9 9h11v11H9ZM5 15H4V4h11v1'), 'Copy');
      copy.onclick = async () => {
        let done = 'Copied';
        try { await navigator.clipboard.writeText(turn.text.replaceAll('**', '')); } catch { done = 'Couldn’t copy'; }
        copy.lastChild.textContent = done;
        setTimeout(() => copy.lastChild.textContent = 'Copy', 1800);
      };
      row.append(copy);
    }
    if (turn.retry) {
      const again = el('button');
      again.type = 'button';
      again.append(svg('M20 11a8 8 0 1 0-2 6M20 4v7h-7'), 'Try again');
      again.onclick = () => {
        again.closest('.turn').remove();
        ask(turn.retry, true);
      };
      row.append(again);
    }
    return row;
  }
  function draw(turn, isNew = false) {
    greeting.hidden = true;
    fresh.hidden = false;
    find('.byte-next')?.remove();
    const node = el('div', 'turn ' + (turn.who === 'visitor' ? 'visitor' : 'byte') + (isNew ? ' fresh' : ''));
    if (turn.who === 'visitor') node.textContent = turn.text;
    else {
      if (turn.source === 'error') node.classList.add('error');
      const answer = el('div', 'answer');
      write(answer, turn.text, isNew && !reduced.matches ? {count:0} : null);
      node.append(answer);
      if (turn.projects?.length) node.append(cards(turn.projects));
      if (turn.brief) node.append(briefCard(turn.brief));
      else if (turn.whatsapp) node.append(whatsapp(turn.whatsapp));
      if (turn.source !== 'brief') node.append(tools(turn));
    }
    log.append(node);
    if (turn.next?.length) offer(turn.next);
    while (log.querySelectorAll('.turn').length > 40) log.querySelector('.turn').remove();
    return node;
  }
  function offer(choices) {
    const row = el('div', 'byte-next');
    for (const choice of choices) {
      const button = el('button', choice === cancelBrief ? 'quiet' : '', choice);
      button.type = 'button';
      button.onclick = () => submit(choice);
      row.append(button);
    }
    log.append(row);
  }
  /* Keep the question in view above a long answer instead of jumping past both. */
  function follow(node) {
    const above = node.previousElementSibling?.matches('.visitor') ? node.previousElementSibling : node;
    log.scrollTo({
      top: Math.min(log.scrollHeight - log.clientHeight, above.offsetTop - 14),
      behavior: reduced.matches ? 'instant' : 'smooth'
    });
  }
  function checkLatest() {
    latest.hidden = panel.hidden || log.scrollHeight - log.clientHeight - log.scrollTop < 90;
  }
  log.addEventListener('scroll', checkLatest, {passive:true});
  latest.onclick = () => {
    log.scrollTo({top:log.scrollHeight, behavior:reduced.matches ? 'instant' : 'smooth'});
    log.focus({preventScroll:true});
  };

  /* The conversation stays on screen while the visitor moves between pages. */
  let turns = load('byteChat', []);
  function add(turn) {
    turns = [...turns, turn].slice(-40);
    save('byteChat', JSON.stringify(turns));
    const node = draw(turn, true);
    follow(node);
    checkLatest();
    return node;
  }

  /* Asking the server */
  let request = null;
  function busy(on) {
    bot.toggleAttribute('data-busy', on);
    form.setAttribute('aria-busy', String(on));
    status.textContent = on ? 'Thinking…' : idle;
    send.setAttribute('aria-label', on ? 'Stop answering' : 'Send message');
  }
  function post(body, signal) {
    return fetch(form.action, {
      method:'POST', signal,
      headers:{'Content-Type':'application/json','X-Byte-Chat':'1'},
      body:JSON.stringify(body)
    });
  }
  async function ask(message, again = false) {
    if (request) return;
    const controller = request = new AbortController();
    if (!again) add({who:'visitor', text:message});
    busy(true);
    const pending = el('div', 'turn byte fresh');
    const dots = el('div', 'answer');
    dots.append(el('span', 'hint', 'Byte is typing'), el('div', 'dots'));
    for (let i = 0; i < 3; i++) dots.lastChild.appendChild(el('i')).style.setProperty('--i', i);
    pending.append(dots);
    log.append(pending);
    follow(pending);
    let late = false;
    const timeout = setTimeout(() => { late = true; controller.abort(); }, 40000);
    let turn;
    try {
      const data = await (await post({message, page:bot.dataset.page}, controller.signal)).json();
      if (typeof data.reply !== 'string') throw new Error();
      turn = {who:'byte', text:data.reply, source:data.source, whatsapp:data.whatsapp, projects:data.projects, next:data.next};
      if (data.source === 'error') turn.retry = message;
    } catch {
      const stopped = controller.signal.aborted && !late;
      turn = {
        who:'byte', source:'error', retry:message,
        text:stopped ? 'Stopped.' : 'The answer didn’t arrive. Check your connection and try again.'
      };
    } finally {
      clearTimeout(timeout);
    }
    pending.remove();
    // Starting a new chat drops the answer to the old one.
    if (request !== controller) return;
    request = null;
    busy(false);
    if (turn.source === 'error') follow(draw(turn, true));
    else add(turn);
    checkLatest();
    if (panel.hidden) {
      launcher.classList.add('unread');
      launcher.setAttribute('aria-label', 'Chat with Byte, new answer');
    }
  }

  /* Plan my project: four questions answered here, without the AI. */
  const cancelBrief = 'Cancel the brief';
  const steps = [
    {key:'type', label:'Project', ask:'Let’s write a short brief for Roky. What are you planning to build?',
      choices:['Website','Web app or SaaS','Online store','API or integration','Improve an existing app']},
    {key:'details', label:'What it should do', ask:'What should it do, and who will use it? A sentence or two is enough.', choices:[]},
    {key:'time', label:'Launch', ask:'When would you like to launch?', choices:['As soon as possible','In 1 to 3 months','No fixed date']},
    {key:'budget', label:'Budget', ask:'Do you have a budget in mind? Type an amount, or skip this for now.', choices:['Not decided yet']}
  ];
  // Each choice matched to a project type on the quote form.
  const services = {
    'Website':'Full Stack Web Development', 'Web app or SaaS':'Custom Web Applications', 'Online store':'E-commerce Development',
    'API or integration':'API Development & Integration', 'Improve an existing app':'Maintenance & Optimization'
  };
  let brief = load('byteBrief', null);
  const step = () => brief && steps.find(item => !(item.key in brief));
  function keepBrief(value) {
    brief = value;
    save('byteBrief', value && JSON.stringify(value));
  }
  function askStep() {
    const current = step();
    if (current) return add({who:'byte', source:'brief', text:current.ask, next:[...current.choices, cancelBrief]});
    save('byteQuote', JSON.stringify(brief));
    add({who:'byte', source:'brief', brief, text:'Here is your brief. Nothing is sent until you send it yourself.', next:['How does pricing work?','Which projects has Roky built?']});
    keepBrief(null);
  }
  function answerStep(text) {
    add({who:'visitor', text});
    if (text === cancelBrief) {
      keepBrief(null);
      return add({who:'byte', source:'brief', text:'Okay, I’ve cancelled the brief. What else would you like to know?', next:['Which projects has Roky built?','How does pricing work?']});
    }
    keepBrief({...brief, [step().key]:text});
    askStep();
  }
  function briefCard(answers) {
    const card = el('div', 'brief-card'), list = el('dl');
    for (const {key, label} of steps) {
      const row = el('div');
      row.append(el('dt', '', label), el('dd', '', answers[key]));
      list.append(row);
    }
    card.append(list);
    if (bot.dataset.whatsapp) {
      const text = 'Hi Roky, I planned a project with Byte on your website.\n\n' + steps.map(({key, label}) => label + ': ' + answers[key]).join('\n');
      card.append(whatsapp(bot.dataset.whatsapp + '?text=' + encodeURIComponent(text)));
    }
    const link = el('a', 'brief-form', 'Continue in the quote form');
    link.href = 'start-project';
    link.onclick = () => save('byteQuote', JSON.stringify(answers));
    card.append(link);
    return card;
  }
  // Fill the quote form's empty fields from the brief. The visitor still reviews and sends it.
  if (bot.dataset.page === 'start-project') {
    const quote = load('byteQuote', null);
    const fields = document.querySelector('.contact-grid form')?.elements;
    if (quote && fields) {
      const values = {Service:services[quote.type] || 'Other', Timeline:quote.time, Budget:quote.budget,
        Details:services[quote.type] ? quote.details : quote.type + '\n' + quote.details};
      for (const [name, value] of Object.entries(values)) {
        const field = fields[name];
        if (field && !field.value) field.value = field.maxLength > 0 ? value.slice(0, field.maxLength) : value;
      }
      save('byteQuote', null);
    }
  }

  /* Composer */
  function submit(text) {
    if (!text || request) return;
    step() ? answerStep(text) : ask(text);
  }
  function grow() {
    input.style.height = 'auto';
    input.style.height = input.scrollHeight + 'px';
    const left = input.maxLength - input.value.length;
    count.hidden = left > 100;
    count.textContent = left;
  }
  input.addEventListener('input', grow);
  input.addEventListener('keydown', e => {
    if (e.key !== 'Enter' || e.shiftKey || e.isComposing) return;
    e.preventDefault();
    if (!request) form.requestSubmit();
  });
  // While Byte is answering, the send button stops it.
  send.onclick = e => {
    if (!request) return;
    e.preventDefault();
    request.abort();
  };
  form.onsubmit = e => {
    e.preventDefault();
    const text = input.value.trim();
    if (!text || request) return;
    input.value = '';
    grow();
    submit(text);
  };
  for (const button of bot.querySelectorAll('[data-ask]')) button.onclick = () => submit(button.textContent);
  find('[data-brief]').onclick = e => { add({who:'visitor', text:e.currentTarget.textContent}); keepBrief({}); askStep(); input.focus({preventScroll:true}); };
  fresh.onclick = () => {
    const running = request;
    request = null;
    running?.abort();
    busy(false);
    turns = [];
    save('byteChat', null);
    save('byteQuote', null);
    keepBrief(null);
    for (const node of log.querySelectorAll('.turn,.byte-next')) node.remove();
    greeting.hidden = false;
    fresh.hidden = true;
    log.scrollTop = 0;
    checkLatest();
    input.focus({preventScroll:true});
    post({reset:true}).catch(() => {});
  };
  for (const turn of turns) draw(turn);

  /* The launcher appears after ten visible seconds. */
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
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) return pause();
    greet();
    schedule();
  });
  setInterval(() => {
    if (!document.hidden && !bot.hidden && panel.hidden) greet();
  }, 60000);
  window.addEventListener('pagehide', pause);
  window.addEventListener('pageshow', () => {
    elapsed = Number(read('byteElapsed')) || elapsed;
    schedule();
  });
  schedule();
})();
