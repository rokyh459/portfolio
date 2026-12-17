(() => {
  const canvas = document.querySelector('.signal-field');
  const hero = canvas.closest('.hero');
  const root = document.documentElement;
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const ctx = canvas.getContext('2d');
  if (!ctx) return;
  let visible = false, frame, previous = 0, phase = 0;



  // Draw at a low resolution so windows and silhouettes stay pixel crisp.
  let scene, lights, desk;
  function build() {
    const day = root.classList.contains('light');
    const mobile = innerWidth <= 850;
    const w = canvas.width, h = canvas.height;
    const height = mobile ? Math.round(Math.min(innerWidth*.74,365)*w/canvas.clientWidth) : h;
    const top = mobile ? Math.round(80*w/canvas.clientWidth) : 0;
    const scale = height/280;
    const width = Math.ceil(w/scale);
    const art = document.createElement('canvas');
    art.width=width;
    art.height=280;
    const c=art.getContext('2d');
    let seed=492;
    const rand=()=> (seed=seed*16807%2147483647)/2147483647;
    const box=(x,y,a,b,color)=>{
      c.fillStyle=color;
      c.fillRect(Math.round(x),Math.round(y),Math.ceil(a),Math.ceil(b));
    };
    const sky=c.createLinearGradient(0,0,0,225);
    const palette=day?['#659ee9','#93d9ff','#ffedcd','#ffa49a']:['#090d30','#352674','#9550ad','#ff997d'];
    palette.forEach((color,i)=>sky.addColorStop([0,.4,.72,1][i],color));
    box(0,0,width,280,sky);
    const center=Math.round(width*(mobile ? .5 : .755));
    const moon=center+29, my=mobile?62:92;
    const glow=c.createRadialGradient(moon,my,10,moon,my,99);
    glow.addColorStop(0,day?'#fff6bdcc':'#ff91b566');
    glow.addColorStop(1,'#ffad9000');
    box(0,0,width,220,glow);
    lights=[];
    if(!day)for(let i=0;i<width*.62;i++){
      const x=rand()*width,y=rand()*132;
      box(x,y,1,1,'#ffffff77');
      if(i%14===0) lights.push([x,y]);
    }
    for(let y=-23;y<=23;y++){
      const r=Math.floor(Math.sqrt(23*23-y*y));
      box(moon-r,my+y,2*r+1,1,day?'#fffde4':'#ffe2ca');
    }
    for(let i=0;i<28;i++){
      const x=rand()*width,y=rand()*105+42;
      const tone=day?'#fffaff70':'#f9a8e130';
      for(let j=0;j<6;j++)box(x+rand()*50,y+rand()*7,8+rand()*36,1+rand()*2,tone);
    }
    const layers=day?['#bfabbf','#887fad','#485884','#253865']:['#8d549a','#573b88','#292559','#111538'];
    for(let layer=0;layer<4;layer++){
      let x=-12;
      while(x<width){
        const size=7+Math.floor(rand()*(12+layer*4));
        const y=Math.floor(174+layer*16-rand()*(31+layer*11));
        const tone=layers[layer];
        box(x,y,size,280-y,tone);
        box(x+3,y-3,size*.4,4,tone);
        box(x,y,2,220,'#f3b5f32b');
        if(rand()<.35)box(x+4,y-12,1,12,tone);
        for(let i=3;i<size-2;i+=4)for(let j=y+4;j<240;j+=5){
          if(rand()<.52)box(x+i,j,2,2,day?'#f5edf781':rand()<.5?'#ffc68aab':'#909bff9c');
        }
        x+=size+Math.floor(rand()*4);
      }
    }
    // Stepped tower with a glowing antenna.
    const tower=center+89;
    const dark=day?'#364776':'#17153b';
    box(tower,60,1,69,dark);
    box(tower-3,87,7,50,dark);
    box(tower-7,99,15,70,dark);
    box(tower-13,112,27,120,dark);
    box(tower-13,112,2,105,'#eb98ca');
    for(let j=116;j<209;j+=5)box(tower-9,j,19,2,day?'#a1c1ec':'#9882ea');
    box(tower-1,59,3,3,'#ff7172');
    // Desk and monitor.
    const x=center-53;
    const surface=day?'#243458':'#090b21';
    box(0,232,width,48,surface);
    box(0,232,width,3,'#986099');
    box(0,235,width,1,'#ffadac');
    box(x+43,212,12,18,surface);
    box(x+33,229,32,3,surface);
    box(x,155,99,65,surface);
    box(x+2,154,95,1,'#e497cb');
    box(x+4,159,91,55,'#171936');
    box(x+4,159,91,6,'#343359');
    ['#ff8989','#ffcb85','#81f1ce'].forEach((v,i)=>box(x+7+4*i,161,2,2,v));
    for(let i=0;i<10;i++){
      box(x+8,169+4*i,3,1,'#64709b');
      let dx=x+15+(i%4)*3;
      for(let j=0;j<3;j++){
        const len=4+rand()*15;
        box(dx,169+4*i,len,2,['#b48cff','#72d8ff','#ff9daa','#96f6cc'][(i+j)%4]);
        dx+=len+3;
      }
    }
    box(x+48,216,3,1,'#97e3ff');
    box(x+7,230,58,2,'#535986');
    box(x+9,229,55,1,'#ba9bec');
    // Ceramic cup and leafy plant.
    box(x+114,218,7,9,surface);
    box(x+114,220,5,5,'#976caa');
    box(x+101,216,15,16,surface);
    box(x+101,216,15,2,'#ffbcbb');
    box(x+103,219,2,10,'#815797');
    for(let i=0;i<10;i++){
      let px=x-25,py=218;
      const dir=(i-5)*.28;
      for(let k=0;k<18;k++){
        px+=dir;py-=1.9-k*.075;
        const b=1+Math.sin(k*.18)*2;
        box(px,py,b,b,i%2?'#194666':'#257578');
      }
    }
    box(x-32,216,18,16,surface);
    box(x-34,215,22,3,'#604579');
    scene=art;
    desk={x:x+106,scale,top,height,mobile,day};
  }

  function paint(){
    const {x,scale,top,height,mobile,day}=desk;
    const w=canvas.width,h=canvas.height;
    const base=day?'#f4f6ff':'#060814';
    ctx.imageSmoothingEnabled=false;
    ctx.fillStyle=base;
    ctx.fillRect(0,0,w,h);
    ctx.drawImage(scene,0,top,w,height);
    ctx.save();
    ctx.translate(0,top);
    ctx.scale(scale,scale);
    // Reveal the last line in short bursts, then hold the cursor.
    const cursor = x-88+Math.min(60,Math.floor((phase*24)%98)*2);
    ctx.fillStyle='#171936';
    ctx.fillRect(cursor,204,x-15-cursor,5);
    if (Math.cos(phase*14)>0) {
      ctx.fillStyle='#affff3';
      ctx.fillRect(cursor,204,1,3);
    }
    ctx.fillStyle='#fff';
    for(const [sx,sy] of lights){
      ctx.globalAlpha=.5+.48*Math.sin(phase*4+sx);
      ctx.fillRect(Math.round(sx)-1,Math.round(sy),3,1);
      ctx.fillRect(Math.round(sx),Math.round(sy)-1,1,3);
    }
    for(let i=0;i<22;i++){
      ctx.globalAlpha=(22-i)*.025;
      ctx.fillRect(Math.round(x+3*Math.sin(i*.35-phase*4)),213-i,2,1);
    }
    ctx.restore();
    function fade(horizontal,stops){
      const g=ctx.createLinearGradient(0,0,horizontal?w:0,horizontal?0:top+height);
      for(const [p,alpha] of stops)g.addColorStop(p,base+alpha);
      ctx.fillStyle=g;
      ctx.fillRect(0,0,w,h);
    }
    if(!mobile)fade(true,[[0,'ff'],[.29,'fa'],[.45,'df'],[.68,'00']]);
    fade(false,mobile?[[0,'ff'],[top/(top+height),'ff'],[.43,'00'],[.83,'00'],[1,'ff']]:[[0,'ed'],[.25,'00'],[.8,'00'],[.94,'ff']]);
  }

  function tick(now) {
    if (now - previous >= 65) {
      phase += Math.min(100, now - previous) * .00045;
      previous = now;
      paint();
    }
    frame = requestAnimationFrame(tick);
  }

  function refresh() {
    cancelAnimationFrame(frame);
    if (document.hidden || !root.classList.contains('dev')) return;
    if (!canvas.clientWidth) return;
    canvas.width = innerWidth <= 850 ? Math.round(canvas.clientWidth / Math.min(innerWidth*.74,365)*280) : Math.round(canvas.clientWidth / canvas.clientHeight*280);
    canvas.height = Math.round(canvas.clientHeight*canvas.width/canvas.clientWidth);
    build();
    paint();
    if (visible && !reduced.matches && !hero.classList.contains('paused')) frame = requestAnimationFrame(tick);
  }
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    refresh();
  }).observe(canvas);
  new ResizeObserver(refresh).observe(canvas);
  const changes = new MutationObserver(refresh);
  for (const el of [root, hero]) changes.observe(el, {attributeFilter: ['class']});
  document.addEventListener('visibilitychange', refresh);
  reduced.addEventListener('change', refresh);
})();
