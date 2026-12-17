const header = document.querySelector('header');
const menu = document.querySelector('#menu');
const nav = document.querySelector('nav');
const theme = document.querySelector('#theme');
const progress = document.querySelector('#progress');

function refreshHeader() {
  header.classList.toggle('solid', scrollY > 12 || nav.classList.contains('open'));
  progress.style.width = 100 * scrollY / Math.max(1, document.documentElement.scrollHeight - innerHeight) + '%';
}
function toggleNav(open) {
  nav.classList.toggle('open', open);
  menu.setAttribute('aria-expanded',open);
  refreshHeader();
}
menu.onclick = () => toggleNav(!nav.classList.contains('open'));
document.addEventListener('click', event => {
  if (!header.contains(event.target)) toggleNav(false);
});
document.addEventListener('keydown', event => {
  if (event.key === 'Escape' && nav.classList.contains('open')) {
    toggleNav(false);
    menu.focus();
  }
});
addEventListener('scroll', refreshHeader, {passive:true});
addEventListener('resize', refreshHeader);
refreshHeader();

theme.setAttribute('aria-pressed', document.documentElement.classList.contains('light'));
theme.onclick = () => {
  const light = document.documentElement.classList.toggle('light');
  theme.setAttribute('aria-pressed', light);
  try { localStorage.rokTheme = light ? 'light' : 'dark'; } catch {}
};

window.lucide?.createIcons();
const viewer = document.querySelector('#viewer');
if (viewer?.showModal) {
  for (const link of document.querySelectorAll('[data-enlarge]')) {
    link.onclick = event => {
      event.preventDefault();
      viewer.querySelector('img').src = link.href;
      viewer.showModal();
    };
  }
  viewer.onclick = () => viewer.close();
}
const advance = document.querySelector('#advance');
if (advance) {
  const steps = [...document.querySelectorAll('.demo details')];
  const position = () => steps.findIndex(step => step.open);
  const update = () => {
    advance.textContent = position() === steps.length-1 ? 'Restart demo ↻' : 'Next step →';
  };
  for (const step of steps) step.addEventListener('toggle',update);
  advance.hidden = false;
  advance.onclick = () => {
    const next = (position()+1)%steps.length;
    steps.forEach((step,index) => step.open = index === next);
    update();
  };
}
if ('IntersectionObserver' in window) {
  const reveal = new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      entry.target.classList.add('reveal');
      reveal.unobserve(entry.target);
    }
  });
  document.querySelectorAll('.work article,.service,.stack article').forEach(el => reveal.observe(el));
}
