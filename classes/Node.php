<?php

namespace InteractiveVarDump;

use ReflectionObject;


/**
 * Node representing a scalar value, array, object.
 */
class Node {

	const LIMIT_TEXT =
		'<span class="ivd__alert  ivd__alert--danger">
			Maximal depth reached. Aborting. <br />
			See docs for modifying `max_depth` value.
		</span>'
	;


	/**
	 * @var string $type
	 *   The type of the current node value.
	 */
	private string $type = '';

	/**
	 * @var string $classname
	 *   The classname for objects.
	 */
	private string $classname = '';

	/**
	 * @var mixed $obj
	 *   The raw value of the current Node.
	 */
	private mixed $obj = NULL;

	/**
	 * @var bool $is_flat
	 *   Whether the current Node value is scalar or not.
	 */
	private bool $is_flat = TRUE;		// = scalar or NULL

	/**
	 * @var int $max_depth
	 *   The maximum depth carried over from the parent Tree object.
	 */
	private int $max_depth = 10;

	/**
	 * @var int $current_depth
	 *   The tree depth of the current Node.
	 */
	private int $current_depth = 0;



	//=============== CONSTRUCTOR ===============//

	/**
	 * Create an instance of this class.
	 *
	 * @param mixed $subject
	 *   The variable or sub-variable to process.
	 *
	 * @param ?int $max_depth
	 *   Optional. The maximum recursion depth.
	 *
	 * @param ?int $current_depth
	 *   The current recursion depth.
	 *
	 * @return Node
	 */
	public function __construct( mixed $subject, ?int $max_depth = 10, ?int $current_depth = 0 ) {

		$this->type = isset($subject)   ? gettype($subject)   : 'null';

		if (is_object($subject)) {
			$this->classname = get_class($subject);
		}

		if ($max_depth < 1) {
			$max_depth = 10;
		}

		$this->obj = $subject;

		$this->is_flat = is_scalar($subject) || !isset($subject);

		$this->max_depth = $max_depth;
		$this->current_depth = $current_depth;
	}




	//=============== METHODS ===============//

	/**
	 * Render the node.
	 *
	 * @since 1.0.1
	 *
	 * @return void
	 */
	public function render() {

		// Note: the connotation like this is on purpose.
		//
		//   '<lorem>'
		//  .  '<ipsum>'
		//
		// It solves a styling issue regarding the whitespace.
		// ------------------

		if ($this->is_flat) {
			return $this->renderScalar();
		}

		if (is_array($this->obj)) {
			return $this->renderArray();
		}

		if (is_object($this->obj)) {
			return $this->renderObject();
		}

		// not Array, not Object, not Scalar – fallback for unexpected
		// situations.
		$out = 'unexpected type: '. $this->type;

		// prevent too deep nestings.
		if ($this->current_depth >= $this->max_depth) {
			$out .= self::LIMIT_TEXT;

		} else {
			$sub = new Node($this->obj, $this->max_depth, $this->current_depth +1);
			$out .= $sub->render();
		}

		return $out;
	}


	/**
	 * Render an array node.
	 *
	 * @since 1.3.0
	 *
	 * @return void
	 */
	private function renderArray() {

		$length = count($this->obj);

		if (!$length) {
			return
				'<span class="ivd__scalar  ivd__value-wrapper  ivd--inline">'
			.		'array(0) '
			.		'<span class="ivd--noncolor">{}</span>'
			.	'</span>'
			;
		}


		$out = strtr(
			'<span class="ivd__controller">'
		.		'array(––length)'
		.	'</span> '
		.	'{'
		.		'<span class="ivd__content"'
		.		' data-depth="––depth">', [

			'––length'	=> ivd_raw($length),
			'––depth'	=> ivd_e($this->current_depth),
		]);

		// prevent too deep nestings.
		if ($this->current_depth >= $this->max_depth) {
			$out .= self::LIMIT_TEXT;

		} else {
			foreach($this->obj as $key => $element) {

				$key_string = strtr(
					'––maybequote<span class="ivd__key-core">––key</span>––maybequote', [

					'––maybequote'	=> ivd_raw((is_integer($key)   ? ''   : '"')),
					'––key'			=> ivd_e($key),
				]);

				$sub = new Node($element, $this->max_depth, $this->current_depth +1);

				$out .= strtr(
					'<span class="ivd__item">'
				.		'<span class="ivd__key" data-type="array-key">––keystring</span>'
				.		'<span class="ivd__arrow">=></span>––dom'
				.	'</span><!-- /.ivd__item -->', [

					'––keystring'	=> ivd_raw($key_string),
					'––dom'			=> ivd_raw($sub->render()),
				]);
			}
		}

		$out .=
				'</span><!-- /.ivd__content -->'
		.	'}'
		;

		return $out;
	}


	/**
	 * Render an object node.
	 *
	 * @since 1.3.0
	 *
	 * @return void
	 */
	private function renderObject() {

		$out = '';

		// be prepared.
		$reflection = new ReflectionObject($this->obj);
		$reflective_properties = [];
		$tmp = $reflection->getProperties();

		// kick the static stuff (for child classes), we don't need it.
		foreach ($tmp as $property) {
			if (!$property->isStatic()) {
				$reflective_properties[] = $property;
			}
		}
		unset($tmp);


		// count actual properties.
		$length = count($reflective_properties);

		if (!$length) {
			return sprintf(
				'<span class="ivd__value-wrapper  ivd--inline">'
			.		'object(%s) (0) '
			.		'<span class="ivd--noncolor">{}</span>'
			.	'</span>',

				ivd_e($this->classname)
			);
		}

		$out .= strtr(
			'<span class="ivd__controller">'
		.		'object(––class) (––length)'
		.	'</span> '
		.	'{'
		.		'<span class="ivd__content"'
		.		' data-depth="––depth">', [

			'––class'	=> ivd_e($this->classname),
			'––length'	=> ivd_e($length),
			'––depth'	=> ivd_e($this->current_depth),
		]);

		// prevent too deep nestings.
		if ($this->current_depth >= $this->max_depth) {
			$out .= sprintf(
					'%s</span><!-- /.ivd__content -->'
			.	'}',

				ivd_raw(self::LIMIT_TEXT)
			);

			return $out;
		}


		foreach($reflective_properties as $property) {
			// prepare key string.
			$key_string = '';
			$visibility_class = '';

			if ($property->isPrivate()) {
				$key_string = sprintf(':"%s":private',   ivd_e($property->class));
				$visibility_class = '  ivd--private';

			} elseif ($property->isProtected()) {
				$key_string = ':protected';
				$visibility_class = '  ivd--protected';

			} else {
				$visibility_class = '  ivd--public';
			}

			if (!empty($key_string)) {
				$key_string = sprintf(
					'<span class="ivd--noncolor">%s</span>',   ivd_raw($key_string)
				);
			}


			// apply "ivd value" structure and display the value recursively (could be an object).

			$value = '{UNKNOWN-PROPERTY-VALUE}';

			// quickfix:
			// if not PHP 7.4 or higher.
			if (version_compare(PHP_VERSION, '7.4') < 0) {
				$value = $property->getValue($this->obj);
				//
				// Note: just let crashes happen if they do. I don't aim to support <7.4, so this is
				//   just a way to not hold me back right now.
				// TODO  return here and clean up once we have a proper PHP version.

			} else {
				$value =
					// this method requires PHP 7.4.
					$property->isInitialized($this->obj)
				?	$property->getValue($this->obj)
				:	'{UNINITIALIZED-PROPERTY}'
				;
			}


			$sub = new Node(
				$value,
				$this->max_depth,
				$this->current_depth +1
			);

			$out .= strtr(
				'<span class="ivd__item  ––visibisi">'
			.		'<span class="ivd__key" data-type="object-prop">'
			.			'"<span class="ivd__key-core">––propname</span>"––keystring'
			.		'</span>'
			.		'<span class="ivd__arrow">=></span>––node'
			.	'</span><!-- /.ivd__item -->', [

				'––visibisi'	=> ivd_e($visibility_class),
				'––propname'	=> ivd_e($property->name),
				'––keystring'	=> ivd_raw($key_string),
				'––node'		=> ivd_raw($sub->render()),
			]);
		}  // end of ( each: property )

		$out .=
				'</span><!-- /.ivd__content -->'
		.	'}'
		;

		return $out;
	}


	/**
	 * Render a scalar node.
	 *
	 * @since 1.3.0
	 *
	 * @return void
	 */
	private function renderScalar() {

		$out = '';
		$styled_value = sprintf('<span class="ivd__value">%s</span>',   ivd_e($this->obj));

		switch ($this->type) {

			case 'string':
				$length = strlen($this->obj);
				$length_entity_test = strlen(html_entity_decode($this->obj, ENT_QUOTES));

				$out = sprintf(
					'string(%d) "%s"',
					ivd_e($length),
					ivd_raw($styled_value)
				);

				if ($length !== $length_entity_test) {
					$out .= ' (HTML-entity detected)';
				}
				break;


			case 'integer':
				$out = sprintf('int(%s)',   ivd_raw($styled_value));
				break;


			case 'double':
				$out = sprintf('float(%s)',   ivd_raw($styled_value));
				break;


			case 'boolean':
				$out = sprintf('bool(<span class="ivd__value">%s</span>)',   ivd_e($this->obj));
				break;


			case 'null':
				$out = '<span class="ivd__value">NULL</span>';
				break;


			default:
				$out = 'Unsupported variable type: ' .ivd_e($this->type);
				break;

		}  // end of ( switch: type )


		return sprintf(
			'<span class="ivd__scalar  ivd__value-wrapper  ivd--inline">'
		.		'%s'
		.		'<span class="ivd__btn-group">'
		.			'<button type="button" class="ivd__btn  ivd__copy-value">Copy</button>'
		.		'</span>'
		.	'</span>',
			ivd_raw($out)
		);
	}




	//=============== GETTERS/SETTERS ===============//

	/**
	 * Get the $obj property.
	 *
	 * @since 1.0.1
	 *
	 * @return mixed
	 */
	public function getObject(): mixed {

		return $this->obj;
	}


	/**
	 * Get the $type property.
	 *
	 * @since 1.0.1
	 *
	 * @return string
	 */
	public function getType(): string {

		return $this->type;
	}


	/**
	 * Get the $classname property.
	 *
	 * @since 1.0.1
	 *
	 * @return string
	 */
	public function getClassname(): string {

		return $this->classname;
	}


	/**
	 * Get the $is_flat property.
	 *
	 * @since 1.0.1
	 *
	 * @return bool
	 */
	public function isFlat(): bool {

		return $this->is_flat;
	}
}

