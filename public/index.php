<?php

use Kirby\Cms\App as Kirby;

$base = dirname(__DIR__);
$data = $base . '/data';

require $base . '/vendor/autoload.php';

$kirby = new Kirby([
	'roots' => [
		'index'     => __DIR__,
		'base'      => $base,
		'site'      => $base . '/site',
		'data'      => $data,
		'content'   => $data . '/storage/content',
		'accounts'  => $data . '/storage/accounts',
		'languages' => $data . '/storage/languages',
		'license'   => $data . '/storage/.license',
		'cache'     => $data . '/runtime/cache',
		'logs'      => $data . '/runtime/logs',
		'sessions'  => $data . '/runtime/sessions',
	]
]);

echo $kirby->render();
