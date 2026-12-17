<?php if (!isset($fields)) exit; $heading = $page === "index" ? "h2" : "h1"; ?><div class="grid contact-grid"><div><small>Contact</small><<?=$heading?>>Let's build<br><em>together.</em></<?=$heading?>>
<p>Tell me what you’re building, who it’s for, and where you need help.</p>
<address class="contact-info">
<div><?php icon('map-pin') ?><div><small>Location</small><?=e($config['address'] ?? 'Dhaka, Bangladesh')?></div></div>
<div><?php icon('clock') ?><div><small>Local time · UTC+6</small><time id="dhaka"><?=gmdate('g:i A',time()+21600)?></time> · Available worldwide</div></div>
<div><?php icon('mail') ?><div><small>Email</small><a href="mailto:<?=e($config['email'])?>"><?=e($config['email'])?> ↗</a></div></div>
</address>
<div class="contact-social"><?php foreach ($config['profiles'] as $label=>$href) if ($href): ?>
<a href="<?=e($href)?>"><?=e($label)?> <?php icon('arrow-up-right') ?></a>
<?php endif ?></div></div>
<form method="post" action="<?=$page==="index"?"./":$page?>#feedback">
<input type="hidden" name="token" value="<?=e($_SESSION['token'])?>">
<input hidden name="company_url" autocomplete="off">
<div id="feedback" role="status"><?=e($error ?: ($sent?'Thank you. Your inquiry was accepted by the mail server.':''))?></div>
<?php foreach($fields as $name=>$max): ?>
<label><?=['Service'=>'Project type','Budget'=>'Budget range (optional)','Details'=>'Project details'][$name] ?? $name?>
<?php if ($name==='Service'): ?>
<select name="Service" required><option value="">Select your project type</option>
<?php foreach($options as $option): ?><option <?=($values['Service'] ?: ($_GET['service'] ?? ''))===$option?'selected':''?>><?=e($option)?></option><?php endforeach ?>
</select>
<?php elseif ($name==='Details'): ?>
<textarea name="Details" placeholder="Describe your idea, key features and preferred launch date…" required rows="5" maxlength="<?=$max?>"><?=e($values[$name])?></textarea>
<?php else: ?>
<input name="<?=$name?>" type="<?=$name==='Email'?'email':'text'?>" placeholder="<?=e(['Name'=>'Your full name','Email'=>'you@example.com','Budget'=>'e.g. $1,000 – $3,000'][$name])?>" maxlength="<?=$max?>" <?=$name==='Budget'?'':'required'?> value="<?=e($values[$name])?>">
<?php endif ?></label>
<?php endforeach ?>
<button class="btn">Send Message <?php icon('send') ?></button>
</form></div>
