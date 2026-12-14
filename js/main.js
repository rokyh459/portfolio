document.addEventListener("DOMContentLoaded", () => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduced = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const finePointer = matchMedia("(hover: hover) and (pointer: fine)").matches;
  const root = document.documentElement;

  /* ---------- Loader ---------- */
  const loader = $(".loader");
  const count = $(".loader-count");
  document.body.classList.add("loading");
  const finishLoad = () => {
    loader.classList.add("done");
    document.body.classList.remove("loading");
    document.body.classList.add("ready");
    setTimeout(() => loader.remove(), 1100);
  };
  if (reduced) {
    finishLoad();
  } else {
    let n = 0;
    const tick = setInterval(() => {
      n = Math.min(100, n + Math.ceil(Math.random() * 12));
      count.textContent = n;
      if (n >= 100) { clearInterval(tick); setTimeout(finishLoad, 200); }
    }, 45);
  }

  /* ---------- Theme ---------- */
  $(".theme-toggle").addEventListener("click", () => {
    const next = root.getAttribute("data-theme") === "light" ? "dark" : "light";
    root.setAttribute("data-theme", next);
    localStorage.setItem("theme", next);
    $('meta[name="theme-color"]').setAttribute("content", next === "light" ? "#f7f5f0" : "#07070a");
  });

  /* ---------- Mobile nav ---------- */
  const navToggle = $(".nav-toggle");
  const navLinks = $(".nav-links");
  const setNav = (open) => {
    navLinks.classList.toggle("is-open", open);
    navToggle.setAttribute("aria-expanded", String(open));
    navToggle.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
  };
  navToggle.addEventListener("click", () => setNav(!navLinks.classList.contains("is-open")));
  $$("a", navLinks).forEach((a) => a.addEventListener("click", () => setNav(false)));
  document.addEventListener("keydown", (e) => e.key === "Escape" && setNav(false));

  /* ---------- Scroll: progress, hide header, active link, timeline fill ---------- */
  const progress = $(".progress");
  const header = $(".site-header");
  const timeline = $(".timeline");
  let lastY = 0;
  const onScroll = () => {
    const y = scrollY;
    const max = document.documentElement.scrollHeight - innerHeight;
    progress.style.transform = `scaleX(${max > 0 ? y / max : 0})`;
    header.classList.toggle("hide", y > lastY && y > 300 && !navLinks.classList.contains("is-open"));
    lastY = y;
    if (timeline) {
      const r = timeline.getBoundingClientRect();
      const pct = Math.max(0, Math.min(1, (innerHeight * 0.6 - r.top) / r.height));
      timeline.style.setProperty("--fill", `${pct * 100}%`);
    }
  };
  addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  const sections = $$("main section[id]");
  const links = $$(".nav-links a");
  const spy = new IntersectionObserver(
    (entries) => entries.forEach((e) => {
      if (!e.isIntersecting) return;
      links.forEach((l) => l.classList.toggle("active", l.getAttribute("href") === `#${e.target.id}`));
    }),
    { rootMargin: "-45% 0px -50% 0px" }
  );
  sections.forEach((s) => spy.observe(s));

  /* ---------- Reveal + counters ---------- */
  const animateCount = (el) => {
    const to = +el.dataset.to;
    const suffix = el.dataset.suffix || "";
    if (reduced) { el.textContent = to + suffix; return; }
    const start = performance.now();
    const step = (t) => {
      const p = Math.min(1, (t - start) / 1400);
      el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))) + suffix;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  // stagger siblings
  $$(".bento, .projects, .services, .timeline").forEach((g) =>
    $$(".reveal", g).forEach((el, i) => el.style.setProperty("--d", `${(i % 4) * 0.08}s`))
  );
  const reveals = $$(".reveal");
  if (reduced || !("IntersectionObserver" in window)) {
    reveals.forEach((el) => el.classList.add("is-visible"));
    $$(".count").forEach(animateCount);
  } else {
    const io = new IntersectionObserver(
      (entries) => entries.forEach((e) => {
        if (!e.isIntersecting) return;
        e.target.classList.add("is-visible");
        $$(".count", e.target).forEach(animateCount);
        io.unobserve(e.target);
      }),
      { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
    );
    reveals.forEach((el) => io.observe(el));
  }

  /* ---------- Typing effect ---------- */
  const typed = $("#typing-text");
  const phrases = ["Laravel products", "SaaS platforms", "admin dashboards", "REST APIs", "web applications"];
  if (!reduced && typed) {
    let p = 0, c = phrases[0].length, deleting = true;
    const loop = () => {
      const word = phrases[p];
      c += deleting ? -1 : 1;
      typed.textContent = word.slice(0, c) || "​";
      let delay = deleting ? 45 : 85;
      if (!deleting && c === word.length) { deleting = true; delay = 1800; }
      else if (deleting && c === 0) { deleting = false; p = (p + 1) % phrases.length; delay = 300; }
      setTimeout(loop, delay);
    };
    setTimeout(loop, 2600);
  }

  /* ---------- Project filter ---------- */
  const filters = $$(".filter");
  const projects = $$(".project");
  filters.forEach((btn) =>
    btn.addEventListener("click", () => {
      filters.forEach((b) => { b.classList.toggle("is-active", b === btn); b.setAttribute("aria-selected", String(b === btn)); });
      const f = btn.dataset.filter;
      projects.forEach((card) => {
        const show = f === "all" || card.dataset.cat.split(" ").includes(f);
        card.classList.toggle("is-hidden", !show);
        if (show) { card.classList.remove("is-visible"); requestAnimationFrame(() => card.classList.add("is-visible")); }
      });
    })
  );

  /* ---------- Pointer effects (desktop only) ---------- */
  if (finePointer && !reduced) {
    const glow = $(".cursor-glow");
    addEventListener("pointermove", (e) => {
      glow.style.transform = `translate3d(${e.clientX}px, ${e.clientY}px, 0)`;
    }, { passive: true });

    // spotlight on cards
    $$(".spot").forEach((el) =>
      el.addEventListener("pointermove", (e) => {
        const r = el.getBoundingClientRect();
        el.style.setProperty("--mx", `${e.clientX - r.left}px`);
        el.style.setProperty("--my", `${e.clientY - r.top}px`);
      })
    );

    // magnetic buttons
    $$(".magnetic").forEach((el) => {
      el.addEventListener("pointermove", (e) => {
        const r = el.getBoundingClientRect();
        el.style.setProperty("--x", `${(e.clientX - r.left - r.width / 2) * 0.25}px`);
        el.style.setProperty("--y", `${(e.clientY - r.top - r.height / 2) * 0.35}px`);
      });
      el.addEventListener("pointerleave", () => { el.style.setProperty("--x", "0px"); el.style.setProperty("--y", "0px"); });
    });

    // 3D tilt portrait
    const tilt = $(".tilt");
    if (tilt) {
      tilt.addEventListener("pointermove", (e) => {
        const r = tilt.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        tilt.style.transform = `perspective(900px) rotateY(${x * 12}deg) rotateX(${-y * 12}deg)`;
      });
      tilt.addEventListener("pointerleave", () => (tilt.style.transform = ""));
    }
  }

  /* ---------- Copy email ---------- */
  const toast = $(".toast");
  const showToast = (msg) => {
    toast.textContent = msg;
    toast.classList.add("show");
    clearTimeout(showToast.t);
    showToast.t = setTimeout(() => toast.classList.remove("show"), 2200);
  };
  const copyBtn = $(".copy-email");
  copyBtn.addEventListener("click", async () => {
    const email = copyBtn.dataset.email;
    try {
      await navigator.clipboard.writeText(email);
      copyBtn.querySelector(".copy-label").textContent = "Copied ✓";
      showToast("Email copied to clipboard");
      setTimeout(() => (copyBtn.querySelector(".copy-label").textContent = "Copy"), 2000);
    } catch {
      location.href = `mailto:${email}`;
    }
  });

  /* ---------- Contact form ---------- */
  const form = $(".contact-form");
  const status = $("#form-status");
  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const data = new FormData(form);
    // Fallback: no Formspree ID configured -> open mail client with the message
    if (form.action.includes("YOUR_FORM_ID")) {
      const body = `${data.get("message")}\n\n— ${data.get("name")} (${data.get("email")})`;
      location.href = `mailto:mdrokeyhossian@gmail.com?subject=${encodeURIComponent("Project inquiry from " + data.get("name"))}&body=${encodeURIComponent(body)}`;
      return;
    }
    status.textContent = "Sending…";
    try {
      const res = await fetch(form.action, { method: "POST", body: data, headers: { Accept: "application/json" } });
      if (!res.ok) throw new Error();
      form.reset();
      status.textContent = "Thanks! I'll get back to you within 24 hours.";
      showToast("Message sent 🎉");
    } catch {
      status.textContent = "Something went wrong. Please email me directly.";
    }
  });

  /* ---------- Footer: year + Dhaka local time ---------- */
  $("#year").textContent = new Date().getFullYear();
  const timeEl = $("#local-time");
  const updateTime = () => {
    timeEl.textContent = "Dhaka · " + new Intl.DateTimeFormat("en-GB", { timeZone: "Asia/Dhaka", hour: "2-digit", minute: "2-digit" }).format(new Date());
  };
  updateTime();
  setInterval(updateTime, 30000);
});
