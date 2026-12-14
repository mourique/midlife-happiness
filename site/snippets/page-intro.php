<?php
$layouts = $page->content_sections()->toLayouts();
$headings = $layouts->toBlocks()->filterBy('type', 'heading');
?>
<?php if ($headings->filterBy('level', 'h1')->isEmpty()): ?>
	<h1><?= $page->title()->esc() ?></h1>
<?php endif ?>
<?php snippet('sections/content-sections', ['layouts' => $layouts]) ?>
