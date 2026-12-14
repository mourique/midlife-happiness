<?php if ($adventure->short_description()->isNotEmpty()): ?>
	<p><?= $adventure->short_description()->esc() ?></p>
<?php endif ?>
