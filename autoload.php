<?php
/**
 * InteractiveVarDump
 *
 * @copyright "Copyright" © 2016-2026
 * @author Rafael Cieslik <woodrow.shigeru@gmx.net>
 */

use InteractiveVarDump\Ivd;
use InteractiveVarDump\Tree;

require_once str_replace('/', DIRECTORY_SEPARATOR, __DIR__ .'/vendor/autoload.php');


// conflict with another package.
if (function_exists('ivd')) {
	trigger_error(
		'"ivd" function already exists. Could not initialize InteractiveVarDump.',
		E_USER_WARNING
	);


} else {
	// ivd doesn't exist yet.

	/**
	 * Shorthand wrapper for the main method.
	 *
	 * See {@see \InteractiveVarDump\InteractiveVarDump::dump()
	 * InteractiveVarDump::dump()} for more info.
	 *
	 * @param mixed ...$args
	 *
	 * @return ?Node
	 */
	function ivd( ...$args ): ?Node {

		return Ivd::dump(...$args);
	}
}




if (function_exists('qvd')) {
	trigger_error(
		'"qvd" function already exists. Could not add shortcut.',
		E_USER_WARNING
	);

} else {
	/**
	 * Shorthand wrapper for the simpler, secondary method.
	 *
	 * @param mixed ...$args
	 *
	 * @return void
	 */
	function qvd( ...$args ) {

		Ivd::simple(...$args);
	}
}

