<?php if (!isset($page)) exit; ?>
<div class="faq-hero">
    <svg class="signal" viewBox="0 0 1200 320" preserveAspectRatio="none" aria-hidden="true">
        <?php for($i=0;$i<28;$i++): ?>
        <path d="M-10 <?=80+5*$i?> C200 <?=350-6*$i?> 300 <?=20+10*$i?> 600 200 S980 <?=340-11*$i?> 1210 <?=64+6*$i?>"/>
        <?php endfor ?>
    </svg>
    <small class="kicker">Frequently asked questions</small>
    <h1>How can I <em>help?</em></h1>
    <div class="faq-search" hidden>
        <?php icon('search') ?>
        <input type="search" id="lookup" aria-label="Search questions and answers" placeholder="Search pricing, timelines, support…" autocomplete="off">
    </div>
</div>
<div class="faq-layout">
    <div class="faq-sidebar">
        <div id="topics" hidden>
        <?php foreach (array_unique(['All questions',...array_map(fn($q)=>$q[2]??'General',faqItems())]) as $i=>$topic): ?>
        <button aria-pressed="<?=$i?'false':'true'?>" data-filter="<?=$i?e($topic):''?>"><?=e($topic)?><?php icon('chevron-right') ?></button>
        <?php endforeach ?>
        </div>
        <aside class="faq-invite"><?php icon('messages-square') ?><h3>Still curious?</h3>
        <p>Tell me a little about your project.</p><a class="link" href="contact">Ask a question <?php icon('arrow-up-right') ?></a></aside>
    </div>
    <div class="answers">
        <div class="row" hidden id="faq-tools"><small role="status"></small><button>Expand all</button></div>
        <?php questions() ?>
        <div hidden id="empty"><h3>No matching questions</h3><p>Try a different keyword or browse all topics.</p><button class="btn">Reset search</button></div>
    </div>
</div>
