<?php
if (!isset($p,$heading)) exit;
$id = 'art-'.(int)$p['id'];
$shape = projectShape($p['slug']);
?>
<article class="project-tile" data-category="<?=e($p['category'])?>" style="--hue:<?=e($p['accent']??'#84aaff')?>">
    <a class="cover-link" href="<?=urlFor($p)?>">
        <div class="cover-label">
            <small><?=e($p['category'])?></small>
            <<?=$heading?>><?=e($p['title'])?></<?=$heading?>>
        </div>
        <svg class="sculpture" viewBox="-48 -40 300 300" aria-hidden="true">
            <defs>
                <linearGradient id="<?=$id?>-glass" x1=".15" y1="0" x2=".75" y2="1">
                    <stop stop-color="white"/>
                    <stop offset=".22" stop-color="currentColor"/>
                    <stop offset=".45" stop-color="currentColor" stop-opacity=".58"/>
                    <stop offset=".48" stop-color="white" stop-opacity=".55"/>
                    <stop offset=".66" stop-color="currentColor" stop-opacity=".75"/>
                    <stop offset="1" stop-color="#100c44" stop-opacity=".68"/>
                </linearGradient>
                <path id="<?=$id?>" fill-rule="evenodd" d="<?=$shape?>"/>
            </defs>
            <g transform="rotate(12 100 100) skewY(-6) translate(0 10)">
                <?php for($layer=22;$layer>0;$layer-=2): ?>
                    <use href="#<?=$id?>" x="<?=$layer?>" y="<?=$layer*.36?>" fill="#100e35" stroke="currentColor" stroke-opacity=".55" stroke-width="2.3"/>
                <?php endfor ?>
                <use href="#<?=$id?>" fill="url(#<?=$id?>-glass)" stroke="white" stroke-opacity=".82" stroke-width="2"/>
            </g>
        </svg>
        <span class="open-project"><?php icon('arrow-up-right') ?></span>
    </a>
    <div class="project-info">
        <div class="credit"><?=e($p['status'])?></div>
        <p><?=e($p['description'])?></p>
        <details>
            <summary>Features &amp; stack</summary>
            <ul><?php foreach ($p['features'] as $feature): ?><li><?=e($feature)?></li><?php endforeach ?></ul>
            <?php tags($p['technologies']) ?>
        </details>
        <div class="project-actions"><a href="<?=urlFor($p)?>">View <?=e($p['title'])?> <?php icon('arrow-right') ?></a><?php links($p) ?></div>
    </div>
</article>
