<?php
$adventures = $page->children()->listed()->template('adventure');
snippet('layout', slots: true);
?>
<h1><?= $page->title()->esc() ?></h1>
<?php if ($adventures->isEmpty()): ?>
	<p>Noch keine Abenteuer vorhanden.</p>
<?php else: ?>
	<div class="adventures">
		<?php foreach ($adventures as $adventure): ?>
			<article>
				<h2><a href="<?= $adventure->url() ?>"><?= $adventure->title()->esc() ?></a></h2>
				<?php snippet('adventure-intro', ['adventure' => $adventure]) ?>
			</article>
		<?php endforeach ?>
	</div>
<?php endif ?>
<?php endsnippet() ?>
