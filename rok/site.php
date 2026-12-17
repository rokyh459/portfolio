<?php
if (!isset($page)) exit;
$config = require __DIR__.'/config.php';
$content = json_decode(file_get_contents(__DIR__.'/content.json'), true, 512, JSON_THROW_ON_ERROR);
$source = file_get_contents(__DIR__.'/js/projects.js');
$projects = json_decode(substr($source, strpos($source,'['), strrpos($source,']')-strpos($source,'[')+1), true, 512, JSON_THROW_ON_ERROR);
$nav = ['index'=>'Home','projects'=>'Projects','services'=>'Services','technologies'=>'Technologies','about'=>'About','faq'=>'FAQ','contact'=>'Contact'];
// Resolve routes relative to the installation directory, including Wamp subfolders.
$root = rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])), '/').'/';
function missingPage($root) {
    http_response_code(404);
    echo str_replace('href="./"', 'href="'.e($root).'"', file_get_contents(__DIR__.'/404.html'));
    exit;
}
$request = explode('?', $_SERVER['REQUEST_URI'], 2)[0];
$route = substr($request, strlen($root));
$alias = preg_replace('~\.(php|html)$~', '', rtrim($route,'/'));
if ($route === '') {
    $page = 'index';
} elseif (isset($nav[$alias])) {
    $page = $alias;
} elseif (preg_match('~^projects/([a-z0-9-]+)/?$~D', $route, $match)) {
    $page = 'project';
    $_GET['slug'] = $match[1];
} elseif ($alias !== 'project' || $page !== 'project') {
    missingPage($root);
}
$canonicalRoute = $page === 'index' ? '' : $page;
$params = $_GET;
if ($page === 'project') {
    $key = array_search($_GET['slug'] ?? '', array_column($projects,'slug'), true);
    if ($key === false) missingPage($root);
    $item = $projects[$key];
    $next = $projects[($key+1)%count($projects)];
    $canonicalRoute = urlFor($item);
    unset($params['slug']);
}
if ($route !== $canonicalRoute && in_array($_SERVER['REQUEST_METHOD'],['GET','HEAD'],true)) {
    header('Location: '.$root.$canonicalRoute.($params ? '?'.http_build_query($params) : ''),true,301);
    exit;
}
require __DIR__.'/sections.php';
$options = [...array_column($content['services'],1), 'Other'];
if (in_array($page, ['index','contact'], true)) require __DIR__.'/inquiry.php';
function e($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function urlFor($p) { return 'projects/'.rawurlencode($p['slug']); }
function icon($name) { echo '<i aria-hidden="true" data-lucide="'.e($name).'"></i>'; }
function brand() { ?><a class="brand" href="./"><img src="assets/icons/logo.svg" alt="">RokByte</a><?php }
function tags($items) { ?><div class="tags"><?php foreach($items as $tag): ?><span><?=e($tag)?></span><?php endforeach ?></div><?php }
function links($p) {
    if (!$p['liveUrl'] && !empty($p['steps'])) echo '<a class="link" href="'.urlFor($p).'#walkthrough">Try walkthrough ↘</a>';
    foreach (['liveUrl'=>'Live demo','githubUrl'=>'Source code'] as $field=>$label)
        if (preg_match('~^https?://~i',$p[$field] ?? '')) echo '<a class="link" href="'.e($p[$field]).'">'.$label.' ↗</a> ';
}
function cards($items) { ?>
<div class="grid work">
<?php foreach ($items as $p): ?>
<article data-category="<?=e($p['category'])?>">
<a href="<?=urlFor($p)?>" class="case">
<div class="preview"><img width="960" height="600" loading="lazy" src="<?=e($p['thumbnail'])?>" alt="<?=e($p['title'])?> product artwork"><span><?=e($p['status'])?></span></div>
<div class="row"><div><small><?=e($p['category'])?></small><h3><?=e($p['title'])?></h3></div><span class="circle"><?php icon('arrow-up-right') ?></span></div>
<p><?=e($p['description'])?></p>
<?=tags($p['technologies'])?>
<span class="details">View details ↗</span>
</a>
<details><summary>Key features</summary><?=tags($p['features'])?></details>
<?php links($p) ?>
</article>
<?php endforeach ?>
</div>
<?php }
$title = $item['title'] ?? ($page==='index' ? 'Full Stack Developer' : $nav[$page]);
$description = $item['description'] ?? 'Explore RokByte’s full stack development work, custom web apps, e-commerce and SaaS services.';
$path = $canonicalRoute;
?>
<!doctype html>
<html lang="en">
<head>
<?php if ($page==='project'): ?><base href="../"><?php endif ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($title)?> — RokByte</title>
<meta name="description" content="<?=e($description)?>">
<link rel="canonical" href="https://rokbyte.com/<?=e($path)?>">
<meta property="og:title" content="<?=e($title)?> — RokByte">
<meta property="og:type" content="website">
<meta property="og:url" content="https://rokbyte.com/<?=e($path)?>">
<meta property="og:description" content="<?=e($description)?>">
<meta property="og:image" content="https://rokbyte.com/assets/sky.jpg">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="assets/icons/logo.svg">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Instrument+Serif:ital@1&display=swap">
<link rel="stylesheet" href="css/studio.css">
<link rel="stylesheet" href="css/depth.css?v=<?=filemtime(__DIR__.'/css/depth.css')?>">
<link rel="stylesheet" href="css/showcase.css">
<link rel="stylesheet" href="css/profile.css">
<link rel="stylesheet" href="css/layout.css">
<?php if ($page === 'projects'): ?>
<link rel="stylesheet" href="css/gallery.css?v=<?=filemtime(__DIR__.'/css/gallery.css')?>">
<script defer src="js/gallery.js?v=<?=filemtime(__DIR__.'/js/gallery.js')?>"></script>
<?php endif ?>
<?php if ($page === 'services'): ?>
<link rel="stylesheet" href="css/services.css">
<script defer src="js/services.js"></script>
<?php endif ?>
<script defer src="js/faq.js"></script>
<script defer src="js/profile.js"></script>
<script defer src="js/depth.js?v=<?=filemtime(__DIR__.'/js/depth.js')?>"></script>
<script>try{document.documentElement.classList.toggle('light',localStorage.rokTheme==='light')}catch{}</script>
<script defer src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script defer src="js/studio.js?v=<?=filemtime(__DIR__.'/js/studio.js')?>"></script>
</head>
<body id="top" class="<?=e($page)?>">
<header><div class="wrap row">
<?php brand() ?>
<nav id="nav"><?php foreach($nav as $path=>$label): ?>
<a href="<?=$path==="index"?"./":$path?>" <?=($page==='project'?'projects':$page)===$path?'aria-current="page"':''?>><?=$label?></a>
<?php endforeach ?></nav>
<div class="actions"><button id="theme" aria-label="Toggle light theme"><?php icon('sun'); icon('moon') ?></button>
<a href="contact" class="btn">Let's Talk <?php icon('arrow-up-right') ?></a>
<button id="menu" aria-label="Toggle navigation" aria-expanded="false" aria-controls="nav"><?php icon('menu') ?></button></div>
</div><div id="progress"></div></header>
<main>
<?php if ($page==='index'): ?>
<section class="hero"><div class="sky"><canvas aria-hidden="true"></canvas></div><div class="wrap">
<div class="intro">
<div class="eyebrow"><b></b> Available for projects</div>
<h1>Full Stack<br><em>Developer.</em></h1>
<p>I build fast, thoughtful web applications and digital products that make complex work feel simple.</p>
<div class="actions"><a class="btn" href="projects">Explore Projects <?php icon('arrow-down-right') ?></a>
<a class="btn outline" href="#contact">Get in Touch <?php icon('arrow-up-right') ?></a></div>
</div>
<a href="#selected" class="scroll"><?php icon('arrow-down') ?> Scroll to explore</a>
<button id="motion" class="circle" aria-label="Pause animation" aria-pressed="false"><?php icon('pause') ?></button>
</div></section>
<section class="wrap section" id="selected"><div class="row heading"><h2>Selected <em>Work</em></h2><a class="link" href="projects">All projects <?php icon('arrow-up-right') ?></a></div>
<?php cards(array_filter($projects,fn($p)=>$p['featured'])) ?>
</section>
<section class="wrap section"><?php profile(false) ?></section>
<section class="wrap section"><?php testimonials($config) ?></section>
<section class="wrap section"><div class="row heading"><h2>Common <em>Questions</em></h2><a class="link" href="faq">All FAQs ↗</a></div><?php questions(4) ?></section>
<section class="wrap section" id="contact"><?php require __DIR__.'/form.php' ?></section>
<?php else: ?>
<section class="wrap section inner">
<?php if ($page==='projects'): ?>
<?php require __DIR__.'/gallery.php' ?>
<?php elseif(isset($item)): ?>
<?php require __DIR__.'/product.php' ?>
<?php elseif($page==='services'): ?>
<?php require __DIR__.'/capabilities.php' ?>
<?php elseif($page==='technologies'): ?>
<small>Tools I use</small><h1>Technology <em>Stack</em></h1>
<div class="grid stack"><?php $i=0; foreach($content['stack'] as $name=>$tools): ?>
<article><?php icon(['layout','server','database','terminal'][$i++]) ?><h3><?=e($name)?></h3><?=tags($tools)?></article>
<?php endforeach ?></div>
<?php elseif($page==='about'): ?>
<?php profile(true) ?>
<h2>Why choose <em>RokByte?</em></h2><div class="grid benefits"><?php foreach($content['benefits'] as $benefit): ?><div><?php icon('check') ?> <?=e($benefit)?></div><?php endforeach ?></div>
<?php elseif($page==='contact'): ?>
<?php require __DIR__.'/form.php' ?>
<section class="contact-faq">
<div><small class="kicker">Before you send</small><h2>Common <em>questions.</em></h2>
<a href="faq" class="link">All questions <?php icon('arrow-up-right') ?></a></div>
<div><?php questions(5) ?></div>
</section>
<?php elseif($page==='faq'): ?>
<?php require __DIR__.'/faq-content.php' ?>
<?php endif ?>
</section>
<?php endif ?>
</main>
<?php require __DIR__.'/footer.php' ?>
</body></html>
