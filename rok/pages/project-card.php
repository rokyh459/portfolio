<?php
if (!isset($p,$heading)) exit;
$id = 'art-'.(int)$p['id'];
$art = [
    'flixoo' => 'M47 24 Q27 13 27 39 V161 Q27 186 50 174 L158 115 Q184 100 158 85Z M72 77 V124 L115 100Z',
    'atlas' => 'M100 186 C87 168 28 111 28 78 A72 72 0 1 1 172 78 C172 111 113 168 100 186Z M100 44 A34 34 0 1 0 100 112 A34 34 0 1 0 100 44Z',
    'academy' => 'M4 72 L100 24 196 72 100 120Z M42 111 L100 141 158 111 V147 Q100 195 42 147Z M176 101 L187 95 V150 H176Z',
    'insight-crm' => 'M20 117 L60 103 V176 L20 188Z M80 77 L120 63 V156 L80 169Z M140 31 L180 17 V136 L140 149Z',
    'neoflex' => 'M12 40 Q12 28 24 28 H176 Q188 28 188 40 V160 Q188 172 176 172 H24 Q12 172 12 160Z M77 66 V134 L134 100Z M26 44H47V64H26Z M26 90H47V110H26Z M26 136H47V156H26Z M153 44H174V64H153Z M153 90H174V110H153Z M153 136H174V156H153Z',
    'helpdx' => 'M100 16 C-2 16 -13 118 54 147 L40 184 97 160 C213 160 217 16 100 16Z M47 79H69V101H47Z M89 79H111V101H89Z M131 79H153V101H131Z'
];
$shape = $art[$p['slug']] ?? 'M100 12 188 100 100 188 12 100Z M100 75 75 100 100 125 125 100Z';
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
