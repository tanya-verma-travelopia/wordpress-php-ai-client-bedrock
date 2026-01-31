<?php

use Aysnc\WordPress\PHPCSFixer\Config;
use PhpCsFixer\Finder;

require_once __DIR__ . '/vendor/autoload.php';

$finder = Finder::create()
	->in( [
		__DIR__ . '/src',
		__DIR__ . '/tests',
	] );

return Config::create()->setFinder( $finder );
