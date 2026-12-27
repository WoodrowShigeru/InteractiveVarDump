<?php
/**
 * InteractiveVarDump
 *
 * @copyright "Copyright" © 2016-2026
 * @author Rafael Cieslik <woodrow.shigeru@gmx.net>
 */

use InteractiveVarDump\Ivd;
use InteractiveVarDump\Node;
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







if (function_exists('ivd_e')) {
	trigger_error(
		'"ivd_e" function already exists. Could not add shortcut.',
		E_USER_WARNING
	);

} else {
	/**
	 * Escape a given variable for rendering output in an HTML environment.
	 *
	 * @since 1.4.0
	 *
	 * @param mixed $var
	 *   Any scalar; any string, numeric or boolean value.
	 *
	 * @return string
	 *   Returns an encoded, render-safe string. Returns an empty string for unsupported variable types.
	 */
	function ivd_e( mixed $var ): string {

		switch (TRUE) {
			case is_bool($var): {
				return $var   ? 'true'   : 'false';
			}

			case is_numeric($var): {
				return (string) $var;
			}

			case is_string($var): {
				return htmlspecialchars(
					$var, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML401, 'UTF-8', FALSE
				);
			}

			default: {
				return '';
			}
		}
	}
}







if (function_exists('ivd_raw')) {
	trigger_error(
		'"ivd_raw" function already exists. Could not add shortcut.',
		E_USER_WARNING
	);

} else {
	/**
	 * Conscious choice not to escape.
	 *
	 * This is just about silent communication with other developers (including older selfs).
	 *
	 * @since 1.4.0
	 *
	 * @param mixed $var
	 *   Irrelephant.
	 *
	 * @return mixed
	 *   Returns unchanged.
	 */
	function ivd_raw( mixed $var ): string {

		return $var;
	}
}

