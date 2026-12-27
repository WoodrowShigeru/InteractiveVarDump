<?php

namespace InteractiveVarDump;


/**
 * Wrapper class for actual calls.
 *
 * @since version 1.3.0
 */
class InteractiveVarDump {

	/**
	 * @var bool $is_initialized
	 *   Whether the library has been initalized yet.
	 */
	private static bool $is_initialized = FALSE;



	//=============== CONSTRUCTOR ===============//
	//=============== METHODS ===============//

	/**
	 * Dump a given variable in an interactive tree; for debugging convenience.
	 *
	 * @param mixed $subject
	 *   The variable to dump.
	 *
	 * @param ?string $pretext
	 *   Optional message to preface the dump with. The pretext is never part
	 *   of the returned value of the `return` configuration.
	 *
	 * @param mixed[]|null $config
	 *   Optional configuration for further control. See README for further
	 *   info.
	 *
	 * @return ?Tree
	 *   Returns or prints, depending on `return` configuration.
	 */
	public static function dump( mixed $subject, ?string $pretext = NULL, ?array $config = NULL ): ?Tree {

		if (!static::$is_initialized) {
			$portablify = fn(string $path): string => str_replace('/', DIRECTORY_SEPARATOR, $path);
			$dir = __DIR__ .'/../';

			// apply necessary includes. Doesn't matter where in the DOM you are (in DEV environments).

			echo '<style type="text/css">';
				include $portablify($dir .'css/style.min.css');
			echo '</style>';

			echo '<script>';
				include $portablify($dir .'js/jquery.js');
			echo '</script>';

			echo '<script>';
				include $portablify($dir .'js/debounce.min.js');
			echo '</script>';

			echo '<script>';
				include $portablify($dir .'js/script.js');
			echo '</script>';

			static::$is_initialized = TRUE;
		}

		if (isset($pretext)) {
			echo $pretext .':<br />';
		}

		$tree = new Tree($subject, $config);
		if (($config['return'] ?? FALSE) === TRUE) {
			return $tree->get();

		} else {
			echo $tree->render();
		}
	}


	/**
	 * Simple and quick shortcut for the native var_dump() method, but wrapped
	 * in ‹pre› tags.
	 *
	 * @param mixed $subject
	 *   The variable to dump.
	 *
	 * @param ?string $pretext
	 *   Optional message to prefix the dump with.
	 *
	 * @return void
	 */
	public static function simple( mixed $subject, ?string $pretext = NULL ) {

		if ($pretext) {
			echo $pretext .':<br />';
		}

		echo '<pre style="white-space: pre-wrap;">'; var_dump($subject); echo '</pre><br />';
	}




	//=============== GETTERS/SETTERS ===============//
}

