<?php if (!defined('PORTFOLIO_ROOT')) exit; ?>
<?php require __DIR__.'/form.php' ?>
<section class="contact-faq">
<div><small class="kicker">Before you send</small><h2>Common <em>questions.</em></h2>
<p class="section-intro">Planning a project? Here’s how I estimate costs and timelines, work with remote teams, and improve existing applications.</p>
<a href="faq" class="link">All questions <?php icon('arrow-up-right') ?></a></div>
<div><?php questions(5) ?></div>
</section>
