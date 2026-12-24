<?php if (!isset($item)) exit; ?>
<div class="product" style="--tone:<?=e($item['accent']??'#93afff')?>">
<div class="trail">
<a href="projects"><?php icon('arrow-left') ?> Project index</a>
<span><?=sprintf('%02d',$item['id'])?> / <?=sprintf('%02d',count($projects))?></span>
</div>
<div class="product-top">
    <div>
        <small class="kicker"><?=e($item['type']??$item['category'])?></small>
        <h1><?=e($item['title'])?></h1>
        <p><?=e($item['description'])?></p>
        <div class="actions">
            <a class="btn" href="start-project?project=<?=rawurlencode($item['slug'])?>">Build something similar <?php icon('arrow-up-right') ?></a>
            <?php if ($item['liveUrl']): ?><a class="btn" href="<?=e($item['liveUrl'])?>" target="_blank" rel="noopener">Live demo <?php icon('arrow-up-right') ?></a><?php endif ?>
            <?php if (!empty($item['steps'])): ?><a class="btn <?=$item['liveUrl']?'outline':''?>" href="<?=urlFor($item)?>#walkthrough">Walkthrough <?php icon('arrow-down') ?></a><?php endif ?>
            <?php if ($item['githubUrl']): ?><a class="link" href="<?=e($item['githubUrl'])?>">Source code ↗</a><?php endif ?>
        </div>
    </div>
    <div class="artwork">
        <a href="<?=e($item['thumbnail'])?>" data-enlarge aria-label="Enlarge <?=e($item['title'])?> artwork">
            <img width="590" height="300" fetchpriority="high" src="<?=e($item['thumbnail'])?>" alt="<?=e($item['title'])?> product artwork and features">
            <span class="circle"><?php icon('expand') ?></span>
        </a>
    </div>
</div>
<?php foreach(array_slice($item['gallery'],1) as $image): ?>
<a data-enlarge href="<?=e($image)?>"><img loading="lazy" class="shot" src="<?=e($image)?>" alt="<?=e($item['title'])?> gallery"></a>
<?php endforeach ?>
<dialog id="viewer"><button aria-label="Close image" class="circle">×</button><img alt="<?=e($item['title'])?> enlarged preview"></dialog>
<dl class="facts">
    <div><dt>My role</dt><dd><?=e($item['status'])?></dd></div>
    <div><dt>Built for</dt><dd><?=e($item['audience']??$item['category'])?></dd></div>
    <div><dt>Technology stack</dt><dd><?=e(implode(' · ',$item['technologies']))?></dd></div>
</dl>
<div class="brief">
    <div><small class="kicker">Overview</small><h2>Inside <em><?=e($item['title'])?></em></h2>
    <p><?=e($item['overview']??$item['description'])?></p>
    <?php if (!empty($item['reference'])): ?><a class="link" href="<?=e($item['reference'])?>">Product information ↗</a><?php endif ?>
    </div>
    <div class="notes">
    <?php foreach (['challenge'=>'The challenge','solution'=>'Product approach','role'=>'My contribution'] as $field=>$title): if(empty($item[$field])) continue; ?>
        <div><h3><?=$title?></h3><p><?=e($item[$field])?></p></div>
    <?php endforeach ?>
    </div>
</div>
<h2>Key <em>features</em></h2>
<div class="modules">
<?php foreach ($item['modules']??[] as [$symbol,$label,$copy]): ?>
<article><?php icon($symbol) ?><h3><?=e($label)?></h3><p><?=e($copy)?></p></article>
<?php endforeach ?>
</div>
<?php if(empty($item['modules'])) tags($item['features']); ?>
<?php if (!empty($item['steps'])): ?>
<section id="walkthrough" class="tour">
    <div><small class="kicker">Demo scenario</small><h2><?=e($item['example'])?></h2>
    <p>Follow a sample workflow in <?=e($item['title'])?>. This example runs locally and uses fictional records.</p>
    <button class="btn" hidden id="advance">Next step →</button></div>
    <div class="demo">
    <?php foreach ($item['steps'] as $i=>[$label,$copy]): ?>
        <details class="question" name="walkthrough" <?=$i===0?'open':''?>>
            <summary><span>0<?=$i+1?></span><?=e($item['stages'][$i]??$label)?></summary>
            <p><?=e($copy)?></p>
        </details>
    <?php endforeach ?>
    </div>
</section>
<?php endif ?>
<a class="next-product" href="<?=urlFor($next)?>">
<img width="590" height="300" src="<?=e($next['thumbnail'])?>" loading="lazy" alt=""><div><small>Next project</small><h3><?=e($next['title'])?></h3></div><span class="circle"><?php icon('arrow-up-right') ?></span>
</a>
</div>
