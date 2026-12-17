(() => {
  const list = document.querySelector('.phase-list');
  const buttons = [...list.querySelectorAll('button')];
  const phases = [...document.querySelectorAll('.phase')];
  function select(index) {
    buttons.forEach((button,i) => {
      button.setAttribute('aria-pressed', i === index);
      phases[i].hidden = i !== index;
    });
    list.style.setProperty('--progress', index / (buttons.length - 1));
  }
  buttons.forEach((button,i) => {
    button.onclick = () => select(i);
    button.onkeydown = event => {
      const offset = {ArrowDown:1,ArrowRight:1,ArrowUp:-1,ArrowLeft:-1}[event.key];
      if (!offset) return;
      event.preventDefault();
      const index = (i + offset + buttons.length) % buttons.length;
      select(index);
      buttons[index].focus();
    };
  });
  select(0);
  list.hidden = false;
})();
