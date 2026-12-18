<?php
use Kirby\Toolkit\V;

snippet('layout', slots: true);
?>
<h1><?= $page->title()->esc() ?></h1>
<?php if ($photo = $page->photo()->toFile()): ?>
	<img src="<?= $photo->url() ?>" alt="<?= $photo->alt()->esc('attr') ?>" width="240">
<?php endif ?>
<?php if ($page->bio()->isNotEmpty()): ?>
	<p><?= nl2br($page->bio()->esc()) ?></p>
<?php endif ?>
<?php if (V::url($page->website()->value())): ?>
	<p><a href="<?= $page->website()->esc('attr') ?>" rel="me">Website</a></p>
<?php endif ?>
<?php endsnippet() ?>
