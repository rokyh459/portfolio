<?php
if (!isset($page)) exit;
$shortcuts = ['index' => 'R.', 'about' => 'About', 'projects' => 'Work', 'services' => 'Services', 'contact' => 'Contact'];
?>
<div class="dev-copy pro-dock" role="navigation" aria-label="Portfolio shortcuts">
    <?php foreach ($shortcuts as $path => $label):
        $href = $path === 'index' ? './' : ($page === 'index' && $path === 'projects' ? '#selected' : $path);
    ?>
    <a href="<?=$href?>" <?=$path === 'index' ? 'aria-label="Home"' : ''?> <?=($page === 'project' ? 'projects' : $page) === $path ? 'aria-current="page"' : ''?>><?=$label?></a>
    <?php endforeach ?>
</div>
