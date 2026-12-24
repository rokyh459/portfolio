<?php
if (!isset($projects)) exit;
$featured = array_values(array_filter($projects,fn($project)=>$project['featured']));
?>
<div class="gallery-title">
    <h1>Project <em>Showcase</em></h1>
    <a href="#collection" class="link">Browse all <?=count($projects)?> projects <?php icon('arrow-down') ?></a>
</div>
<?php if ($featured): ?>
<section class="spotlight" aria-label="Featured projects" aria-roledescription="carousel">
    <div aria-live="polite" aria-atomic="true">
    <?php foreach ($featured as $i=>$project): ?>
        <article class="spot" style="--hue:<?=e($project['accent'])?>" <?=$i?'hidden':''?>>
            <div class="spot-copy">
                <small><?php icon('sparkles') ?> Featured project</small>
                <h2><?=e($project['title'])?></h2>
                <p><?=e($project['description'])?></p>
                <a class="btn" href="<?=urlFor($project)?>">Explore project <?php icon('arrow-up-right') ?></a>
            </div>
            <a class="spot-visual" href="<?=urlFor($project)?>" aria-label="View <?=e($project['title'])?>">
                <div class="window">
                    <div class="chrome"><i></i><i></i><i></i><span><?=e($project['type'])?></span></div>
                    <img width="590" height="300" src="<?=e($project['thumbnail'])?>" alt="<?=e($project['title'])?> product artwork" <?=$i?'loading="lazy"':'fetchpriority="high"'?>>
                </div>
            </a>
        </article>
    <?php endforeach ?>
    </div>
    <div class="spot-controls" hidden>
        <button class="circle" aria-label="Previous featured project"><?php icon('arrow-left') ?></button>
        <span>01</span><div class="track"></div><span><?=sprintf('%02d',count($featured))?></span>
        <button class="circle" aria-label="Next featured project"><?php icon('arrow-right') ?></button>
    </div>
</section>
<?php endif ?>
<section id="collection" aria-label="All projects">
    <div class="gallery-tools" hidden>
        <div id="filters" role="group" aria-label="Filter by category">
        <?php foreach(['All',...array_unique(array_column($projects,'category'))] as $category): ?>
            <button aria-pressed="<?=$category==='All'?'true':'false'?>"><?=e($category)?></button>
        <?php endforeach ?>
        </div>
        <div class="view-switch" role="group" aria-label="Project layout">
            <button aria-label="Grid view" aria-pressed="true"><?php icon('layout-grid') ?></button>
            <button aria-label="List view" aria-pressed="false"><?php icon('list') ?></button>
        </div>
    </div>
    <span class="gallery-status" role="status"></span>
    <div class="collection-grid"><?php cards($projects) ?></div>
</section>
