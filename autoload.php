<?php
/**
 * InteractiveVarDump
 *
 * @copyright "Copyright" © 2016-2024
 * @author Rafael Cieslik <woodrow.shigeru@gmx.net>
 */

use InteractiveVarDump\Ivd;
use InteractiveVarDump\Tree;


// TODO  new insight: this ↓ first function is wrong. I don't need to manually do what vendor/autoload.php is already doing. This autoload.php wrapper – solely there to add the shorthands – should merely require `./vendor/autoload.php`.

ini_set('display_errors', 1);		// temp.
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once str_replace('/', DIRECTORY_SEPARATOR, __DIR__ .'/vendor/autoload.php');

// print_r(class_exists(Tree::class));


// autoloader magic.
// spl_autoload_register(function($class) {

// 	$file = str_replace('\\', DIRECTORY_SEPARATOR, $class);
// 	$file = implode(DIRECTORY_SEPARATOR, array(
// 		dirname(__FILE__),
// 		'classes',
// 		$class .'.class.php',
// 	));

// 	if (file_exists($file)) {
// 		require_once $file;
// 	}
// });


// conflict with another package.
if (function_exists('ivd')) {
	trigger_error(
		'"ivd" function already exists. Could not initialize InteractiveVarDump.',
		E_USER_WARNING
	);

} else {
	/**
	 * Shorthand wrapper for the main method.
	 *
	 * See {@see \InteractiveVarDump\InteractiveVarDump::dump()
	 * InteractiveVarDump::dump()} for more info.
	 *
	 * @param mixed $subject
	 * @param string|null $pretext
	 * @param array $config
	 *
	 * @return Tree|null
	 */
	function ivd( ...$args ) {

		return Ivd::dump(...$args);
	}
}  // end of ( ivd didn't exist yet )




if (function_exists('qvd')) {
	trigger_error(
		'"qvd" function already exists. Could not add shortcut.',
		E_USER_WARNING
	);

} else {
	/**
	 * Shorthand wrapper for the simpler, secondary method.
	 *
	 * @param mixed $subject
	 *   The variable to dump.
	 *
	 * @param string $pretext
	 *   Optional message to prefix the dump with.
	 *
	 * @return null
	 */
	function qvd( ...$args ) {

		Ivd::simple(...$args);
	}
}

