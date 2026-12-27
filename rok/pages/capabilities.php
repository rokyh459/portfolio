<?php
if (!isset($content)) exit;
$tones = ['#709eff','#bc8aff','#53dacf','#ff9c78','#ec88d9','#70bbff','#a293ff','#75dba0'];
$phases = [
    ['compass','I map out who will use your product, what they need to do and which features matter most for launch. We agree on priorities before committing to a schedule.','A project brief, scope and milestone plan'],
    ['pen-tool','I sketch the main screens, then connect them into a prototype. You can try the core tasks on desktop and mobile and flag anything that feels unclear.','A clickable prototype and responsive layouts'],
    ['code-xml','I build the application in small releases, connecting the interface to the database and APIs. You can review working features as each milestone is ready.','A working application on a staging server'],
    ['scan-line','I test the main user journeys, permissions and error states across screen sizes. We review the release together and address outstanding issues.','A tested release and a checklist of results'],
    ['rocket','I configure the production environment, deploy the approved build and check the live workflows. I walk you through the controls you’ll use day to day.','A live product and handover notes'],
    ['heart-pulse','After launch, I investigate issues, review performance and prioritize improvements based on feedback. We agree on the support schedule that fits your team.','An ongoing maintenance and update plan'],
];
?>
<div class="page-intro">
    <div>
        <small class="kicker">Capabilities</small>
        <h1>Development <em>Services</em></h1>
        <p>From the first idea to a live product, I design, build and maintain web applications around the way your business works.</p>
        <a class="link" href="#process">How I work <?php icon('arrow-down') ?></a>
    </div>
    <?php require __DIR__.'/service-hero.php' ?>
</div>
<div class="catalog">
<?php foreach($content['services'] as $i=>[$symbol,$title,$copy,$features]): ?>
    <a class="offering" style="--glow:<?=$tones[$i%count($tones)]?>" href="start-project?service=<?=rawurlencode($title)?>">
        <div class="offer-top"><span><?php icon($symbol) ?></span><?php icon('arrow-up-right') ?></div>
        <?php require __DIR__.'/service-art.php' ?>
        <h2><?=e($title)?></h2>
        <p><?=e($copy)?></p>
        <div class="deliverables"><?php foreach(explode(',',$features) as $tag): ?>
            <span><?php icon('check') ?><?=e($tag)?></span>
        <?php endforeach ?></div>
    </a>
<?php endforeach ?>
</div>
<section id="process" aria-labelledby="process-title">
    <small class="kicker">From brief to launch</small>
    <h2 id="process-title">My <em>Process</em></h2>
    <div class="process-layout">
        <div class="phase-list" hidden aria-label="Development stages">
        <?php foreach($content['steps'] as $i=>$step): ?>
            <button aria-label="<?=e(($i+1).' · '.$step)?>" aria-controls="phase-<?=$i?>" aria-pressed="<?=$i===0?'true':'false'?>">
                <span><?=sprintf('%02d',$i+1)?></span><b style="font-weight:inherit"><?=e($step)?></b><?php icon('arrow-right') ?>
            </button>
        <?php endforeach ?>
        </div>
        <div class="phase-stack" aria-live="polite">
        <?php foreach($content['steps'] as $i=>$step): [$symbol,$detail,$output]=$phases[$i]; ?>
            <article class="phase" id="phase-<?=$i?>" style="--glow:<?=$tones[$i]?>">
                <div class="phase-head">
                    <span><?php icon($symbol) ?></span>
                    <small>Step <?=sprintf('%02d',$i+1)?> / <?=sprintf('%02d',count($phases))?></small>
                </div>
                <h3><?=e($step)?></h3><p><?=e($detail)?></p>
                <div class="outcome"><small>What you get</small><?=e($output)?></div>
            </article>
        <?php endforeach ?>
        </div>
    </div>
</section>
