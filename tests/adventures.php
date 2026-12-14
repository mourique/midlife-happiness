<?php
// Run with php -d zend.assertions=1 -d assert.exception=1 tests/adventures.php
use Kirby\Cms\App;
use Kirby\Filesystem\Dir;

if (ini_get('zend.assertions') !== '1') {
	throw new RuntimeException('Run with php -d zend.assertions=1 tests/adventures.php');
}

require dirname(__DIR__) . '/vendor/autoload.php';

$root = sys_get_temp_dir() . '/adventures-' . bin2hex(random_bytes(8));
register_shutdown_function(fn () => Dir::remove($root));

$overview = function (array $query) use ($root) {
	$kirby = new App([
		'roots' => ['index' => $root, 'site' => dirname(__DIR__) . '/site'],
		'options' => ['cache' => ['uuid' => ['type' => 'memory']]],
		'request' => ['query' => $query],
		'site' => ['children' => [
			['slug' => 'home'],
			['slug' => 'reisen', 'template' => 'adventures', 'num' => 1, 'children' => [
				['slug' => 'meer', 'template' => 'adventure', 'num' => 1, 'content' => [
					'title' => 'Meer', 'duration' => 'short', 'budget' => 'free', 'preparation_time' => 'none'
				]],
				['slug' => 'berg', 'template' => 'adventure', 'num' => 2, 'content' => [
					'title' => 'Berg', 'duration' => 'short', 'budget' => 'low', 'preparation_time' => 'long'
				]],
				['slug' => 'wald', 'template' => 'adventure', 'content' => ['title' => 'Wald']]
			]]
		]]
	]);

	return $kirby->page('reisen')->render();
};

$html = $overview([]);
assert(substr_count($html, '<article>') === 2);
assert(!str_contains($html, 'report-count'));
$html = $overview(['duration' => 'short', 'budget' => 'free']);
assert(str_contains($html, '>Meer</a>') && !str_contains($html, '>Berg</a>'));
assert(str_contains($html, 'value="free" selected'));
assert(str_contains($overview(['duration' => 'long']), 'Keine Abenteuer passen'));
assert(str_contains($overview(['budget' => 'free', 'preparation_time' => 'long']), 'Keine Abenteuer passen'));
assert(substr_count($overview(['duration' => ['short'], 'budget' => 'unknown']), '<article>') === 2);
