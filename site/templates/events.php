<?php
$today = strtotime('today');
$events = $page->events()->toStructure()
	->filter(fn ($event) => ($event->date()->toDate() ?? $today) < $today)
	->sortBy('date', 'desc')
	->limit(5);
snippet('layout', slots: true);
?>
<?php snippet('page-intro') ?>

<h2 class="events-heading">Vergangene Events</h2>
<?php if ($events->isEmpty()): ?>
	<p>Noch keine vergangenen Events.</p>
<?php else: ?>
	<ul class="events">
		<?php foreach ($events as $event): ?>
			<?php $report = $event->report()->toPage() ?>
			<li>
				<time datetime="<?= $event->date()->toDate('Y-m-d') ?>"><?= $event->date()->toDate('d.m.Y') ?></time>
				<strong><?= $event->title()->esc() ?></strong>
				<?php if ($report?->isListed() && $report->intendedTemplate()->name() === 'report'): ?>
					<a href="<?= $report->url() ?>" aria-label="Bericht lesen: <?= $event->title()->esc('attr') ?>">Bericht lesen</a>
				<?php endif ?>
			</li>
		<?php endforeach ?>
	</ul>
<?php endif ?>

<section class="newsletter">
	<h2>Beim nächsten Mal dabei?</h2>
	<p>Abonniere meine Montagsmail. Im Newsletter erfährst du, wann und wo das nächste Mikro-Abenteuer stattfindet.</p>
	<form aria-label="Newsletter abonnieren">
		<label>
			E-Mail-Adresse
			<input type="email" autocomplete="email" placeholder="du@beispiel.de" disabled>
		</label>
		<button type="submit" disabled>Newsletter abonnieren</button>
	</form>
	<small>Die Anmeldung ist noch nicht möglich.</small>
</section>
<?php endsnippet() ?>
