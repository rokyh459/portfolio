<?php if (!isset($page)) exit; ?>
<svg class="flotilla" aria-hidden="true" viewBox="0 0 2400 1200" preserveAspectRatio="none" stroke="none">
    <defs>
        <linearGradient id="linen" x2="1" y2=".25">
            <stop stop-color="#fff9dd"/>
            <stop offset=".63" stop-color="#e7edff"/>
            <stop offset="1" stop-color="#9daecf"/>
        </linearGradient>
        <g id="sailboat">
            <path d="M-4 -78 -4 -9" stroke="#111a32" stroke-width="2.3"/>
            <path fill="#ff945b" d="M-5 -78 -22 -73 -5 -70Z"/>
            <path fill="url(#linen)" d="M-7 -70 Q-15 -38 -40 -17 Q-23 -20 -7 -15Z"/>
            <path fill="currentColor" d="M0 -68 Q29 -52 35 -19 Q15 -22 0 -14 Q7 -39 0 -68Z"/>
            <path d="M2 -62 Q17 -44 18 -21" stroke="#172741" stroke-opacity=".22" stroke-width="1" fill="none"/>
            <path fill="#0a1429" d="M-51 -17 Q-7 -5 51 -19 Q39 0 23 0 H-24 Q-42 -1 -51 -17Z"/>
            <path d="M-48 -15 Q-5 -2 48 -17" fill="none" stroke="#e69b5d" stroke-width="2.6"/>
        </g>
    </defs>
    <?php foreach ([[1615,951,.27],[1865,945,-.24],[1740,970,.39]] as $i=>[$x,$y,$scale]): ?>
    <g transform="translate(<?=$x?> <?=$y?>) scale(<?=$scale?> <?=abs($scale)?>)">
        <g class="sailing" style="--delay:<?=$i * -4?>s">
            <g class="ripples" fill="none" stroke-linecap="round">
                <path d="M-40 3H36M-24 8H19" stroke="#081932" stroke-width="4" opacity=".58"/>
                <path d="M-29 11H-6M-23 17H-8M-15 22H-9" stroke="#fff" stroke-width="2.5" opacity=".55"/>
                <path d="M3 11H28M8 16H21M4 21H17M8 27H14" stroke="currentColor" stroke-width="3" opacity=".56"/>
            </g>
            <g class="rock"><use href="#sailboat"/></g>
        </g>
    </g>
    <?php endforeach ?>
</svg>
