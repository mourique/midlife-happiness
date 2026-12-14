<?php foreach ($layouts as $layout): ?>
	<div class="row">
		<?php foreach ($layout->columns() as $column): ?>
			<div class="col" style="--span: <?= $column->span() ?>">
				<?= $column->blocks() ?>
			</div>
		<?php endforeach ?>
	</div>
<?php endforeach ?>
