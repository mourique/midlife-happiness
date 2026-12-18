<?php
$count = $reports->count();
$images = [];
foreach ($reports as $report) {
	$author = $report->listedAuthor();
	if (!$author || isset($images[$author->id()])) {
		continue;
	}

	$image = $author->autograph()->toFile()?->resize(56, 56) ?? $author->photo()->toFile()?->crop(56, 56);
	if ($image) {
		$images[$author->id()] = [$image, $author->title()];
		if (count($images) === 4) {
			break;
		}
	}
}
?>
<span class="report-count"><?php foreach ($images as [$image, $name]): ?>
	<img src="<?= $image->url() ?>" alt="<?= $name->esc('attr') ?>" loading="lazy">
<?php endforeach ?><?= $count ?> <?= $count === 1 ? 'Bericht' : 'Berichte' ?></span>
