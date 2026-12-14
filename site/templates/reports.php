<?php
$reports = $page->children()->listed()->template('report');
snippet('layout', slots: true);
?>
<h1><?= $page->title()->esc() ?></h1>
<?php if ($reports->isEmpty()): ?>
	<p>Noch keine Berichte vorhanden.</p>
<?php else: ?>
	<?php snippet('report-list', ['reports' => $reports]) ?>
<?php endif ?>
<?php endsnippet() ?>
