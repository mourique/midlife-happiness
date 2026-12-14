<?php
$reports = $site->children()->template('reports')->children()
	->listed()->template('report')->not($page)
	->filter(fn ($report) => $adventure->is($report->adventure()->toPage()));
?>
<?php if ($reports->isNotEmpty()): ?>
	<h2><?= $page->is($adventure) ? 'Berichte' : 'Weitere Berichte zu diesem Abenteuer' ?></h2>
	<?php snippet('report-list', ['reports' => $reports]) ?>
<?php endif ?>
