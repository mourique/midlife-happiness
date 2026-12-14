<?php
$siteTitle = $site->title()->or('Midlife Happiness');
$menu = $site->children()->listed();
$layouts = $page->content_sections()->toLayouts();
$headings = $layouts->toBlocks()->filterBy('type', 'heading');
?>
<!doctype html>
<html lang="de">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $page->title()->esc() ?> – <?= $siteTitle->esc() ?></title>
	<?= css('assets/styles.css') ?>
</head>
<body>
	<header>
		<a class="title-bar" href="<?= $site->url() ?>"><?= $siteTitle->esc() ?></a>
		<?php if ($menu->isNotEmpty()): ?>
			<nav aria-label="Hauptmenü">
				<?php foreach ($menu as $item): ?>
					<a href="<?= $item->url() ?>"<?= $item->isActive() ? ' aria-current="page"' : '' ?>><?= $item->title()->esc() ?></a>
				<?php endforeach ?>
			</nav>
		<?php endif ?>
	</header>

	<main>
		<div class="document">
			<?php if ($headings->filterBy('level', 'h1')->isEmpty()): ?>
				<h1><?= $page->title()->esc() ?></h1>
			<?php endif ?>
			<?php snippet('sections/content-sections', ['layouts' => $layouts]) ?>
		</div>
	</main>

	<footer class="status-bar">
		<?php foreach ($site->breadcrumb() as $crumb): ?>
			<?php if ($crumb->isActive()): ?>
				<span aria-current="page"><?= $crumb->title()->esc() ?></span>
			<?php else: ?>
				<a href="<?= $crumb->url() ?>"><?= $crumb->title()->esc() ?></a> /
			<?php endif ?>
		<?php endforeach ?>
	</footer>
</body>
</html>
