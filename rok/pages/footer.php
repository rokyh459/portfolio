<?php if (!isset($nav)) exit; ?>
<footer class="site-footer">
<div class="wrap">
    <div class="footer-grid">
        <div class="footer-intro">
            <?php brand() ?>
            <button id="style-switch" hidden></button>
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
            <svg class="dev-copy footer-wave" viewBox="0 0 1000 200" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="footer-spectrum">
                        <stop stop-color="#28dbed" stop-opacity="0"/>
                        <stop offset=".38" stop-color="#28dbed"/>
                        <stop offset=".67" stop-color="#897aff"/>
                        <stop offset="1" stop-color="#ba72ff" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <g fill="none" stroke="url(#footer-spectrum)" stroke-width="1.2">
                    <?php for ($i=0; $i<42; $i++): ?>
                    <path d="M0 <?=135-$i?> C310 <?=270-$i*6?> 350 <?= -170+$i*10 ?> 530 <?=92+$i?> S770 <?=10-$i*3?> 1000 <?=120+$i?>"/>
                    <?php endfor ?>
                </g>
            </svg>
            <h2>Let's <em>build.</em></h2>
            <a href="<?=$page==='start-project'?'#top' :'start-project'?>" class="btn">Start a project <?php icon('arrow-up-right') ?></a>
        </div>
    </div>
    <div class="footer-mark" aria-hidden="true">RokByte</div>
    <div class="footer-end row"><span>© <?=date('Y')?> RokByte. All rights reserved.</span><a href="<?=isset($item)?urlFor($item):''?>#top">Back to top <?php icon('arrow-up') ?></a></div>
</div>
</footer>
