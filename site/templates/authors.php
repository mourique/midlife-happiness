<?php
$authors = $page->children()->listed()->template('author');
snippet('layout', slots: true);
?>
<?php snippet('page-intro') ?>
<?php if ($authors->isEmpty()): ?>
	<p>Noch keine Autoren vorhanden.</p>
<?php else: ?>
	<ul>
		<?php foreach ($authors as $author): ?>
			<li><a href="<?= $author->url() ?>"><?= $author->title()->esc() ?></a></li>
		<?php endforeach ?>
	</ul>
<?php endif ?>
<?php endsnippet() ?>
