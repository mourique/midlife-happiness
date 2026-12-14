<?php
$adventures = $page->children()->listed()->template('adventure');
snippet('layout', slots: true);
?>
<?php snippet('page-intro') ?>
<?php if ($adventures->isEmpty()): ?>
	<p>Noch keine Abenteuer vorhanden.</p>
<?php else: ?>
	<?php $blueprint = $adventures->first()->blueprint() ?>
	<div class="adventure-collection">
		<div class="adventure-filters">
			<button type="button" class="filter-toggle" aria-controls="adventure-filters">Filter</button>
			<script>
				const toggle = document.querySelector('.filter-toggle');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.addEventListener('click', () => {
					toggle.setAttribute('aria-expanded', toggle.getAttribute('aria-expanded') !== 'true');
				});
			</script>
			<form id="adventure-filters" method="get" action="<?= $page->url() ?>" aria-label="Abenteuer filtern">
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
		</div>

		<?php if ($adventures->isEmpty()): ?>
			<p>Keine Abenteuer passen zu diesen Filtern.</p>
		<?php else: ?>
			<?php
			$reportsByAdventure = $site->children()->template('reports')->children()
				->listed()->template('report')
				->group(fn ($report) => $report->adventure()->toPage()?->id() ?? '');
			?>
			<div class="adventures">
				<?php foreach ($adventures as $adventure): ?>
					<article>
						<?php snippet('adventure-cover', ['adventure' => $adventure]) ?>
						<h2>
							<a href="<?= $adventure->url() ?>"><?= $adventure->title()->esc() ?></a>
							<?php if ($count = $reportsByAdventure->get($adventure->id())?->count()): ?>
								<span class="report-count"><?= $count ?> <?= $count === 1 ? 'Bericht' : 'Berichte' ?></span>
							<?php endif ?>
						</h2>
						<?php snippet('adventure-description', ['adventure' => $adventure]) ?>
					</article>
				<?php endforeach ?>
			</div>
		<?php endif ?>
	</div>
<?php endif ?>
<?php endsnippet() ?>
