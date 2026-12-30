<?php

namespace InteractiveVarDump;


/**
 * Tree representation of any given variable.
 */
class Tree {

	const COLOR_MODE_ALL	= 'all';
	const COLOR_MODE_LINK	= 'link';
	const COLOR_MODE_BOX	= 'box';
	const COLOR_MODE_NONE	= 'none';

	const COLOR_MODES	= [
		self::COLOR_MODE_ALL,
		self::COLOR_MODE_LINK,
		self::COLOR_MODE_BOX,
		self::COLOR_MODE_NONE,
	];


	/**
	 * @var Node $root
	 *   The root node.
	 */
	private Node $root;

	/**
	 * @var string $color_mode
	 *   The current color-mode of the tree.
	 */
	private string $color_mode = self::COLOR_MODE_ALL;

	/**
	 * @var int $max_depth
	 *   The current threshold value to prevent too deep nesting.
	 */
	private int $max_depth = 10;

	/**
	 * @var int $indent
	 *   The current indentation level.
	 */
	private int $indent = 0;

	/**
	 * @var bool $plz_start_collapsed
	 *   Whether to start collapsed.
	 */
	private bool $plz_start_collapsed = FALSE;

	/**
	 * @var ?int $z_index
	 *   An optional starting z-index value.
	 */
	private ?int $z_index = NULL;

	/**
	 * @var bool $plz_monospace
	 *   Whether to use a monospace font.
	 */
	private bool $plz_monospace = FALSE;



	//=============== CONSTRUCTOR ===============//

	/**
	 * Create an instance of this class.
	 *
	 * @param mixed $subject
	 *   The variable to dump.
	 *
	 * @param mixed[]|null $config
	 *   Optional configuration.
	 *
	 * @return Tree
	 */
	public function __construct( mixed $subject, ?array $config = NULL ) {

		// normalize config.
		if (!isset($config)) {
			$config = [];
		}

		// [return].
		if (!is_bool($config['return']  ?? NULL)) {
			$config['return'] = FALSE;
		}


		// [color].
		$valid = [
			self::COLOR_MODE_ALL,
			self::COLOR_MODE_LINK,
			self::COLOR_MODE_BOX,
			self::COLOR_MODE_NONE,
		];
		if (!in_array($config['color']  ?? NULL, $valid)) {
			$config['color'] = 'all';
		}


		// [max_depth].
		if (
			!is_integer($config['max_depth']  ?? NULL)
		||	($config['max_depth'] < 1)
		) {
			$config['max_depth'] = 10;
		}


		// [indent].
		if (
			!is_integer($config['indent']  ?? NULL)
		||	($config['indent'] < 1)
		||	($config['indent'] > 20)
		) {
			$config['indent'] = 0;
		}


		// [start_collapsed].
		if (!is_bool($config['start_collapsed']  ?? NULL)) {
			$config['start_collapsed'] = FALSE;
		}


		// [z_index].
		if (array_key_exists('z_index', $config)) {
			$config['z_index'] = (int) $config['z_index'];

			if (is_integer($config['z_index'])) {
				$this->z_index = $config['z_index'];
			}
		}


		// [monospace].
		if (!is_bool($config['monospace']  ?? NULL)) {
			$config['monospace'] = FALSE;
		}


		$this->max_depth	= $config['max_depth'];
		$this->indent		= $config['indent'];
		$this->color_mode	= $config['color'];

		$this->plz_start_collapsed	= $config['start_collapsed'];
		$this->plz_monospace		= $config['monospace'];

		$this->root = new Node($subject, $this->max_depth, 0);
	}




	//=============== METHODS ===============//

	/**
	 * Render the tree.
	 *
	 * @since 1.0.1
	 *
	 * @return void
	 */
	public function render() {

		$classes = ['ivd__tree  ivd--dismissable'];
		$style = '';

		if ($this->plz_start_collapsed) {
			$classes[] = 'ivd--start-collapsed';
		}

		if ($this->plz_monospace) {
			$classes[] = 'ivd--monospace';
		}

		if (isset($this->z_index)) {
			$style = sprintf('z-index: %d;', $this->z_index);
		}

		return strtr(
			'<div class="––class"
				data-ivd-color-mode="––colormode"
				data-ivd-indent-level="––indentlevel"
				style="––style"
			>'
		.		'<span class="ivd__dismiss" tabindex="0">&times;</span>'
		.		'<span class="ivd__z-indexer-start"
					title="Adjust z-index"
					tabindex="0"
				>z</span>'
		.		'<div class="ivd__root-wrapper">––root</div>'
		.	'</div><!-- /.ivd__tree -->', [

			'––class'		=> ivd_raw(implode('  ', $classes)),
			'––colormode'	=> ivd_e($this->color_mode),
			'––indentlevel'	=> ivd_e($this->indent),
			'––style'		=> ivd_raw($style),
			'––root'		=> ivd_raw($this->root->render()),
		]);
	}




	//=============== GETTERS/SETTERS ===============//

	/**
	 * Get the tree as a variable instead of rendering it.
	 *
	 * @since 1.1
	 *
	 * @return Node
	 *   Returns the root node.
	 */
	public function get(): Node {

		return $this->root;
	}

}

