(() => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  const pointer = matchMedia('(hover: hover) and (pointer: fine)');
  const surfaces = document.querySelectorAll('.preview,.headshot,.quotes figure,.stack article,.shot');
  for (const el of surfaces) {
    const reset = () => {
      el.style.removeProperty('--rx');
      el.style.removeProperty('--ry');
    };
    el.addEventListener('pointermove', event => {
      if (reduce.matches || !pointer.matches) return;
      const box = el.getBoundingClientRect();
      const amount = el.matches('.shot') ? 3 : 9;
      el.style.setProperty('--rx', amount*(.5-(event.clientY-box.top)/box.height)+'deg');
      el.style.setProperty('--ry', amount*((event.clientX-box.left)/box.width-.5)+'deg');
    });
    el.addEventListener('pointerleave', reset);
    reduce.addEventListener('change',reset);
  }

  const canvas = document.querySelector('.sky canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  if (!ctx) return;
  const toggle = document.querySelector('#motion');
  const hero = document.querySelector('.hero');
  const tau = 2*Math.PI;
  const {sin,cos,exp} = Math;
  let day = document.documentElement.classList.contains('light');
  let width, height, left, top, w, h, visible = true, frame, last, elapsed = 0;
  const stars = Array.from({length:56},()=>[Math.random(),Math.random()*.53,Math.random()*tau]);
  const flies = Array.from({length:48},(_,i)=>({
    x:1230+Math.random()*1110, y:765+Math.random()*325,
    phase:i*2.4, size:.7+Math.random()**2*2.6, speed:.45+Math.random()*.65
  }));
  const lake = document.createElement('canvas');
  lake.width=440;
  lake.height=108;
  const water=lake.getContext('2d');
  const pixels=water.createImageData(lake.width,lake.height);
  const landscape=new Image();
  let ready=false;
  landscape.onload=()=>{
    // Keep the existing shoreline, including the individual pine silhouettes.
    water.drawImage(landscape,1320,932,880,216,0,0,440,108);
    const map=water.getImageData(0,0,440,108).data;
    for(let i=0;i<map.length;i+=4){
      pixels.data[i+3]=Math.min(255,Math.max(0,(map[i+2]-20)*26));
    }
    ready=true;
    draw();
  };
  landscape.src='assets/sky.jpg';

  // Perspective projection onto the lake. Sample crossing wave slopes in
  // world space to move the narrow reflection toward and away from the camera.
  function paintWater(t){
    const data=pixels.data;
    for(let row=0;row<108;row++){
      const depth=1/(.24+row/108);
      const z=depth*54;
      const swell=sin(z*.83+t*1.31);
      for(let col=0;col<440;col++){
        const i=(row*440+col)*4;
        if(!data[i+3])continue;
        const x=(col-220)*depth;
        const slope=.52*sin(z*1.76+x*.057+t*2.2+swell)
          +.32*sin(z*3.23-x*.132+t*2.75)
          +.21*cos(x*.32+z*4.61-t*1.58);
        const normal=sin(x*.082+z*2.61-t*1.42)+.45*sin(x*.24-z+t);
        const beam=(col-220+normal*22)/(25+row*.41);
        const glint=exp(-beam*beam)*Math.max(0,slope+.24)**2;
        const blue=exp(-Math.abs(col-220)/120)*(.68+slope*.31);
        data[i]=(day?43+blue*133:5+blue*59)+glint*155;
        data[i+1]=(day?138+blue*85:10+blue*103)+glint*181;
        data[i+2]=(day?164+blue*69:29+blue*185)+glint*188;
      }
    }
    water.putImageData(pixels,0,0);
    ctx.drawImage(lake,1320,932,880,216);
  }

  function resize(){
    width=canvas.clientWidth;
    height=canvas.clientHeight;
    const scale=Math.min(devicePixelRatio,2);
    canvas.width=width*scale;
    canvas.height=height*scale;
    const cover=matchMedia('(max-width:1060px)').matches;
    w=cover?Math.max(width,height*2):width;
    h=cover?w/2:height;
    left=(width-w)*(matchMedia('(max-width:760px)').matches?.79:.65);
    top=(height-h)*.5;
    // Project the foreground sails onto the water even when the scene is cropped.
    hero.style.setProperty('--scene-left', canvas.parentElement.offsetLeft+left+'px');
    hero.style.setProperty('--scene-top', canvas.parentElement.offsetTop+top+'px');
    hero.style.setProperty('--scene-width', w+'px');
    hero.style.setProperty('--scene-height', h+'px');
    ctx.setTransform(scale*w/2400,0,0,scale*h/1200,scale*left,scale*top);
    draw();
  }

  function paintLight(){
    const pulse=.5+.5*sin(elapsed*.9);
    const radius=day?100:137;
    const glow=ctx.createRadialGradient(1760,440,radius*.75,1760,440,radius*(2.1+pulse*.62));
    glow.addColorStop(0,day?'#fffbd5':'#f2f9ff');
    glow.addColorStop(.22,day?'#ffe7a6':'#b2daff');
    glow.addColorStop(1,day?'#ffdc8600':'#749bff00');
    ctx.globalAlpha=.12+pulse*.36;
    ctx.fillStyle=glow;
    ctx.fillRect(1370,50,780,780);
    if(!day){
      // Extend the moon's rim slightly as the light swells.
      const disc=ctx.createLinearGradient(0,300,0,580);
      disc.addColorStop(0,'#fff');
      disc.addColorStop(1,'#b3d2ff');
      ctx.globalAlpha=.35+pulse*.48;
      ctx.fillStyle=disc;
      ctx.beginPath();
      ctx.arc(1760,440,radius+5*pulse,0,tau);
      ctx.fill();
    }
  }

  // Two loose formations climb into the light. Wings bend at the wrist
  // and settle into a glide between short, asynchronous bursts of flapping.
  const birds=[[0,0,1],[-64,-40,.87],[-77,55,1.05],[-118,-59,.75],[-153,83,.89],[-202,60,.69],[-169,-112,.78]];
  function paintFlock(t,reverse){
    const u=(t%28)/28;
    const dir=reverse?-1:1;
    const spread=1.18-u*.79;
    const cx=1760+dir*(u*920-680);
    const cy=620-290*u-46*sin(u*Math.PI)+(reverse?-46:0);
    ctx.fillStyle=day?'#152e46':'#080d24';
    ctx.globalAlpha=Math.min(1,u*8,(1-u)*7)*.95;
    birds.forEach(([dx,dy,size],i)=>{
      if(reverse && i>3)return;
      const beat=elapsed*(9+i*.21)+i*1.9;
      const flap=sin(beat)*Math.max(0,Math.min(1,.74+sin(elapsed*1.65+i)));
      const tip=-5-11*flap;
      const wrist=-6-4*sin(beat+.6)*(1-Math.abs(flap)*.4);
      const scale=spread*size*(reverse?.8:1);
      ctx.save();
      ctx.translate(cx+dx*dir*spread+7*sin(i+elapsed),cy+dy*spread+9*cos(i+elapsed*.82));
      ctx.rotate(dir*(-.18+.17*sin(elapsed*.82+i)));
      ctx.scale(scale,scale);
      for(const side of [-1,1]){
        ctx.save();
        ctx.scale(side,1);
        ctx.beginPath();
        ctx.moveTo(0,1);
        ctx.quadraticCurveTo(7,wrist-3,13,wrist);
        ctx.quadraticCurveTo(18,wrist,25,tip);
        ctx.quadraticCurveTo(18,wrist+5,12,wrist+4);
        ctx.quadraticCurveTo(6,wrist+4,0,5);
        ctx.fill();
        ctx.restore();
      }
      ctx.beginPath();
      ctx.ellipse(0,2,2.4,5,.2,0,tau);
      ctx.fill();
      ctx.restore();
    });
  }

  function draw(){
    ctx.clearRect(0,0,2400,1200);
    ctx.globalAlpha=1;
    if(ready)paintWater(elapsed);
    paintLight();
    paintFlock(elapsed+11,false);
    paintFlock(elapsed+25,true);
    if(day)return;
    ctx.fillStyle='#d9eaff';
    for(const [x,y,p] of stars){
      ctx.globalAlpha=.28+.23*sin(elapsed+p);
      ctx.fillRect(x*2400,y*1200,2,2);
    }
    for(const fly of flies){
      const t=elapsed*fly.speed+fly.phase;
      const x=fly.x+36*cos(t*.63)+11*sin(t*1.49);
      const y=fly.y+29*sin(t*.86)+7*cos(t*2.2);
      const r=fly.size;
      ctx.globalAlpha=.09+.91*(.5+.5*cos(t*2.12))**2;
      const halo=ctx.createRadialGradient(x,y,0,x,y,r*8);
      halo.addColorStop(0,'#fcffb6');
      halo.addColorStop(.17,'#daff68a8');
      halo.addColorStop(1,'#caff4400');
      ctx.fillStyle=halo;
      ctx.fillRect(x-8*r,y-8*r,16*r,16*r);
      ctx.fillStyle='#ffffc9';
      ctx.beginPath();
      ctx.arc(x,y,r,0,tau);
      ctx.fill();
    }
  }
  function animate(now){
    if(now-last>=32){
      elapsed+=Math.min((now-last)/1000,.08);
      last=now;
      draw();
    }
    frame=requestAnimationFrame(animate);
  }
  function sync() {
    cancelAnimationFrame(frame);
    if (visible && !document.documentElement.classList.contains("dev") && !document.hidden && !reduce.matches && !hero.classList.contains('paused')) {
      last=performance.now();
      frame=requestAnimationFrame(animate);
    }
  }
  if (toggle) toggle.onclick=()=>{
    const paused=hero.classList.toggle('paused');
    toggle.setAttribute('aria-pressed',paused);
    toggle.setAttribute('aria-label',paused?'Play animation':'Pause animation');
    sync();
  };
  new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;sync()}).observe(hero);
  const resizeScene = new ResizeObserver(resize);
  resizeScene.observe(canvas);
  resizeScene.observe(hero);
  document.addEventListener('visibilitychange',sync);
  document.addEventListener('portfolio-mode',sync);
  new MutationObserver(()=>{
    day=document.documentElement.classList.contains('light');
    draw();
  }).observe(document.documentElement,{attributes:true,attributeFilter:['class']});
  reduce.addEventListener('change',sync);
  resize();
  sync();
})();
