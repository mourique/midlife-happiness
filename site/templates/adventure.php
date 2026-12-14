<?php
$instructions = $page->instructions()->toLayouts();
snippet('layout', slots: true);
?>
<h1><?= $page->title()->esc() ?></h1>
<div class="row" style="--span: 6">
	<div class="col">
		<?php snippet('adventure-description', ['adventure' => $page]) ?>

		<?php if ($instructions->isNotEmpty()): ?>
			<h2>Anleitung</h2>
			<?php snippet('sections/content-sections', ['layouts' => $instructions]) ?>
		<?php endif ?>
	</div>

	<aside class="col">
		<?php snippet('adventure-cover', ['adventure' => $page]) ?>

		<?php foreach (['duration', 'budget', 'preparation_time'] as $name): ?>
			<?php
			$field = $page->blueprint()->field($name);
			$option = $field['options'][$page->content()->get($name)->value()] ?? null;
			?>
			<?php if ($option !== null): ?>
				<p><strong><?= esc($field['label']) ?>:</strong> <?= esc($option) ?></p>
			<?php endif ?>
		<?php endforeach ?>

		<?php if ($page->materials()->isNotEmpty()): ?>
			<h2>Materialien</h2>
			<p><?= nl2br($page->materials()->esc()) ?></p>
		<?php endif ?>

		<?php snippet('related-reports', ['adventure' => $page]) ?>
	</aside>
</div>
<?php endsnippet() ?>
