<ul>
	<?php foreach ($reports as $report): ?>
		<li><a href="<?= $report->url() ?>"><?= $report->title()->esc() ?></a></li>
	<?php endforeach ?>
</ul>
