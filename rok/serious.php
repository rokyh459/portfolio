<?php if (!isset($projects)) exit; ?>
<div class="dev-copy ember">
    <div class="ember-stage">
        <div class="ember-copy">
            <div class="ember-label">Full stack developer &amp; AI enthusiast</div>
            <h1>Building AI<br>solutions that<br><span>create real impact.</span></h1>
            <p>I build modern web applications, AI-powered tools and digital experiences that solve real-world problems.</p>
            <div class="ember-actions">
                <a href="projects">View my work <?php icon('arrow-up-right') ?></a>
                <a download href="assets/Roky-Hossain.pdf">Download resume <?php icon('download') ?></a>
            </div>
        </div>
        <div class="ember-picture" role="img" aria-label="Roky Hossain in a black hoodie"></div>
        <a class="ember-chip ai" href="technologies"><?php icon('brain') ?>AI<br>Enthusiast<?php icon('arrow-up-right') ?></a>
        <a class="ember-chip full" href="services"><?php icon('code-xml') ?>Full Stack<br>Developer<?php icon('arrow-up-right') ?></a>
        <a class="ember-chip solve" href="about"><?php icon('braces') ?>Problem<br>Solver<?php icon('arrow-up-right') ?></a>
    </div>
    <div class="ember-stats">
        <?php foreach([['code-xml',count($projects),'Projects featured'],['circle-user-round',(date('Y')-2022).'+','Years experience'],['rocket','5+','Technologies'],['star','100%','Dedication']] as [$glyph,$value,$label]): ?>
        <div><?php icon($glyph) ?><span><b><?=e($value)?></b><?=e($label)?></span></div>
        <?php endforeach ?>
    </div>
    <div class="ember-base">
        <a href="#selected"><?php icon('mouse') ?> Scroll to explore</a>
        <a href="technologies">Tech I work with <b>PHP</b><b>JS</b><b>SQL</b><b>TS</b><b>Rust</b><?php icon('ellipsis') ?></a>
    </div>
</div>
