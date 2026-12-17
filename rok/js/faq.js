(() => {
  const search = document.querySelector('#lookup');
  if (!search) return;
  const items = [...document.querySelectorAll('.answers details')];
  const topics = [...document.querySelectorAll('#topics button')];
  const empty = document.querySelector('#empty');
  const tools = document.querySelector('#faq-tools');
  const expand = tools.querySelector('button');
  let active = topics[0];
  let visible = items;

  function sync() {
    expand.textContent = visible.every(item => item.open) ? 'Collapse all' : 'Expand all';
  }
  function filter() {
    const query = search.value.toLowerCase().trim();
    topics.forEach(topic => topic.setAttribute('aria-pressed', topic === active));
    visible = items.filter(item => {
      const match = !active.dataset.filter || item.dataset.topic === active.dataset.filter;
      item.hidden = !match || !item.textContent.toLowerCase().includes(query);
      return !item.hidden;
    });
    empty.hidden = visible.length > 0;
    expand.hidden = !visible.length;
    tools.querySelector('small').textContent = visible.length + (visible.length === 1 ? ' question' : ' questions');
    sync();
  }
  search.parentElement.hidden = tools.hidden = document.querySelector('#topics').hidden = false;
  search.addEventListener('input',filter);
  topics.forEach(topic => topic.onclick = () => { active = topic; filter(); });
  expand.onclick = () => {
    const open = visible.some(item => !item.open);
    visible.forEach(item => item.open = open);
    sync();
  };
  items.forEach(item => item.addEventListener('toggle',sync));
  empty.querySelector('button').onclick = () => {
    search.value = '';
    active = topics[0];
    filter();
    search.focus();
  };
  filter();
})();
