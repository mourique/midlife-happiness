<?php
$adventure = $page->adventure()->toPage();
$showAdventure = $adventure?->isListed() && $adventure->intendedTemplate()->name() === 'adventure';
snippet('layout', slots: true);
?>
<h1><?= $page->title()->esc() ?></h1>
<?php if ($showAdventure): ?>
	<p><strong>Abenteuer:</strong> <a href="<?= $adventure->url() ?>"><?= $adventure->title()->esc() ?></a></p>
<?php endif ?>

<?php snippet('sections/content-sections', ['layouts' => $page->content_sections()->toLayouts()]) ?>

<?php if ($showAdventure): ?>
	<?php snippet('related-reports', ['adventure' => $adventure]) ?>
<?php endif ?>
<?php endsnippet() ?>
