<?php if (!isset($i)) exit; ?>
<svg class="service-art" viewBox="-100 -100 200 200" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round">
<defs>
    <linearGradient id="facet<?=$i?>" x2=".8" y2="1">
        <stop stop-color="currentColor" stop-opacity=".96"/>
        <stop offset=".5" stop-color="currentColor" stop-opacity=".33"/>
        <stop offset="1" stop-color="currentColor" stop-opacity=".06"/>
    </linearGradient>
    <g id="box<?=$i?>" fill="url(#facet<?=$i?>)">
        <path d="M-26 -13 0 -26 26 -13 0 0Z"/><path d="M-26 -13 0 0V30L-26 17Z"/><path d="M26 -13 0 0V30L26 17Z"/>
    </g>
</defs>
<g fill="url(#facet<?=$i?>)">
<?php switch($i): case 0: ?>
    <?php foreach ([34,0,-34] as $y): ?>
        <g transform="translate(0 <?=$y?>)"><path d="M-72 0 0 -35 72 0 0 35Z"/><path d="M-72 0 0 35 72 0V8L0 43 -72 8Z"/></g>
    <?php endforeach ?>
    <path d="M-14 -41 -28 -34 -14 -27M14 -41 28 -34 14 -27M5 -46 -5 -22" fill="none" stroke-width="3"/>
<?php break; case 1: ?>
    <?php foreach([[0,-11],[-35,6],[35,6],[0,24],[0,-54]] as [$x,$y]): ?>
        <use href="#box<?=$i?>" x="<?=$x?>" y="<?=$y?>"/>
    <?php endforeach ?>
<?php break; case 2: ?>
    <circle r="34"/><g fill="none"><?php foreach([0,60,120] as $a): ?><ellipse rx="79" ry="29" transform="rotate(<?=$a?>)"/><?php endforeach ?></g>
    <circle cx="78" cy="0" r="6" fill="currentColor"/><circle cx="-39" cy="-68" r="5" fill="currentColor"/>
<?php break; case 3: ?>
    <path d="M-53 -28 31 -46 55 -30 58 47 -42 66 -60 47Z"/><path d="M-42 66 -39 -12 55 -30 58 47Z"/><path d="M-53 -28 -39 -12M-14 -17V-36Q-14 -86 23 -66Q36 -59 36 -27" stroke-width="4" fill="none"/>
    <path d="M-8 22 5 33 25 0" stroke-width="4" fill="none"/>
<?php break; case 4: ?>
    <path d="M-50 -32 0 1 50 -32M-50 33 0 1 50 33" fill="none" stroke-dasharray="4 4" stroke-width="3"/>
    <?php foreach([[-55,-36],[55,-36],[55,36],[-55,36],[0,0]] as [$x,$y]): ?><use href="#box<?=$i?>" x="<?=$x?>" y="<?=$y?>"/><?php endforeach ?>
<?php break; case 5: ?>
    <?php foreach([26,-8,-42] as $y): ?><g transform="translate(0 <?=$y?>)"><path d="M-57 0V25A57 19 0 0 0 57 25V0A57 19 0 0 1 -57 0Z"/><ellipse rx="57" ry="19"/><circle cx="36" cy="27" r="2" fill="currentColor"/></g><?php endforeach ?>
<?php break; case 6: ?>
    <?php foreach([22,52,88,125] as $j=>$height): ?><g transform="translate(<?=$j*36-54?> <?=52-$height?>)"><path d="M-14 0 0 -7 14 0 0 7Z"/><path d="M-14 0 0 7 14 0V<?=$height?>l-14 7 -14 -7Z"/><path d="M0 7v<?=$height?>"/></g><?php endforeach ?>
<?php break; default: ?>
    <circle r="66" stroke-dasharray="2 5" stroke-width="5" fill="none"/>
    <path d="M-49 34A60 60 0 1 1 49 34L33 23A40 40 0 1 0 -33 23Z"/>
    <path d="M-7 -5 39 -37 6 7Z"/><circle r="9" fill="currentColor"/>
<?php endswitch ?>
</g></svg>
