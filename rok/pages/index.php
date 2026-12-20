<?php if (!defined('PORTFOLIO_ROOT')) exit; ?>
<section class="hero"><div class="sky"><canvas aria-hidden="true"></canvas></div><div class="wrap">
<div class="intro">
<div class="eyebrow"><b></b> Available for projects</div>
<h1><span class="lake-copy">Full Stack<br><em>Developer.</em></span></h1>

<p class="lake-copy">I build fast, thoughtful web applications and digital products that make complex work feel simple.</p>
<div class="actions"><a class="btn" href="projects">Explore Projects <?php icon('arrow-down-right') ?></a>
<a class="btn outline" href="start-project">Start a Project <?php icon('arrow-up-right') ?></a></div>
</div>
<a href="#selected" class="scroll"><?php icon('arrow-down') ?> Scroll to explore</a>
<button id="motion" class="circle" aria-label="Pause animation" aria-pressed="false"><?php icon('pause') ?></button>
</div>
<?php require __DIR__.'/boat.php'; require __DIR__.'/serious.php' ?>
</section>
<section class="wrap section" id="selected"><div class="row heading"><h2>Selected <em>Work</em></h2><a class="link" href="projects">All projects <?php icon('arrow-up-right') ?></a></div>
<div class="collection-grid"><?php cards(array_filter($projects,fn($p)=>$p['featured']),true) ?></div>
</section>
<section class="wrap section"><?php profile(false, $config['personal_image']) ?></section>
<section class="wrap section"><?php testimonials($config) ?></section>
<section class="wrap section home-faq" aria-labelledby="home-questions">
    <div class="faq-lead">
        <small class="kicker">Working together</small>
        <h2 id="home-questions">Common <em>Questions</em></h2>
        <p>Starting from scratch or improving an existing app? Here’s what to expect when we plan the work, budget and timeline.</p>
        <a class="btn" href="faq">View all FAQs <?php icon('arrow-up-right') ?></a>
    </div>
    <div class="faq-preview"><?php questions(4, true) ?></div>
</section>
<section class="wrap section" id="contact"><?php require __DIR__.'/form.php' ?></section>
