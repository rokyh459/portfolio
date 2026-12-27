<?php if (!isset($content)) exit; ?>
<svg class="hardware" viewBox="0 0 540 350" fill="none" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
    <defs>
        <linearGradient id="surface" x1="0" y1="1" x2=".82" y2=".1">
            <stop stop-color="#0d1840"/><stop offset=".52" stop-color="#293d74"/><stop offset=".53" stop-color="#425a9c"/><stop offset="1" stop-color="#122548"/>
        </linearGradient>
        <path id="plate" d="M-132 -6 -13 -66 Q0 -72 13 -66 L132 -6 Q144 0 132 6 L13 66 Q0 72 -13 66 L-132 6 Q-144 0 -132 -6Z"/>
    </defs>
    <!-- Platform -->
    <g transform="translate(270 242) scale(1.17)" color="#709eff" stroke="currentColor">
        <?php foreach([[-1,'#70dfff','#ca8fff'],[1,'#9c9aff','#71e5bb']] as [$direction,$upper,$lower]): ?>
        <g transform="scale(<?=$direction?> 1)">
            <g color="<?=$upper?>" stroke="currentColor"><path opacity=".6" d="M134 0H165L191 -17H212"/><circle cx="215" cy="-17" r="3" fill="currentColor"/></g>
            <g color="<?=$lower?>" stroke="currentColor"><path opacity=".6" d="M145 9H171L193 24H202"/><circle cx="205" cy="24" r="2"/></g>
        </g>
        <?php endforeach ?>
        <use href="#plate" y="19" fill="currentColor" opacity=".35" style="filter:blur(8px)"/>
        <path d="M-138 0V14Q-138 19 -130 23L-13 82Q0 89 13 82L130 23Q138 19 138 14V0Z" fill="#091831"/>
        <use href="#plate" fill="url(#surface)" stroke-width="2"/>
        <use href="#plate" fill="currentColor" opacity=".18"/>
        <use href="#plate" transform="scale(.88)" opacity=".6"/>
        <path d="M-118 23 -22 71M118 23 22 71" stroke-width="3"/>
    </g>
    <!-- Web application -->
    <g transform="matrix(1 .5 0 1 252 34)" color="#70dfff" stroke="currentColor" stroke-width="2">
        <rect x="10" y="-10" width="146" height="132" rx="9" fill="#091831"/>
        <rect width="146" height="132" rx="9" fill="url(#surface)"/>
        <path d="M0 23H146" opacity=".7"/>
        <g fill="currentColor" stroke="none"><circle cx="13" cy="12" r="3"/><circle cx="23" cy="12" r="3" opacity=".6"/><circle cx="33" cy="12" r="3" opacity=".35"/></g>
        <path d="M33 47 17 61 33 75M61 47 77 61 61 75M52 41 42 81" stroke="#ecfaff" stroke-width="5"/>
        <path d="M94 47H130M94 61H121M94 75H127" stroke-width="4" opacity=".6"/>
        <rect x="16" y="95" width="114" height="22" rx="5" fill="currentColor" fill-opacity=".18" stroke-width="1.25"/>
    </g>
    <!-- Mobile layout -->
    <g transform="matrix(1 -.5 0 1 158 146)" color="#ca8fff" stroke="currentColor" stroke-width="2">
        <rect x="-8" y="-8" width="58" height="102" rx="9" fill="#091831"/>
        <rect width="58" height="102" rx="9" fill="url(#surface)"/>
        <path d="M23 8H35" stroke-width="3"/>
        <rect x="9" y="18" width="40" height="30" rx="4" fill="currentColor" fill-opacity=".28" stroke-width="1.25"/>
        <path d="M10 60H48M10 70H36" stroke-width="3" opacity=".65"/>
        <rect x="9" y="81" width="40" height="11" rx="4" fill="currentColor" stroke="none"/>
    </g>
    <!-- Database -->
    <g transform="translate(291 236)" color="#71e5bb" stroke="currentColor" stroke-width="1.75">
        <?php foreach([32,16,0] as $y): ?>
        <g transform="translate(0 <?=$y?>)">
            <path d="M-29 0V13A29 13 0 0 0 29 13V0Z" fill="#102a45"/><ellipse rx="29" ry="13" fill="#24506a"/>
            <circle cx="17" cy="17" r="1.5" fill="currentColor"/>
        </g>
        <?php endforeach ?>
    </g>
</svg>
