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
function brand() { ?><a class="brand" href="./"><img src="assets/icons/logo.svg?v=2" width="36" height="36" alt="">RokByte</a><?php }
function tags($items) { ?><div class="tags"><?php foreach($items as $tag): ?><span><?=e($tag)?></span><?php endforeach ?></div><?php }
function links($p) {
    if (!$p['liveUrl'] && !empty($p['steps'])) echo '<a class="link" href="'.urlFor($p).'#walkthrough">Try walkthrough ↘</a>';
    foreach (['liveUrl'=>'Live demo','githubUrl'=>'Source code'] as $field=>$label)
        if (preg_match('~^https?://~i',$p[$field] ?? '')) echo '<a class="link" href="'.e($p[$field]).'">'.$label.' ↗</a> ';
}
function cards($items, $home=false) {
    $heading = $home ? 'h3' : 'h2';
    foreach ($items as $p) require __DIR__.'/project-card.php';
}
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
<link rel="icon" type="image/svg+xml" sizes="any" href="assets/icons/favicon.svg">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Instrument+Serif:ital@1&display=swap">
<link rel="stylesheet" href="css/studio.css">
<link rel="stylesheet" href="css/depth.css?v=<?=filemtime(__DIR__.'/css/depth.css')?>">
<link rel="stylesheet" href="css/showcase.css">
<link rel="stylesheet" href="css/profile.css">
<link rel="stylesheet" href="css/layout.css?v=<?=filemtime(__DIR__.'/css/layout.css')?>">
<?php if ($page === 'projects'): ?>
<link rel="stylesheet" href="css/gallery.css?v=<?=filemtime(__DIR__.'/css/gallery.css')?>">
<script defer src="js/gallery.js?v=<?=filemtime(__DIR__.'/js/gallery.js')?>"></script>
<?php endif ?>
<?php if ($page === 'services'): ?>
<link rel="stylesheet" href="css/services.css">
<script defer src="js/services.js"></script>
<?php endif ?>
<link rel="stylesheet" href="css/lakeside.css?v=<?=filemtime(__DIR__.'/css/lakeside.css')?>">
<link rel="stylesheet" href="css/horizon.css?v=<?=filemtime(__DIR__.'/css/horizon.css')?>">
<link rel="stylesheet" href="css/identity.css?v=<?=filemtime(__DIR__.'/css/identity.css')?>">
<?php if ($page === 'technologies'): ?>
<link rel="stylesheet" href="css/technology.css">
<script defer src="js/technology.js"></script>
<?php endif ?>
<link rel="stylesheet" href="css/byte.css?v=<?=filemtime(__DIR__.'/css/byte.css')?>">
<script>try{document.documentElement.classList.toggle('dev',localStorage.byteStyle==='dev')}catch{}</script>
<script defer src="js/byte.js?v=<?=filemtime(__DIR__.'/js/byte.js')?>"></script>
<script defer src="js/faq.js"></script>
<script defer src="js/profile.js"></script>
<script defer src="js/depth.js?v=<?=filemtime(__DIR__.'/js/depth.js')?>"></script>
<script src="js/theme.js?v=<?=filemtime(__DIR__.'/js/theme.js')?>"></script>
<script defer src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script defer src="js/studio.js?v=<?=filemtime(__DIR__.'/js/studio.js')?>"></script>
</head>
<body id="top" class="<?=e($page)?>">
<header><div class="wrap row">
<?php brand() ?><a class="dev-copy serious-brand" href="./"><img src="assets/icons/logo.svg" alt="" width="40" height="40"> Roky Hossain</a>
<nav id="nav"><?php foreach($nav as $path=>$label): ?>
<a href="<?=$path==="index"?"./":$path?>" <?=($page==='project'?'projects':$page)===$path?'aria-current="page"':''?>><?=$label?></a>
<?php endforeach ?></nav>
<div class="actions"><button id="theme" aria-label="Toggle light theme"><?php icon('sun'); icon('moon') ?></button>
<a href="contact" class="btn"><span class="lake-copy">Let's Talk</span><span class="dev-copy">Let's connect</span> <?php icon('arrow-up-right') ?></a>
<button id="menu" aria-label="Toggle navigation" aria-expanded="false" aria-controls="nav"><?php icon('menu') ?></button></div>
</div><div id="progress"></div></header>
<main>
<div class="scenery" aria-hidden="true"><div class="sky-dust"></div></div>
<?php if ($page==='index'): ?>
<section class="hero"><div class="sky"><canvas aria-hidden="true"></canvas></div><div class="wrap">
<div class="intro">
<div class="eyebrow"><b></b> Available for projects</div>
<h1><span class="lake-copy">Full Stack<br><em>Developer.</em></span></h1>

<p class="lake-copy">I build fast, thoughtful web applications and digital products that make complex work feel simple.</p>
<div class="actions"><a class="btn" href="projects">Explore Projects <?php icon('arrow-down-right') ?></a>
<a class="btn outline" href="#contact">Get in Touch <?php icon('arrow-up-right') ?></a></div>
</div>
<a href="#selected" class="scroll"><?php icon('arrow-down') ?> Scroll to explore</a>
<button id="motion" class="circle" aria-label="Pause animation" aria-pressed="false"><?php icon('pause') ?></button>
</div>
<?php require __DIR__.'/boat.php'; require __DIR__.'/serious.php' ?>
</section>
<section class="wrap section" id="selected"><div class="row heading"><h2>Selected <em>Work</em></h2><a class="link" href="projects">All projects <?php icon('arrow-up-right') ?></a></div>
<div class="collection-grid"><?php cards(array_filter($projects,fn($p)=>$p['featured']),true) ?></div>
</section>
<section class="wrap section"><?php profile(false) ?></section>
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
<?php else: ?>
<section class="wrap section inner">
<?php if ($page==='projects'): ?>
<?php require __DIR__.'/gallery.php' ?>
<?php elseif(isset($item)): ?>
<?php require __DIR__.'/product.php' ?>
<?php elseif($page==='services'): ?>
<?php require __DIR__.'/capabilities.php' ?>
<?php elseif($page==='technologies'): ?>
<?php require __DIR__.'/toolkit.php' ?>
<?php elseif($page==='about'): ?>
<?php profile(true) ?>
<?php require __DIR__.'/credentials.php' ?>
<?php elseif($page==='contact'): ?>
<?php require __DIR__.'/form.php' ?>
<section class="contact-faq">
<div><small class="kicker">Before you send</small><h2>Common <em>questions.</em></h2>
<p class="section-intro">Planning a project? Here’s how I estimate costs and timelines, work with remote teams, and improve existing applications.</p>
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
<?php require __DIR__.'/byte.php' ?>
</body></html>
