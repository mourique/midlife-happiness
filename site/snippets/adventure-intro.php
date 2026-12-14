<?php if ($image = $adventure->cover()->toFile()): ?>
	<img src="<?= $image->url() ?>" alt="<?= $image->alt()->esc('attr') ?>" loading="lazy">
<?php endif ?>
<?php if ($adventure->short_description()->isNotEmpty()): ?>
	<p><?= $adventure->short_description()->esc() ?></p>
<?php endif ?>
