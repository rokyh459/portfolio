<?php
if (!isset($content)) exit;
$groups = $content['stack'];
$tools = json_decode(file_get_contents(__DIR__.'/tools.json'),true,512,JSON_THROW_ON_ERROR);
$colors = ['#70dfff','#9c9aff','#ca8fff','#71e5bb'];
$symbols = ['panels-top-left','braces','database','terminal'];
?>
<div class="tech-intro">
    <div>
        <small class="kicker">Developer toolkit</small>
        <h1>Technology <em>Stack</em></h1>
        <p>From the first screen to the production server, these are the tools I use to build and run web applications.</p>
    </div>
    <svg class="hardware" viewBox="0 0 540 350" fill="none" stroke-linejoin="round" aria-hidden="true">
        <defs>
            <linearGradient id="surface" x1="0" y1="1" x2=".82" y2=".1">
                <stop stop-color="#0d1840"/><stop offset=".52" stop-color="#293d74"/><stop offset=".53" stop-color="#425a9c"/><stop offset="1" stop-color="#122548"/>
            </linearGradient>
            <path id="plate" d="M-132 -6 -13 -66 Q0 -72 13 -66 L132 -6 Q144 0 132 6 L13 66 Q0 72 -13 66 L-132 6 Q-144 0 -132 -6Z"/>
        </defs>
        <?php for ($i=3;$i>=0;$i--): ?>
        <g class="layer" data-layer="<?=$i?>" transform="translate(270 <?=91+51*$i?>)" color="<?=$colors[$i]?>">
            <g class="chip" stroke="currentColor">
                <?php foreach([-1,1] as $direction): ?>
                <g transform="scale(<?=$direction?> 1)">
                    <path opacity=".6" d="M134 0H177L203 -17H244M145 7H185L209 21H225"/>
                    <circle cx="245" cy="-17" r="3" fill="currentColor"/>
                    <circle cx="226" cy="21" r="2"/>
                </g>
                <?php endforeach ?>
                <use href="#plate" y="19" fill="currentColor" opacity=".35" style="filter:blur(8px)"/>
                <path d="M-138 0V14Q-138 19 -130 23L-13 82Q0 89 13 82L130 23Q138 19 138 14V0Z" fill="#091831"/>
                <use href="#plate" fill="url(#surface)" stroke-width="2"/>
                <use href="#plate" fill="currentColor" opacity=".18"/>
                <use href="#plate" transform="scale(.86)" opacity=".65"/>
                <path d="M-118 23 -22 71M118 23 22 71" stroke-width="3"/>
                <path d="M40 67 85 44" stroke-width="3" stroke-dasharray="3 6"/>
                <?php if ($i===0): ?>
                    <path d="M-21 -11 -45 1 -21 13 M21 -11 45 1 21 13 M11 -20 -11 22" stroke="#ecfaff" stroke-width="6" stroke-linecap="round"/>
                <?php endif ?>
            </g>
        </g>
        <?php endfor ?>
    </svg>
</div>
<div class="tech-tabs" hidden role="group" aria-label="Filter technologies">
    <button aria-pressed="true">All tools</button>
    <?php foreach(array_keys($groups) as $i=>$label): ?>
    <button aria-pressed="false"><?php icon($symbols[$i]??'box') ?><?=e($label)?></button>
    <?php endforeach ?>
</div>
<div class="tech-grid">
    <?php foreach(array_values($groups) as $i=>$group): foreach($group as $name):
        [$symbol,$color,$purpose]=$tools[$name]??['box','#86acff',array_keys($groups)[$i]];
    ?>
    <article data-group="<?=$i?>" style="--tool:<?=e($color)?>">
        <span class="tool-icon"><?php icon($symbol) ?></span>
        <div><h2><?=e($name)?></h2><p><?=e($purpose)?></p></div>
    </article>
    <?php endforeach; endforeach ?>
</div>
<section class="stack-example">
    <small class="kicker">In practice</small>
    <h2>Inside <em>HelpDX</em></h2>
    <p>My support platform brings customer requests and help articles together. Here’s how the application fits together.</p>
    <ol>
        <li><?php icon('ticket') ?><span>Customer request</span><strong>Support ticket</strong></li>
        <li><?php icon('braces') ?><span>Application logic</span><strong>Laravel &amp; PHP</strong></li>
        <li><?php icon('database') ?><span>Data storage</span><strong>MySQL</strong></li>
    </ol>
    <a class="link" href="projects/helpdx">Explore HelpDX <?php icon('arrow-up-right') ?></a>
</section>
