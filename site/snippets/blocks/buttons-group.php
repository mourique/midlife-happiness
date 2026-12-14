<?php
use Kirby\Http\Url;

$buttons = $block->buttons()->toStructure();
?>
<?php if ($buttons->isNotEmpty()): ?>
	<div class="button-group">
		<?php foreach ($buttons as $button): ?>
			<?php
			$link = $button->link();
			$download = str_starts_with((string) $link, 'file://');
			$file = $download ? $link->toFile() : null;
			$url = $download ? $file?->url() : $link->toUrl();
			?>
			<?php if ($url === null || Url::hasDangerousScheme($link->value())): ?>
				<span role="link" aria-disabled="true"><?= $button->text()->esc() ?></span>
			<?php elseif ($file !== null): ?>
				<a href="<?= esc($url, 'attr') ?>" download>
					<?= $button->text()->esc() ?>
					<small><?= esc(strtoupper($file->extension()) . ' · ' . $file->niceSize()) ?></small>
				</a>
			<?php else: ?>
				<a href="<?= esc($url, 'attr') ?>"<?php if ($button->new_window()->toBool()): ?> target="_blank" rel="noopener noreferrer"<?php endif ?>>
					<?= $button->text()->esc() ?>
				</a>
			<?php endif ?>
		<?php endforeach ?>
	</div>
<?php endif ?>
