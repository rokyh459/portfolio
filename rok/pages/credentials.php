<?php
if (!isset($content)) exit;
$studies = [
    ['BSc in Computer Science & Engineering','Dhaka International University','#69d7ff','Degree'],
    ['Diploma in Engineering','Chapai Nawabganj Polytechnic Institute','#b397ff','Diploma'],
    ['HSC in Business Studies','Higher Secondary Certificate','#59e2c6','Higher secondary']
];
$reasons = [
    ['blocks','I design around your team’s daily tasks and the tools you already use.'],
    ['code-xml','I keep code organized and document the parts your team will need to change.'],
    ['monitor-smartphone','I test key workflows on small screens as well as full desktop layouts.'],
    ['gauge','I check slow queries, page weight and loading times before launch.'],
    ['shield-check','I validate input and check permissions for each protected action.'],
    ['layers','I separate features so new ones can be added without rewriting the whole application.'],
    ['messages-square','You get regular progress updates and working features to review.'],
    ['calendar-check','We agree on milestones up front and discuss any risks to the schedule early.']
];
?>
<section class="qualifications" id="education">
    <small class="kicker">Academic background</small>
    <h2>My <em>education</em></h2>
    <div class="study-grid">
    <?php foreach ($studies as $i=>[$title,$school,$tone,$level]): ?>
        <article style="--tone:<?=$tone?>">
            <div class="study-art">
                <svg aria-hidden="true" viewBox="0 0 160 128" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round">
                    <defs>
                        <linearGradient id="glass<?=$i?>" x2=".65" y2="1">
                            <stop stop-color="#fff"/><stop offset=".23" stop-color="currentColor"/>
                            <stop offset=".56" stop-color="currentColor" stop-opacity=".35"/><stop offset="1" stop-color="#334488" stop-opacity=".65"/>
                        </linearGradient>
                    </defs>
                    <ellipse cx="80" cy="103" rx="72" ry="17" opacity=".25"/>
                    <ellipse cx="80" cy="103" rx="54" ry="12" opacity=".46"/>
                    <g fill="url(#glass<?=$i?>)">
                    <?php if($i===0): ?>
                        <path d="M39 56V84Q80 117 121 84V56Z"/>
                        <path d="M11 43V49L80 83 149 49V43Z"/>
                        <path d="M11 43 80 10 149 43 80 77Z"/>
                        <path d="M80 43 133 52V87" fill="none" stroke="#fff" stroke-width="2"/>
                        <circle cx="80" cy="43" r="4"/><path d="M133 79 128 95 138 95Z"/>
                    <?php elseif($i===1): ?>
                        <path d="M16 31 80 45 144 31V92Q109 90 80 106Q51 90 16 92Z"/>
                        <path d="M24 20Q59 17 80 38V98Q57 79 24 81Z"/>
                        <path d="M136 20Q101 17 80 38V98Q103 79 136 81Z"/>
                        <path stroke="#fff" opacity=".8" fill="none" d="M35 38Q55 38 70 50M35 51Q55 51 70 63M35 64Q55 64 70 76M125 38Q105 38 90 50M125 51Q105 51 90 63"/>
                    <?php else: ?>
                        <path d="M22 104V64L46 54V104ZM62 104V42L88 32V104ZM104 104V24L130 14V104Z"/>
                        <path d="M46 54 55 60V104H46ZM88 32 97 38V104H88ZM130 14 139 20V104H130Z"/>
                        <path d="M18 47 61 12 56 29M61 12 44 13" fill="none" stroke-width="3"/>
                    <?php endif ?>
                    </g>
                </svg>
            </div>
            <div class="study-text">
                <small><?=e($level)?></small>
                <?php if(!$i): ?><span><?php icon('check') ?> Completed</span><?php endif ?>
                <h3><?=e($title)?></h3><p><?=e($school)?></p>
            </div>
        </article>
    <?php endforeach ?>
    </div>
</section>
<section class="reasons">
    <small class="kicker">Working together</small>
    <h2>Why choose <em>RokByte?</em></h2>
    <div class="reason-grid">
    <?php foreach ($content['benefits'] as $i=>$title): [$symbol,$copy]=$reasons[$i]; ?>
        <article style="--tone:<?=$studies[$i%3][2]?>">
            <span><?php icon($symbol) ?></span>
            <h3><?=e($title)?></h3>
            <p><?=e($copy)?></p>
        </article>
    <?php endforeach ?>
    </div>
</section>
