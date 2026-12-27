<?php if (!isset($projects)) exit; ?>
<div class="dev-copy pro-hero" id="pro-hero">
    <script>
        // Hold the name and portrait back so they can form from dust. CSS reveals them if the script fails.
        if (document.documentElement.classList.contains('dev') && !matchMedia('(prefers-reduced-motion: reduce)').matches)
            document.currentScript.parentElement.classList.add('dust-wait');
    </script>
    <div class="pro-heading">
        <a class="pro-pill" href="services"><i></i> <b>RokByte</b> <span>Developer since 2022</span></a>
        <h1 data-dust>Roky <span>Hossain</span></h1>
        <div class="pro-role" data-dust><span>Full Stack</span> <span>Developer</span></div>
    </div>
    <div class="pro-stage">
        <div class="pro-photo" data-dust>
            <img class="portrait-dark" width="1024" height="1536" src="<?=e($config['hero_image'])?>" alt="Roky Hossain">
            <img class="portrait-light" width="1024" height="1536" src="<?=e($config['hero_image_light'])?>" alt="Roky Hossain">
        </div>
        <a class="pixel-pal" href="contact" aria-label="Say hi to Roky">
            <span>Hi!</span>
            <svg viewBox="0 0 16 17" aria-hidden="true" shape-rendering="crispEdges">
                <path fill="#ff650e" d="M5 1h6v3h2v4h3v3h-3v5h-2v-5H5v5H3v-5H0V8h3V4h2Z"/>
                <path fill="#18110e" d="M6 4h1v2H6zm3 0h1v2H9z"/>
            </svg>
        </a>
        <a class="pro-available" href="start-project"><i></i> Available for new projects</a>
        <a class="pro-proof" href="technologies">
            <span class="pro-stack" aria-hidden="true">
                <?php foreach (require __DIR__.'/tech-logos.php' as $name => [$circle, $color, $path]): ?>
                <svg viewBox="0 0 40 40"><title><?=e($name)?></title><circle cx="20" cy="20" r="20" fill="<?=$circle?>"/><path transform="translate(9.2 9.2) scale(.9)" fill="<?=$color?>" d="<?=$path?>"/></svg>
                <?php endforeach ?>
            </span>
            <span><b>Laravel, PHP, Rust, Node.js, Next.js, React, Vue</b>and whatever else your project needs.</span>
        </a>
        <a class="pro-scroll" href="#selected">Scroll</a>
        <div class="pro-story">
            <p>I build any kind of website or web app, from business sites and online stores to SaaS platforms and AI tools. I work with clients anywhere in the world.</p>
            <a class="pro-start" href="start-project"><?php icon('arrow-right') ?> Start a project</a>
        </div>
        <span class="pro-date">Portfolio ’22 — ’<?=date('y')?></span>
    </div>
</div>
