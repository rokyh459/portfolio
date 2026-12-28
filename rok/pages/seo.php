<?php
if (!defined('PORTFOLIO_ROOT')) exit;

$titles = [
    'index' => 'Roky Hossain | Full Stack Developer & Software Engineer | RokByte',
    'projects' => 'Projects & Case Studies | Web Apps, Software & Extensions | RokByte',
    'services' => 'Full Stack Development Services | Websites, Apps & Custom Software',
    'technologies' => 'Technologies & Tools I Work With | Roky Hossain',
    'about' => 'About Roky Hossain | Full Stack Developer & Software Engineer',
    'faq' => 'Web & Software Development FAQ | Pricing, Process & Support | RokByte',
    'contact' => 'Contact Roky Hossain | Start Your Web or Software Project',
    'start-project' => 'Start Your Project | Get a Custom Software Development Quote',
];
$pageTitle = isset($item)
    ? $item['title'].' — '.($item['type'] ?? $item['category']).' | Roky Hossain'
    : $titles[$page];
$canonical = $siteUrl.$canonicalRoute;
$photo = $config['personal_image'];
$portrait = preg_match('~^https?://~i', $photo) ? $photo : $siteUrl.ltrim($photo,'/');
$preview = isset($item) ? $siteUrl.$item['thumbnail'] : $portrait;
$previewAlt = isset($item) ? $item['title'].' product overview' : 'Roky Hossain, full stack developer behind RokByte';

$personId = $siteUrl.'about#person';
$websiteId = $siteUrl.'#website';
$person = [
    '@type'=>'Person', '@id'=>$personId, 'name'=>'Roky Hossain',
    'url'=>$siteUrl.'about', 'image'=>$portrait, 'jobTitle'=>'Full Stack Developer',
    'homeLocation'=>['@type'=>'Place','name'=>'Dhaka, Bangladesh'],
    'sameAs'=>array_values(array_filter(array_intersect_key($config['profiles'], ['GitHub'=>true,'LinkedIn'=>true]))),
];
$website = [
    '@type'=>'WebSite', '@id'=>$websiteId, 'url'=>$siteUrl, 'name'=>'RokByte',
    'inLanguage'=>'en', 'publisher'=>['@id'=>$personId],
];
$webpage = [
    '@type'=>match ($page) {
        'about'=>'ProfilePage', 'projects'=>'CollectionPage', 'contact'=>'ContactPage',
        default=>'WebPage'
    },
    '@id'=>$canonical.'#page', 'url'=>$canonical, 'name'=>$pageTitle,
    'description'=>$description, 'inLanguage'=>'en',
    'isPartOf'=>['@id'=>$websiteId], 'author'=>['@id'=>$personId],
];
if ($page === 'about' || $page === 'index') {
    $webpage['mainEntity'] = ['@id'=>$personId];
} elseif ($page === 'project') {
    $webpage['mainEntity'] = [
        '@type'=>'CreativeWork', '@id'=>$canonical.'#work', 'name'=>$item['title'],
        'description'=>$item['description'], 'image'=>$preview,
        'contributor'=>['@id'=>$personId], 'keywords'=>$item['technologies']
    ];
} elseif ($page === 'projects' || $page === 'services') {
    $entries = [];
    foreach ($page === 'projects' ? $projects : $content['services'] as $entry) {
        $entity = $page === 'projects'
            ? ['@type'=>'CreativeWork','@id'=>$siteUrl.urlFor($entry).'#work','name'=>$entry['title'],'url'=>$siteUrl.urlFor($entry)]
            : ['@type'=>'Service','name'=>$entry[1],'description'=>$entry[2],'provider'=>['@id'=>$personId]];
        $entries[] = ['@type'=>'ListItem','position'=>count($entries)+1,'item'=>$entity];
    }
    $webpage['mainEntity'] = ['@type'=>'ItemList','itemListElement'=>$entries];
}
if ($page !== 'index') {
    $trail = [$siteUrl=>'Home'];
    if ($page === 'project') $trail[$siteUrl.'projects'] = 'Projects';
    $trail[$canonical] = $item['title'] ?? $nav[$page] ?? 'Start a Project';
    $crumbs = [];
    foreach ($trail as $url=>$label) {
        $crumbs[] = ['@type'=>'ListItem','position'=>count($crumbs)+1,'name'=>$label,'item'=>$url];
    }
    $webpage['breadcrumb'] = ['@type'=>'BreadcrumbList','itemListElement'=>$crumbs];
}
$schema = ['@context'=>'https://schema.org','@graph'=>[$website,$person,$webpage]];
?>
<title><?=e($pageTitle)?></title>
<meta name="author" content="Roky Hossain">
<meta name="description" content="<?=e($description)?>">
<meta name="robots" content="max-image-preview:large">
<link rel="canonical" href="<?=e($canonical)?>">
<meta property="og:site_name" content="RokByte">
<meta property="og:title" content="<?=e($pageTitle)?>">
<meta property="og:type" content="<?=$page==='about'?'profile':'website'?>">
<meta property="og:url" content="<?=e($canonical)?>">
<meta property="og:description" content="<?=e($description)?>">
<meta property="og:image" content="<?=e($preview)?>">
<meta property="og:image:alt" content="<?=e($previewAlt)?>">
<meta name="twitter:card" content="<?=isset($item)?'summary_large_image':'summary'?>">
<meta name="twitter:title" content="<?=e($pageTitle)?>">
<meta name="twitter:description" content="<?=e($description)?>">
<meta name="twitter:image" content="<?=e($preview)?>">
<meta name="twitter:image:alt" content="<?=e($previewAlt)?>">
<script type="application/ld+json"><?=json_encode($schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)?></script>
