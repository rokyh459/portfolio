// Professional Mode hero: the name and portrait turn to dust, then form again.
(() => {
  const hero = document.querySelector('#pro-hero');
  if (!hero) return;
  const root = document.documentElement;
  const section = hero.closest('.hero');
  const pal = hero.querySelector('.pixel-pal');
  const bubble = pal.querySelector('span');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const canvas = document.createElement('canvas');
  canvas.className = 'pro-dust';
  canvas.setAttribute('aria-hidden', 'true');
  canvas.hidden = true;
  hero.append(canvas);

  const vertex = `
    attribute vec3 a;
    uniform vec2 size; uniform float t, cell, scale, clock;
    varying vec2 origin; varying float k, seed;
    float hash(vec2 p){ return fract(sin(dot(p, vec2(41.3, 289.1))) * 9758.54); }
    float noise(vec2 p){
      vec2 i = floor(p), f = fract(p); f = f*f*(3.-2.*f);
      return mix(mix(hash(i), hash(i+vec2(1,0)), f.x), mix(hash(i+vec2(0,1)), hash(i+vec2(1,1)), f.x), f.y);
    }
    void main(){
      vec2 p = a.xy / scale;
      vec2 uv = a.xy / size;
      float clump = noise(p*.016)*.65 + noise(p*.06)*.35;
      float start = (uv.x*.42 + clump*.46 + a.z*.12) * .62;
      k = clamp((t - start) / .38, 0., 1.);
      float e = k*k*(1.6 - .6*k);
      vec2 swirl = vec2(noise(p*.011 + clock*.25), noise(p*.011 + 40. - clock*.25)) - .5;
      vec2 fly = vec2(120. + 250.*a.z, -70. - 170.*fract(a.z*7.3)) + swirl*330.;
      vec2 at = a.xy + fly*e*scale;
      origin = a.xy; seed = a.z;
      gl_Position = vec4(at/size*vec2(2,-2) + vec2(-1,1), 0, 1);
      gl_PointSize = max(1., cell * (1. - .62*smoothstep(0., .8, k)));
    }`;
  const fragment = `
    precision highp float;
    uniform sampler2D image; uniform vec2 size; uniform float cell;
    varying vec2 origin; varying float k, seed;
    void main(){
      vec4 c = texture2D(image, (origin + (gl_PointCoord - .5)*cell)/size);
      vec3 ember = mix(vec3(.96,.36,.07), vec3(.20,.13,.11), step(.42, seed));
      c.rgb = mix(c.rgb, ember*c.a, smoothstep(.02, .45, k)*.72);
      gl_FragColor = c * (1. - smoothstep(.45, 1., k));
    }`;

  let gl, uniforms, texture, buffer, count = 0;
  function setup() {
    if (gl) return !gl.isContextLost();
    gl = canvas.getContext('webgl', {premultipliedAlpha: true, antialias: false});
    if (!gl) return false;
    const program = gl.createProgram();
    for (const [type, source] of [[gl.VERTEX_SHADER, vertex], [gl.FRAGMENT_SHADER, fragment]]) {
      const shader = gl.createShader(type);
      gl.shaderSource(shader, source);
      gl.compileShader(shader);
      gl.attachShader(program, shader);
    }
    gl.bindAttribLocation(program, 0, 'a');
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) { gl = null; return false; }
    gl.useProgram(program);
    uniforms = Object.fromEntries(['size','t','cell','scale','clock','image'].map(n => [n, gl.getUniformLocation(program, n)]));
    texture = gl.createTexture();
    buffer = gl.createBuffer();
    gl.enable(gl.BLEND);
    gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);
    return true;
  }

  // Redraw the text and portrait exactly where the page shows them.
  function snapshot() {
    const box = section.getBoundingClientRect();
    const scale = Math.min(devicePixelRatio || 1, 2);
    const w = Math.round(box.width*scale), h = Math.round(box.height*scale);
    const art = document.createElement('canvas');
    art.width = w; art.height = h;
    const ctx = art.getContext('2d', {willReadFrequently: true});
    ctx.scale(scale, scale);
    ctx.translate(-box.left, -box.top);

    const range = document.createRange();
    for (const el of hero.querySelectorAll('h1[data-dust], .pro-role[data-dust]')) {
      const css = getComputedStyle(el);
      ctx.font = `${css.fontWeight} ${css.fontSize} ${css.fontFamily}`;
      ctx.fillStyle = css.color;
      ctx.textBaseline = 'alphabetic';
      const walk = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
      while (walk.nextNode()) {
        const node = walk.currentNode;
        for (let i = 0; i < node.length; i++) {
          if (!node.data[i].trim()) continue;
          range.setStart(node, i); range.setEnd(node, i + 1);
          const r = range.getBoundingClientRect();
          const m = ctx.measureText(node.data[i]);
          const lift = (r.height - m.fontBoundingBoxAscent - m.fontBoundingBoxDescent)/2;
          ctx.fillText(node.data[i], r.left, r.top + lift + m.fontBoundingBoxAscent);
        }
      }
    }

    const img = [...hero.querySelectorAll('.pro-photo img')].find(i => i.offsetWidth);
    if (img?.naturalWidth) {
      const r = img.getBoundingClientRect();
      const photo = document.createElement('canvas');
      photo.width = Math.round(r.width*scale); photo.height = Math.round(r.height*scale);
      const p = photo.getContext('2d');
      // Match object-fit: cover; object-position: top.
      const fit = Math.max(photo.width/img.naturalWidth, photo.height/img.naturalHeight);
      const pw = img.naturalWidth*fit;
      p.imageSmoothingQuality = 'high';
      p.drawImage(img, (photo.width - pw)/2, 0, pw, img.naturalHeight*fit);
      p.globalCompositeOperation = 'destination-in';
      const fade = p.createLinearGradient(0, 0, 0, photo.height);
      fade.addColorStop(.8, '#000'); fade.addColorStop(.99, '#0000');
      p.fillStyle = fade;
      p.fillRect(0, 0, photo.width, photo.height);
      ctx.drawImage(photo, r.left, r.top, r.width, r.height);
    }

    const cell = Math.max(2, Math.round(2*scale));
    const data = ctx.getImageData(0, 0, w, h).data;
    const points = [];
    for (let y = 0; y < h; y += cell) for (let x = 0; x < w; x += cell) {
      let filled = false;
      for (let j = 0; j < cell && !filled; j++) for (let i = 0; i < cell && !filled; i++)
        filled = x+i < w && y+j < h && data[((y+j)*w + x+i)*4 + 3] > 0;
      if (filled) points.push(x + cell/2, y + cell/2, Math.random());
    }

    const own = hero.getBoundingClientRect();
    canvas.width = w; canvas.height = h;
    canvas.style.cssText = `width:${box.width}px;height:${box.height}px;left:${box.left-own.left}px;top:${box.top-own.top}px`;
    gl.viewport(0, 0, w, h);
    gl.bindTexture(gl.TEXTURE_2D, texture);
    gl.pixelStorei(gl.UNPACK_PREMULTIPLY_ALPHA_WEBGL, true);
    gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, art);
    for (const [key, value] of [[gl.TEXTURE_MIN_FILTER, gl.LINEAR], [gl.TEXTURE_MAG_FILTER, gl.LINEAR],
      [gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE], [gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE]]) gl.texParameteri(gl.TEXTURE_2D, key, value);
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(points), gl.STATIC_DRAW);
    gl.enableVertexAttribArray(0);
    gl.vertexAttribPointer(0, 3, gl.FLOAT, false, 0, 0);
    gl.uniform2f(uniforms.size, w, h);
    gl.uniform1f(uniforms.cell, cell);
    gl.uniform1f(uniforms.scale, scale);
    count = points.length/3;
  }

  function draw(t, clock) {
    gl.uniform1f(uniforms.t, t);
    gl.uniform1f(uniforms.clock, clock);
    gl.clear(gl.COLOR_BUFFER_BIT);
    gl.drawArrays(gl.POINTS, 0, count);
  }

  let frame = 0, encore = 0, running = false;
  function stop() {
    cancelAnimationFrame(frame);
    running = false;
    hero.classList.remove('dust-on', 'dust-wait');
    canvas.hidden = true;
    bubble.textContent = 'Hi!';
  }

  // Each step is [from, to, milliseconds]; 0 is whole and 1 is dust.
  function play(steps) {
    if (running) return;
    clearTimeout(encore);
    try {
      if (!setup()) return stop();
      snapshot();
      draw(steps[0][0], 0);
    } catch (error) {
      console.warn('Hero dust skipped:', error);
      return stop();
    }
    running = true;
    canvas.hidden = false;
    hero.classList.add('dust-on');
    hero.classList.remove('dust-wait');
    let index = 0, began, first;
    frame = requestAnimationFrame(function tick(now) {
      first ??= now; began ??= now;
      const [from, to, length] = steps[index];
      const part = Math.min(1, (now - began)/length);
      draw(from + (to - from)*part, (now - first)/1000);
      if (part === 1) {
        began = now;
        if (++index === steps.length) return stop();
      }
      frame = requestAnimationFrame(tick);
    });
  }

  function snap() {
    bubble.textContent = 'Snap!';
    play([[0, 1, 2800], [1, 1, 350], [1, 0, 2400]]);
  }

  let armed = false;
  async function intro() {
    const dev = root.classList.contains('dev');
    if (!dev) { armed = false; clearTimeout(encore); return stop(); }
    if (armed) return;
    armed = true;
    if (reduced.matches) return stop();
    hero.classList.add('dust-wait');
    const img = [...hero.querySelectorAll('.pro-photo img')].find(i => i.offsetWidth);
    const css = getComputedStyle(hero.querySelector('h1'));
    // A slow font or photo must not hold the hero back.
    await Promise.race([
      Promise.allSettled([
        img?.decode(),
        document.fonts.load(`500 40px ${css.fontFamily}`),
        document.fonts.load(`300 40px ${css.fontFamily}`)
      ]),
      new Promise(done => setTimeout(done, 2500))
    ]);
    if (!root.classList.contains('dev')) return;
    if (document.hidden) return stop();
    play([[1, 0, 2600]]);
    // Show the full snap once by itself; afterwards it plays on request.
    encore = setTimeout(() => {
      if (!document.hidden && scrollY < innerHeight*.4 && root.classList.contains('dev')) snap();
    }, 7000);
  }

  pal.addEventListener('click', event => {
    if (reduced.matches) return;
    event.preventDefault();
    snap();
  });
  hero.querySelector('.pro-photo').addEventListener('click', () => { if (!reduced.matches) snap(); });
  if (!reduced.matches) pal.setAttribute('aria-label', 'Snap: turn the portrait to dust and back');

  // The snapshot is only valid for the current size and colors.
  let width = innerWidth, light = root.classList.contains('light');
  addEventListener('resize', () => {
    if (innerWidth === width) return;
    width = innerWidth;
    if (running) stop();
  });
  new MutationObserver(() => {
    const now = root.classList.contains('light');
    if (now !== light && running) stop();
    light = now;
  }).observe(root, {attributeFilter: ['class']});
  document.addEventListener('visibilitychange', () => { if (document.hidden && running) stop(); });
  document.addEventListener('portfolio-mode', intro);
  intro();
})();
