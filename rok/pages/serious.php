<?php if (!isset($projects)) exit; ?>
<div class="dev-copy pro-hero">
    <div class="pro-heading">
        <a class="pro-pill" href="about"><i></i> RokByte <span>·</span> Developer since 2022</a>
        <h1>Roky <span>Hossain</span></h1>
        <div class="pro-role"><span>Full Stack</span> <span>Developer</span></div>
    </div>
    <div class="pro-stage">
        <div class="pro-photo">
            <img class="portrait-dark" width="1024" height="1536" src="<?=e($config['hero_image'])?>" alt="Roky Hossain">
            <img class="portrait-light" width="1024" height="1536" src="<?=e($config['hero_image_light'])?>" alt="Roky Hossain">
            <a class="pixel-pal" href="contact" aria-label="Say hi to Roky">
                <span>Hi!</span>
                <svg viewBox="0 0 16 17" aria-hidden="true" shape-rendering="crispEdges">
                    <path fill="#ff650e" d="M5 1h6v3h2v4h3v3h-3v5h-2v-5H5v5H3v-5H0V8h3V4h2Z"/>
                    <path fill="#18110e" d="M6 4h1v2H6zm3 0h1v2H9z"/>
                </svg>
            </a>
        </div>
        <a class="pro-pill pro-available" href="start-project"><i></i> Available for new projects</a>
        <div class="pro-story">
            <p>I build Laravel web apps and AI tools for businesses, from streaming platforms to customer support systems.</p>
            <a href="projects">Explore my work <span>↗</span></a>
        </div>
        <a class="pro-proof" href="technologies"><strong aria-hidden="true">&lt;/&gt;</strong><span><b>Laravel, PHP &amp; Next.js</b>Explore my tech stack ↗</span></a>
        <a class="pro-scroll" href="#selected">Scroll ↓</a>
        <span class="pro-date">Portfolio ’22 — ’<?=date('y')?></span>
    </div>
    <div class="pro-dock" role="navigation" aria-label="Portfolio shortcuts">
        <a href="#top" aria-label="Home">RH.</a><a href="about">About</a><a href="#selected">Work</a><a href="services">Services</a><a href="contact">Contact ↗</a>
    </div>
</div>
