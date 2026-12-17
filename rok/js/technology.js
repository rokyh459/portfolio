(() => {
  const tabs = document.querySelector('.tech-tabs');
  const buttons = [...tabs.querySelectorAll('button')];
  const tools = document.querySelectorAll('.tech-grid article');
  const layers = document.querySelectorAll('.hardware .layer');
  buttons.forEach((button,index) => {
    button.onclick = () => {
      buttons.forEach(item => item.setAttribute('aria-pressed',item === button));
      tools.forEach(item => item.hidden = index > 0 && Number(item.dataset.group) !== index-1);
      layers.forEach(layer => {
        const selected = Number(layer.dataset.layer) === index-1;
        layer.classList.toggle('muted',index > 0 && !selected);
        layer.classList.toggle('selected',selected);
      });
    };
  });
  tabs.hidden = false;
})();
