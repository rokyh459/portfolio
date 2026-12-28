const $ = (selector) => document.querySelector(selector);
const root = document.documentElement;

/* Theme */
const themeButton = $(".theme-toggle");
const labelTheme = () =>
  themeButton.setAttribute("aria-label", root.dataset.theme === "dark" ? "Use light theme" : "Use dark theme");
themeButton.addEventListener("click", () => {
  root.dataset.theme = root.dataset.theme === "dark" ? "light" : "dark";
  try { localStorage.setItem("theme", root.dataset.theme); } catch {}
  labelTheme();
});
labelTheme();

/* Mobile navigation */
const nav = $("#nav");
const navButton = $(".nav-toggle");
const setNav = (open) => {
  nav.classList.toggle("is-open", open);
  navButton.setAttribute("aria-expanded", String(open));
  navButton.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
};
navButton.addEventListener("click", () => setNav(!nav.classList.contains("is-open")));
nav.addEventListener("click", (event) => event.target.closest("a") && setNav(false));
document.addEventListener("keydown", (event) => {
  if (event.key !== "Escape" || !nav.classList.contains("is-open")) return;
  setNav(false);
  navButton.focus();
});

/* Underline the section being read */
const links = new Map([...nav.querySelectorAll("a")].map((a) => [a.hash.slice(1), a]));
const spy = new IntersectionObserver(
  (entries) => entries.forEach(({ target, isIntersecting }) => {
    const link = links.get(target.id);
    if (isIntersecting) link.setAttribute("aria-current", "true");
    else link.removeAttribute("aria-current");
  }),
  { rootMargin: "-45% 0px -55% 0px" }
);
links.forEach((_, id) => spy.observe(document.getElementById(id)));

$("#year").textContent = new Date().getFullYear();
const dhaka = new Intl.DateTimeFormat("en", { timeZone: "Asia/Dhaka", hour: "numeric", minute: "2-digit" });
const showTime = () => ($("#dhaka-time").textContent = dhaka.format(new Date()));
showTime();
setInterval(showTime, 15000);

/* Projects orbit Roky. The one in front lights the page in its own colour. */
const calm = matchMedia("(prefers-reduced-motion: reduce)").matches;
const hero = $(".hero");
const orbit = $(".orbit");
const cards = [...orbit.querySelectorAll(".orbit-card")];
const pauseButton = $(".orbit-pause");
const STEP = (Math.PI * 2) / cards.length;
const HOLD = 3600; // how long each project stays in front
let turn = calm ? 0 : -1.6;  // current position, in cards
let target = 0;
let front = -1;
let paused = calm, resting = false, visible = true;
let grabbed = null, dragged = false, lastStep = performance.now();
let size = {};

function measure() {
  const w = orbit.clientWidth, h = orbit.clientHeight;
  const small = innerWidth < 1000;
  const k = Math.min(w / 1440, h / 900);
  const u = Math.min(w, h * 1.05);
  const card = small ? u * 0.62 : 300 * k;
  size = small ? { small, x: u * 0.33, h } : { x: 525 * k, z: 300 * k, drop: 0.5 };
  orbit.style.setProperty("--card", `${card}px`);
}

function place() {
  cards.forEach((card, i) => {
    const angle = (i - turn) * STEP;
    const side = Math.sin(angle), near = Math.cos(angle);
    if (size.small) {
      // Narrow screens: a tall orbit that keeps every card inside the screen
      const back = Math.pow(1 - near, 0.6);
      card.style.transform =
        `translate(-50%, -50%) translate3d(${side * size.x}px, ${back * size.h * -0.42}px, ${near * 160}px) scale(${1 / (1 + 1.3 * back)}) rotateY(${side * -14}deg)`;
    } else {
      const z = near * size.z;
      card.style.transform =
        `translate(-50%, -50%) translate3d(${side * size.x}px, ${z * size.drop}px, ${z}px) rotateY(${side * -24}deg)`;
    }
    // The card straight behind Roky would only show as slivers beside the neck
    card.style.opacity = Math.min(1, Math.max(0, (near + 1) * 4 - 0.6));
    card.style.setProperty("--shade", ((1 - near) * 0.32).toFixed(3));
  });
  const index = ((Math.round(turn) % cards.length) + cards.length) % cards.length;
  if (index === front) return;
  front = index;
  const { name, type, color } = cards[index].dataset;
  $(".orbit-now b").textContent = name;
  $(".orbit-now span").textContent = type;
  root.style.setProperty("--accent", color);
  light.aim(color);
}

function go(steps) {
  target = Math.round(target) + steps;
  lastStep = performance.now();
  if (calm) { turn = target; place(); }
}
document.querySelectorAll("[data-turn]").forEach((button) =>
  button.addEventListener("click", () => go(Number(button.dataset.turn))));
pauseButton.addEventListener("click", () => {
  paused = !paused;
  lastStep = performance.now();
  showPause();
});
const showPause = () => {
  pauseButton.classList.toggle("is-paused", paused);
  pauseButton.setAttribute("aria-label", paused ? "Start rotation" : "Pause rotation");
};
showPause();

cards.forEach((card, i) => {
  card.addEventListener("focus", () => {
    if (!card.matches(":focus-visible")) return;
    const offset = ((i - Math.round(target)) % cards.length + cards.length) % cards.length;
    go(offset > cards.length / 2 ? offset - cards.length : offset);
  });
  card.addEventListener("click", (event) => dragged && event.preventDefault());
});
orbit.addEventListener("pointerenter", () => (resting = true));
orbit.addEventListener("pointerleave", () => { resting = false; lastStep = performance.now(); });
orbit.addEventListener("focusin", () => (resting = true));
orbit.addEventListener("focusout", () => (resting = false));
orbit.addEventListener("pointerdown", (event) => { grabbed = { x: event.clientX, from: target }; dragged = false; });
addEventListener("pointermove", (event) => {
  if (!grabbed) return;
  const moved = event.clientX - grabbed.x;
  if (Math.abs(moved) > 6) dragged = true;
  if (dragged) target = grabbed.from - moved / (size.x * 0.75);
  if (dragged && calm) { turn = target; place(); }
});
const release = () => { if (grabbed) { grabbed = null; if (dragged) go(0); } };
addEventListener("pointerup", release);
addEventListener("pointercancel", release);

/* Moving light behind the portrait (WebGL). Without it, a CSS gradient stays. */
const light = (() => {
  const canvas = $(".light");
  const gl = canvas.getContext("webgl", { antialias: false, alpha: false });
  const parse = (hex) => [1, 3, 5].map((i) => parseInt(hex.slice(i, i + 2), 16) / 255);
  let color = parse(cards[0].dataset.color), goal = color;
  const none = { aim() {}, draw() {}, resize() {} };
  if (!gl) return none;
  const shader = (type, source) => {
    const s = gl.createShader(type);
    gl.shaderSource(s, source);
    gl.compileShader(s);
    gl.attachShader(program, s);
  };
  const program = gl.createProgram();
  shader(gl.VERTEX_SHADER, "attribute vec2 p; void main() { gl_Position = vec4(p, 0., 1.); }");
  shader(gl.FRAGMENT_SHADER, `
    precision highp float;
    uniform vec2 size; uniform float time; uniform vec3 color, base;
    float hash(vec2 p) { vec3 q = fract(vec3(p.xyx) * .1031); q += dot(q, q.yzx + 33.33); return fract((q.x + q.y) * q.z); }
    float noise(vec2 p) {
      vec2 i = floor(p), f = fract(p); f = f * f * (3. - 2. * f);
      return mix(mix(hash(i), hash(i + vec2(1, 0)), f.x), mix(hash(i + vec2(0, 1)), hash(i + vec2(1, 1)), f.x), f.y);
    }
    void main() {
      vec2 uv = gl_FragCoord.xy / size, p = (gl_FragCoord.xy - .5 * size) / size.y;
      vec2 q = vec2(noise(p * 1.6 + time * .10), noise(p * 1.6 + 7. - time * .08));
      float n = noise(p * vec2(1.2, 2.2) + q * 2.6 + vec2(time * .05, 0.));
      float folds = pow(.5 + .5 * sin(n * 15. + p.x * 3. + q.y * 4.), 2.2);
      float glow = smoothstep(1.05, .1, length((p - vec2(0., .04)) * vec2(.82, 1.25)));
      vec3 shifted = mix(color, color.brg, .55 * q.x);
      vec3 lit = mix(color, shifted, n) * (.34 + .72 * folds);
      float amount = glow * (.3 + .7 * folds) * smoothstep(0., .3, uv.y);
      float grain = (hash(gl_FragCoord.xy) - .5) * .025;
      vec3 dark = base + lit * amount;
      vec3 pale = mix(base, color * .45 + .55, amount * .95);
      gl_FragColor = vec4(mix(dark, pale, step(.5, base.r)) + grain, 1.);
    }`);
  gl.linkProgram(program);
  if (!gl.getProgramParameter(program, gl.LINK_STATUS)) return none;
  gl.useProgram(program);
  gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
  gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
  gl.enableVertexAttribArray(0);
  gl.bindAttribLocation(program, 0, "p");
  gl.vertexAttribPointer(gl.getAttribLocation(program, "p"), 2, gl.FLOAT, false, 0, 0);
  const at = (name) => gl.getUniformLocation(program, name);
  const uSize = at("size"), uTime = at("time"), uColor = at("color"), uBase = at("base");
  canvas.classList.add("on");
  return {
    aim(hex) { goal = parse(hex); if (calm) { color = goal; this.draw(0); } },
    resize() {
      canvas.width = Math.ceil(hero.clientWidth / 2);
      canvas.height = Math.ceil(hero.clientHeight / 2);
      gl.viewport(0, 0, canvas.width, canvas.height);
      gl.uniform2f(uSize, canvas.width, canvas.height);
    },
    draw(now) {
      color = color.map((c, i) => c + (goal[i] - c) * 0.04);
      gl.uniform1f(uTime, now / 1000 + 20);
      gl.uniform3fv(uColor, color);
      gl.uniform3fv(uBase, root.dataset.theme === "light" ? [0.965, 0.957, 0.98] : [0.043, 0.031, 0.071]);
      gl.drawArrays(gl.TRIANGLES, 0, 3);
    },
  };
})();

function fit() { measure(); light.resize(); place(); light.draw(performance.now()); }
fit();
addEventListener("resize", fit);
themeButton.addEventListener("click", () => light.draw(performance.now()));

let frame = 0;
function tick(now) {
  frame = 0;
  if (!visible) return;
  if (!paused && !resting && !grabbed && now - lastStep > HOLD) go(1);
  if (Math.abs(target - turn) > 0.0005) { turn += (target - turn) * 0.055; place(); }
  light.draw(now);
  frame = requestAnimationFrame(tick);
}
if (!calm) {
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible && !frame) { lastStep = performance.now(); frame = requestAnimationFrame(tick); }
  }).observe(hero);
}
