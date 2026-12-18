<?php
$adventure = $page->adventure()->toPage();
$showAdventure = $adventure?->isListed() && $adventure->intendedTemplate()->name() === 'adventure';
snippet('layout', slots: true);
?>
<header class="report-heading">
	<div>
		<h1><?= $page->title()->esc() ?></h1>
		<?php if ($showAdventure): ?>
			<p><strong>Abenteuer:</strong> <a href="<?= $adventure->url() ?>"><?= $adventure->title()->esc() ?></a></p>
		<?php endif ?>
	</div>
	<?php if ($author = $page->listedAuthor()): ?>
		<a class="author-card" href="<?= $author->url() ?>" rel="author">
			<?php if ($photo = $author->photo()->toFile()): ?>
				<img src="<?= $photo->crop(96, 96)->url() ?>" width="48" height="48" alt="">
			<?php endif ?>
			<span><small>Autor</small><?= $author->title()->esc() ?></span>
		</a>
	<?php endif ?>
</header>

<?php snippet('sections/content-sections', ['layouts' => $page->content_sections()->toLayouts()]) ?>

<?php if ($showAdventure): ?>
	<?php snippet('related-reports', ['adventure' => $adventure]) ?>
<?php endif ?>
<?php endsnippet() ?>
