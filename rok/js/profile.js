(() => {
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const clock = document.querySelector('#dhaka');
  if (clock) {
    const format = new Intl.DateTimeFormat('en-US', {
      timeZone: 'Asia/Dhaka', hour: 'numeric', minute: '2-digit'
    });
    const update = () => clock.textContent = format.format(new Date());
    update();
    setInterval(update, 15000);
  }

  const controls = document.querySelector('.review-controls');
  const slides = [...document.querySelectorAll('.reviews-stage figure')];
  if (controls && slides.length > 1) {
    let current = 0;
    const show = index => {
      current = (index + slides.length) % slides.length;
      slides.forEach((slide,i) => slide.hidden = i !== current);
      controls.querySelector('span').textContent = [current+1,slides.length]
        .map(n => String(n).padStart(2,'0')).join(' / ');
    };
    controls.hidden = false;
    const [prev,next] = controls.querySelectorAll('button');
    prev.onclick = () => show(current-1);
    next.onclick = () => show(current+1);
    controls.onkeydown = e => {
      if (e.key === 'ArrowLeft') prev.click();
      if (e.key === 'ArrowRight') next.click();
    };
    show(0);
  }

  if (reduced.matches || !('IntersectionObserver' in window)) return;
  const observer = new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      entry.target.classList.add('in-view');
      observer.unobserve(entry.target);
    }
  },{threshold:.07});
  document.querySelectorAll('.profile,.expertise,.career article,.education,.reviews,.benefits')
    .forEach(el => observer.observe(el));
})();
