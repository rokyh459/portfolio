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
                    <img src="<?=e($project['thumbnail'])?>" alt="<?=e($project['title'])?> product artwork" <?=$i?'loading="lazy"':'fetchpriority="high"'?>>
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
    <div class="collection-grid">
    <?php foreach ($projects as $p): ?>
        <article class="project-tile" data-category="<?=e($p['category'])?>" style="--hue:<?=e($p['accent'])?>">
            <a class="tile-art" href="<?=urlFor($p)?>" aria-label="View <?=e($p['title'])?> details">
                <img loading="lazy" src="<?=e($p['thumbnail'])?>" alt="<?=e($p['title'])?> product artwork">
            </a>
            <div class="tile-copy">
                <small><?=e($p['type'])?></small>
                <h2><a href="<?=urlFor($p)?>"><?=e($p['title'])?> <?php icon('arrow-up-right') ?></a></h2>
                <p><?=e($p['description'])?></p>
                <?php tags($p['technologies']) ?>
                <details><summary>Key features</summary><?php tags($p['features']) ?></details>
                <div class="tile-links"><a href="<?=urlFor($p)?>">View details <?php icon('arrow-right') ?></a><?php links($p) ?></div>
            </div>
        </article>
    <?php endforeach ?>
    </div>
</section>
