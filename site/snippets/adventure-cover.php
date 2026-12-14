<?php if ($image = $adventure->cover()->toFile()): ?>
	<img src="<?= $image->url() ?>" alt="<?= $image->alt()->esc('attr') ?>" loading="lazy">
<?php endif ?>
