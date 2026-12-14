<?php
// Run with php -d zend.assertions=1 -d assert.exception=1 tests/reports.php
use Kirby\Cms\App;
use Kirby\Filesystem\Dir;
use Kirby\Form\Form;

if (ini_get('zend.assertions') !== '1') {
	throw new RuntimeException('Run with php -d zend.assertions=1 tests/reports.php');
}

require dirname(__DIR__) . '/vendor/autoload.php';

$report = fn ($slug, $num, $adventure) => [
	'slug' => $slug, 'num' => $num, 'template' => 'report',
	'content' => ['title' => $slug, 'adventure' => "- page://$adventure"]
];

$root = sys_get_temp_dir() . '/reports-' . bin2hex(random_bytes(8));
register_shutdown_function(fn () => Dir::remove($root));
$kirby = new App([
	'roots' => ['index' => $root, 'site' => dirname(__DIR__) . '/site'],
	'options' => ['cache' => ['uuid' => ['type' => 'memory']]],
	'site' => ['children' => [
		['slug' => 'home'],
		['slug' => 'reisen', 'template' => 'adventures', 'num' => 1, 'children' => [
			['slug' => 'meer', 'template' => 'adventure', 'num' => 1, 'content' => ['uuid' => 'adventureSea0001']],
			['slug' => 'berg', 'template' => 'adventure', 'num' => 2, 'content' => ['uuid' => 'adventureHill002']],
			['slug' => 'wald', 'template' => 'adventure']
		]],
		['slug' => 'berichte', 'template' => 'reports', 'num' => 2, 'children' => [
			$report('eins', 1, 'adventureSea0001'),
			$report('zwei', 2, 'adventureSea0001'),
			$report('drei', 3, 'adventureHill002'),
			$report('versteckt', null, 'adventureSea0001')
		], 'drafts' => [$report('entwurf', null, 'adventureSea0001')]]
	]]
]);

$page = $kirby->page('berichte/eins');
$field = (new Form($page->blueprint()->fields(), $page))->field('adventure');
assert(!$field->multiple() && $field->required());
assert($page->query($field->query())->keys() === ['reisen/meer', 'reisen/berg']);

$links = function ($id) use ($kirby) {
	$html = $kirby->page($id)->render();
	preg_match('~<main>(.*?)</main>~s', $html, $main);
	preg_match_all('~<a href="([^"]+)"~', $main[1], $matches);
	return $matches[1];
};
$one = $page->url();
$two = $kirby->page('berichte/zwei')->url();
$three = $kirby->page('berichte/drei')->url();
$sea = $kirby->page('reisen/meer')->url();
$collection = $kirby->page('reisen')->render();
preg_match_all('~<span class="report-count">([^<]+)</span>~', $collection, $badges);
assert($badges[1] === ['2 Berichte', '1 Bericht']);

assert($links('berichte') === [$one, $two, $three]);
assert($links('reisen/meer') === [$one, $two]);
assert($links('berichte/eins') === [$sea, $two]);
assert($links('berichte/zwei') === [$sea, $one]);
assert($links('reisen/berg') === [$three]);
assert($links('berichte/drei') === [$kirby->page('reisen/berg')->url()]);
