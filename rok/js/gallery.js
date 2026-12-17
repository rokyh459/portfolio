(() => {
  const slides = [...document.querySelectorAll('.spot')];
  const controls = document.querySelector('.spot-controls');
  if (slides.length > 1) {
    let index = 0;
    const show = direction => {
      index = (index + direction + slides.length) % slides.length;
      slides.forEach((slide,i) => slide.hidden = index !== i);
      controls.querySelector('span').textContent = String(index+1).padStart(2,'0');
      controls.style.setProperty('--fraction',(index+1)/slides.length);
    };
    controls.hidden = false;
    const [previous,next] = controls.querySelectorAll('button');
    previous.onclick = () => show(-1);
    next.onclick = () => show(1);
    controls.onkeydown = event => {
      if (event.key === 'ArrowLeft') show(-1);
      if (event.key === 'ArrowRight') show(1);
    };
    show(0);
  }

  const tools = document.querySelector('.gallery-tools');
  const grid = document.querySelector('.collection-grid');
  const filters = [...tools.querySelectorAll('#filters button')];
  const views = [...tools.querySelectorAll('.view-switch button')];
  const cards = [...grid.children];
  const status = document.querySelector('.gallery-status');
  tools.hidden = false;

  filters.forEach((filter,index) => filter.onclick = () => {
    filters.forEach(item => item.setAttribute('aria-pressed',item === filter));
    let total = 0;
    cards.forEach(card => {
      card.hidden = index !== 0 && card.dataset.category !== filter.textContent;
      if (!card.hidden) total++;
    });
    status.textContent = total + (total === 1 ? ' project' : ' projects');
  });
  views.forEach((button,i) => button.onclick = () => {
    grid.classList.toggle('compact', i === 1);
    views.forEach(item => item.setAttribute('aria-pressed', item === button));
  });
})();
