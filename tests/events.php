<?php
// Run with php -d zend.assertions=1 -d assert.exception=1 tests/events.php
use Kirby\Cms\App;
use Kirby\Data\Yaml;
use Kirby\Filesystem\Dir;
use Kirby\Form\Form;

if (ini_get('zend.assertions') !== '1') {
	throw new RuntimeException('Run with php -d zend.assertions=1 tests/events.php');
}

require dirname(__DIR__) . '/vendor/autoload.php';

$events = [];
foreach ([6, 0, 3, 5, -1, 1, 4, 2] as $daysAgo) {
	$events[] = [
		'date' => date('Y-m-d', strtotime(-$daysAgo . ' days')),
		'title' => "Event $daysAgo",
		'report' => match ($daysAgo) {
			1 => ['page://listedReport0001'],
			2 => ['page://hiddenReport0002'],
			3 => ['page://missingReport003'],
			default => []
		}
	];
}

$root = sys_get_temp_dir() . '/events-' . bin2hex(random_bytes(8));
register_shutdown_function(fn () => Dir::remove($root));
$kirby = new App([
	'roots' => ['index' => $root, 'site' => dirname(__DIR__) . '/site'],
	'options' => ['cache' => ['uuid' => ['type' => 'memory']]],
	'site' => ['children' => [
		['slug' => 'home'],
		['slug' => 'events', 'template' => 'events', 'num' => 1, 'content' => ['events' => Yaml::encode($events)]],
		['slug' => 'berichte', 'template' => 'reports', 'num' => 2, 'children' => [
			['slug' => 'eins', 'template' => 'report', 'num' => 1, 'content' => ['uuid' => 'listedReport0001']],
			['slug' => 'zwei', 'template' => 'report', 'content' => ['uuid' => 'hiddenReport0002']]
		]]
	]]
]);

$page = $kirby->page('events');
$field = (new Form($page->blueprint()->fields(), $page))->field('events')->form()->field('report');
assert(!$field->multiple() && !$field->required());
assert($page->query($field->query())->keys() === ['berichte/eins']);

$html = $page->render();
preg_match_all('~<strong>(.*?)</strong>~', $html, $titles);
assert($titles[1] === ['Event 1', 'Event 2', 'Event 3', 'Event 4', 'Event 5']);
preg_match('~<main>(.*?)</main>~s', $html, $main);
preg_match_all('~<a href="([^"]+)"~', $main[1], $links);
assert($links[1] === [$kirby->page('berichte/eins')->url()]);
assert(preg_match('~<input type="email"[^>]* disabled>~', $main[1]));
assert(str_contains($main[1], '<button type="submit" disabled>'));
