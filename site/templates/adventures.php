<?php
$adventures = $page->children()->listed()->template('adventure');
snippet('layout', slots: true);
?>
<?php snippet('page-intro') ?>
<?php if ($adventures->isEmpty()): ?>
	<p>Noch keine Abenteuer vorhanden.</p>
<?php else: ?>
	<?php $blueprint = $adventures->first()->blueprint() ?>
	<form class="adventure-filters" method="get" action="<?= $page->url() ?>" aria-label="Abenteuer filtern">
		<?php foreach (['duration', 'budget', 'preparation_time'] as $name): ?>
			<?php
			$field = $blueprint->field($name);
			$value = get($name);
			if (is_string($value) && isset($field['options'][$value])) {
				$adventures = $adventures->filterBy($name, $value);
			}
			?>
			<label>
				<?= esc($field['label']) ?>
				<select name="<?= $name ?>">
					<option value="">Alle</option>
					<?php foreach ($field['options'] as $key => $label): ?>
						<option value="<?= esc($key, 'attr') ?>"<?= $key === $value ? ' selected' : '' ?>><?= esc($label) ?></option>
					<?php endforeach ?>
				</select>
			</label>
		<?php endforeach ?>
		<div>
			<button type="submit">Filtern</button>
			<a href="<?= $page->url() ?>">Zurücksetzen</a>
		</div>
	</form>

	<?php if ($adventures->isEmpty()): ?>
		<p>Keine Abenteuer passen zu diesen Filtern.</p>
	<?php else: ?>
		<div class="adventures">
			<?php foreach ($adventures as $adventure): ?>
				<article>
					<h2><a href="<?= $adventure->url() ?>"><?= $adventure->title()->esc() ?></a></h2>
					<?php snippet('adventure-cover', ['adventure' => $adventure]) ?>
					<?php snippet('adventure-description', ['adventure' => $adventure]) ?>
				</article>
			<?php endforeach ?>
		</div>
	<?php endif ?>
<?php endif ?>
<?php endsnippet() ?>
