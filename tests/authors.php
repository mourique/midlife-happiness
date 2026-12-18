<?php
// Run with php -d zend.assertions=1 -d assert.exception=1 tests/authors.php
use Kirby\Cms\App;
use Kirby\Filesystem\Dir;
use Kirby\Form\Form;

if (ini_get('zend.assertions') !== '1') {
	throw new RuntimeException('Run with php -d zend.assertions=1 tests/authors.php');
}

require dirname(__DIR__) . '/vendor/autoload.php';

$root = sys_get_temp_dir() . '/authors-' . bin2hex(random_bytes(8));
register_shutdown_function(fn () => Dir::remove($root));
$gif = base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==');
$pages = [
	'home/default.txt' => 'Title: Home',
	'1_team/authors.txt' => 'Title: Team',
	'1_team/1_anna/author.txt' => "Title: Anna & Co\n\n----\n\nBio: Meer <Berg>\n\n----\n\nWebsite: https://example.org\n\n----\n\nPhoto: - file://portraitFile0001\n\n----\n\nAutograph: - signature.gif",
	'1_team/1_anna/anna.gif' => $gif,
	'1_team/1_anna/signature.gif' => $gif,
	'1_team/1_anna/anna.gif.txt' => "Uuid: portraitFile0001\n\n----\n\nAlt: Anna",
	'1_team/2_max/author.txt' => 'Title: Max',
	'1_team/lisa/author.txt' => "Title: Lisa\n\n----\n\nWebsite: javascript:alert(1)",
	'1_team/_drafts/tom/author.txt' => 'Title: Tom',
	'1_team/3_lee/author.txt' => "Title: Lee\n\n----\n\nPhoto: - lee.gif",
	'1_team/3_lee/lee.gif' => $gif,
	'2_reisen/adventures.txt' => 'Title: Reisen',
	'2_reisen/1_meer/adventure.txt' => 'Title: Meer',
	'3_berichte/reports.txt' => 'Title: Berichte'
];
foreach (['anna', 'anna', 'max', 'lisa', 'lee'] as $index => $author) {
	$number = $index + 1;
	$pages["3_berichte/{$number}_reise-$number/report.txt"] =
		"Title: Reise $number\n\n----\n\nAdventure: - reisen/meer\n\n----\n\nAuthor: - team/$author";
}
foreach ($pages as $path => $content) {
	$file = $root . '/content/' . $path;
	Dir::make(dirname($file));
	file_put_contents($file, $content);
}

$kirby = new App([
	'roots' => ['index' => $root, 'site' => dirname(__DIR__) . '/site'],
	'options' => ['cache' => ['uuid' => ['type' => 'memory']]]
]);
$anna = $kirby->page('team/anna');
$directory = $kirby->page('team')->render();
assert(str_contains($directory, 'href="' . $anna->url() . '">Anna &amp; Co</a>'));
assert(str_contains($directory, '>Max</a>'));
assert(!str_contains($directory, 'Lisa') && !str_contains($directory, 'Tom'));

$html = html_entity_decode($anna->render());
assert(str_contains($html, 'anna.gif" alt="Anna"'));
assert(str_contains($html, 'href="https://example.org"'));
assert(str_contains($anna->render(), 'Meer &lt;Berg&gt;'));

$empty = $kirby->page('team/max')->render();
assert(!str_contains($empty, '<img') && !str_contains($empty, '<p>'));
assert(!str_contains($kirby->page('team/lisa')->render(), 'Website'));

$report = $kirby->page('berichte/reise-1');
$field = (new Form($report->blueprint()->fields(), $report))->field('author');
assert(!$field->multiple() && !$field->required());
assert($report->query($field->query())->keys() === ['team/anna', 'team/max', 'team/lee']);

$card = $report->render();
assert(str_contains($card, 'href="' . $anna->url() . '" rel="author"'));
assert(str_contains($card, 'Anna &amp; Co') && str_contains($card, '/anna-'));
$noPhoto = $kirby->page('berichte/reise-3')->render();
assert(str_contains($noPhoto, 'rel="author"') && !str_contains($noPhoto, '<img'));
assert(!str_contains($kirby->page('berichte/reise-4')->render(), 'rel="author"'));

$overview = $kirby->page('reisen')->render();
assert(str_contains($overview, '5 Berichte'));
assert(substr_count($overview, '<img') === 2);
assert(str_contains($overview, '/signature-') && str_contains($overview, '/lee-'));
