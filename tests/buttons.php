<?php
// Run with php -d zend.assertions=1 -d assert.exception=1 tests/buttons.php
use Kirby\Cms\App;
use Kirby\Cms\Block;
use Kirby\Cms\Fieldsets;
use Kirby\Filesystem\Dir;
use Kirby\Form\Form;

if (ini_get('zend.assertions') !== '1') {
	throw new RuntimeException('Run with php -d zend.assertions=1 tests/buttons.php');
}

require dirname(__DIR__) . '/vendor/autoload.php';

$root = sys_get_temp_dir() . '/buttons-' . bin2hex(random_bytes(8));
register_shutdown_function(fn () => Dir::remove($root));
Dir::make($root . '/content/home');
file_put_contents($root . '/content/home/default.txt', 'Title: Home');
file_put_contents($root . '/content/home/info.pdf', 'Example');
file_put_contents($root . '/content/home/info.pdf.txt', 'Uuid: exampleFile00001');

$kirby = new App([
	'roots' => ['index' => $root, 'site' => dirname(__DIR__) . '/site'],
	'options' => ['cache' => ['uuid' => ['type' => 'memory']]]
]);
$page = $kirby->page('home');
$form = new Form($page->blueprint()->fields(), $page);
$sets = $form->field('content_sections')->fieldsets();
assert(array_diff(array_keys(Fieldsets::DEFAULT), $sets->keys()) === []);
$fields = $sets->findByKey('buttons-group')->toArray()['tabs']['content']['fields'];
assert(array_keys($fields) === ['buttons']);
assert(array_keys($fields['buttons']['fields']) === ['text', 'link', 'new_window']);

$render = fn ($buttons) => (new Block([
	'type' => 'buttons-group', 'parent' => $page, 'content' => ['buttons' => $buttons]
]))->toHtml();
assert(trim($render([])) === '');
$html = $render([
	['text' => 'Mehr & <Infos>', 'link' => 'https://example.com', 'new_window' => true],
	['text' => 'Download', 'link' => 'file://exampleFile00001', 'new_window' => true],
	['text' => 'Fehlt', 'link' => 'file://missingFile00001'],
	['text' => 'Kontakt', 'link' => '#kontakt']
]);
assert(str_contains($html, 'Mehr &amp; &lt;Infos&gt;'));
assert(substr_count($html, 'target="_blank" rel="noopener noreferrer"') === 1);
assert(str_contains($html, 'download>') && str_contains($html, 'PDF · '));
assert(str_contains($html, 'aria-disabled="true">Fehlt</span>'));
assert(str_contains(html_entity_decode($html), 'href="#kontakt"'));
