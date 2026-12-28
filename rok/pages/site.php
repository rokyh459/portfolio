<?php
if (!defined('PORTFOLIO_ROOT')) exit;
$config = require PORTFOLIO_ROOT.'/config.php';
$siteUrl = rtrim($config['site_url'], '/').'/';
require_once __DIR__.'/content.php';
$content = portfolioContent('content');
$projects = portfolioContent('projects');
$nav = ['index'=>'Home','projects'=>'Projects','services'=>'Services','technologies'=>'Technologies','about'=>'About','faq'=>'FAQ','contact'=>'Contact'];
// Resolve routes relative to the installation directory, including Wamp subfolders.
$root = rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])), '/').'/';
function missingPage($root) {
    http_response_code(404);
    header('X-Robots-Tag: noindex');
    echo str_replace('<head>', '<head><base href="'.e($root).'">', file_get_contents(__DIR__.'/404.html'));
    exit;
}
$request = explode('?', $_SERVER['REQUEST_URI'], 2)[0];
$route = substr($request, strlen($root));
$alias = preg_replace('~\.(php|html)$~', '', rtrim($route,'/'));
if ($route === 'robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo str_replace('https://rokbyte.com/', $siteUrl, file_get_contents(PORTFOLIO_ROOT.'/robots.txt'));
    exit;
}
if ($route === 'sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    $urls = ['', ...array_slice(array_keys($nav), 1), 'start-project', ...array_map(fn($p) => 'projects/'.rawurlencode($p['slug']), $projects)];
    echo '<?xml version="1.0" encoding="UTF-8"?>', "\n", '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
    foreach ($urls as $url) echo '<url><loc>', htmlspecialchars($siteUrl.$url, ENT_XML1, 'UTF-8'), "</loc></url>\n";
    echo '</urlset>';
    exit;
}
if ($route === '') {
    $page = 'index';
} elseif (isset($nav[$alias]) || $alias === 'start-project') {
    $page = $alias;
} elseif (preg_match('~^projects/([a-z0-9-]+)/?$~D', $route, $match)) {
    $page = 'project';
    $_GET['slug'] = $match[1];
} elseif ($alias === 'project') {
    $page = 'project';
} else {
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
if (in_array($page, ['index','contact','start-project'], true)) require PORTFOLIO_ROOT.'/inquiry.php';
function e($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function urlFor($p) { return 'projects/'.rawurlencode($p['slug']); }
function asset($file) { return $file.'?v='.filemtime(PORTFOLIO_ROOT.'/'.$file); }
function icon($name) { echo '<i aria-hidden="true" data-lucide="'.e($name).'"></i>'; }
function brand() { ?><a class="brand" href="./"><img src="assets/icons/logo.svg?v=3" width="36" height="36" alt=""><span>RokByte<span class="brand-owner">by Roky Hossain</span></span></a><?php }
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
$descriptions = [
    'index' => 'Roky Hossain is a full stack developer building websites, web applications, mobile apps, browser extensions, custom software, AI integrations, and digital solutions for businesses and clients worldwide.',
    'projects' => 'Explore projects and case studies by Roky Hossain, featuring custom websites, web applications, business software, browser extensions, APIs, and innovative digital solutions.',
    'services' => 'Get end-to-end development services, including custom website development, web applications, mobile apps, browser extensions, custom software, API development, AI integration, and business automation.',
    'technologies' => 'Explore the technologies and tools used by Roky Hossain to build modern digital products, including Laravel, PHP, Rust, JavaScript, TypeScript, React, Next.js, databases, and AI technologies.',
    'about' => 'Meet Roky Hossain, a full stack developer passionate about building modern websites, scalable applications, custom software, browser extensions, and technology-driven solutions for clients worldwide.',
    'faq' => 'Find answers to common questions about custom website development, software applications, project pricing, development timelines, technologies, maintenance, and ongoing support.',
    'contact' => 'Get in touch with Roky Hossain to discuss your next website, web application, mobile app, browser extension, custom software, or AI-powered development project.',
    'start-project' => 'Have an idea or business challenge? Start your project with Roky Hossain and get custom development solutions for websites, applications, browser extensions, and software.',
];
$description = isset($item)
    ? $item['title'].' — '.$item['description'].' See the features and Roky Hossain’s role.'
    : $descriptions[$page];
?>
<!doctype html>
<html lang="en">
<head>
<?php if ($page==='project'): ?><base href="../"><?php endif ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php require __DIR__.'/seo.php' ?>
<link rel="icon" type="image/svg+xml" sizes="any" href="assets/icons/favicon.svg?v=3">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Instrument+Serif:ital@1&family=Space+Grotesk:wght@300;500&display=swap">
<link rel="stylesheet" href="<?=asset('css/studio.css')?>">
<link rel="stylesheet" href="<?=asset('css/depth.css')?>">
<link rel="stylesheet" href="<?=asset('css/showcase.css')?>">
<link rel="stylesheet" href="<?=asset('css/profile.css')?>">
<link rel="stylesheet" href="<?=asset('css/layout.css')?>">
<?php if ($page === 'projects'): ?>
<link rel="stylesheet" href="<?=asset('css/gallery.css')?>">
<script defer src="<?=asset('js/gallery.js')?>"></script>
<?php endif ?>
<?php if ($page === 'services'): ?>
<link rel="stylesheet" href="<?=asset('css/services.css')?>">
<script defer src="<?=asset('js/services.js')?>"></script>
<?php endif ?>
<link rel="stylesheet" href="<?=asset('css/lakeside.css')?>">
<link rel="stylesheet" href="<?=asset('css/horizon.css')?>">
<link rel="stylesheet" href="<?=asset('css/identity.css')?>">
<?php if (in_array($page, ['services','technologies'], true)): ?>
<link rel="stylesheet" href="<?=asset('css/intro.css')?>">
<?php endif ?>
<?php if ($page === 'technologies'): ?>
<link rel="stylesheet" href="<?=asset('css/technology.css')?>">
<script defer src="<?=asset('js/technology.js')?>"></script>
<?php endif ?>
<link rel="stylesheet" href="<?=asset('css/byte.css')?>">
<?php if ($config['chatbot_enabled'] === true): ?>
<link rel="stylesheet" href="<?=asset('css/chat.css')?>">
<script defer src="<?=asset('js/chat.js')?>"></script>
<?php endif ?>
<script>
try{document.documentElement.classList.toggle('dev',localStorage.byteStyle==='dev')}catch{}
// Finish the fade when a mode change on another page brought the visitor here.
try{
    if (sessionStorage.modeArrive) {
        sessionStorage.removeItem('modeArrive');
        if ('CSSViewTransitionRule' in window) document.head.insertAdjacentHTML('beforeend','<style class="mode-fade">@view-transition{navigation:auto}</style>');
        else document.documentElement.classList.add('mode-arrive');
    }
}catch{}
</script>
<?php if ($page === 'index'): ?>
<script defer src="<?=asset('js/dust.js')?>"></script>
<?php endif ?>
<script defer src="<?=asset('js/byte.js')?>"></script>
<script defer src="<?=asset('js/faq.js')?>"></script>
<script defer src="<?=asset('js/profile.js')?>"></script>
<script defer src="<?=asset('js/depth.js')?>"></script>
<script src="<?=asset('js/theme.js')?>"></script>
<script defer src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script defer src="<?=asset('js/studio.js')?>"></script>
</head>
<body id="top" class="<?=e($page)?>">
<header><div class="wrap row">
<?php brand() ?>
<div class="dev-copy pro-status"><i></i> Available for new projects <span>Dhaka <time id="pro-time"><?=gmdate('H:i',time()+21600)?></time> GMT+6</span></div>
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
<?php require __DIR__.'/index.php' ?>
<?php else: ?>
<section class="wrap section inner">
<?php require __DIR__.'/'.$page.'.php' ?>
</section>
<?php endif ?>
</main>
<?php require __DIR__.'/footer.php' ?>
<?php require __DIR__.'/dock.php' ?>
<?php require __DIR__.'/byte.php' ?>
</body></html>
