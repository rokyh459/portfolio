<?php if (!isset($nav)) exit; ?>
<footer class="site-footer">
<div class="wrap">
    <div class="footer-grid">
        <div class="footer-intro">
            <?php brand() ?>
            <p>Full stack development from Dhaka, Bangladesh. Available for projects worldwide.</p>
            <a class="link" href="mailto:<?=e($config['email'])?>"><?=e($config['email'])?> <?php icon('arrow-up-right') ?></a>
        </div>
        <div><small>Explore</small>
            <?php foreach($nav as $path=>$label): ?><a href="<?=$path==="index"?"./":$path?>"><?=$label?></a><?php endforeach ?>
        </div>
        <div><small>Connect</small>
            <?php foreach($config['profiles'] as $name=>$url) if($url): ?>
            <a href="<?=e($url)?>"><?=e($name)?> <?php icon('arrow-up-right') ?></a><?php endif ?>
        </div>
        <div class="footer-action">
            <h2>Let's <em>build.</em></h2>
            <a href="<?=$page==='contact'?'#top' :'contact'?>" class="btn">Start a project <?php icon('arrow-up-right') ?></a>
        </div>
    </div>
    <div class="footer-mark" aria-hidden="true">RokByte</div>
    <div class="footer-end row"><span>© <?=date('Y')?> RokByte. All rights reserved.</span><a href="<?=isset($item)?urlFor($item):''?>#top">Back to top <?php icon('arrow-up') ?></a></div>
</div>
</footer>
