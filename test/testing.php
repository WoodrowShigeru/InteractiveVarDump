<?php
// http://treehouse.local:8080/ivd-testing/testing.php
// ------------------------------------

// TODO  consider setting up a separate vagrant machine-- Nay, multiple ones, solely dedicated to testing IVD in different PHP versions.


use InteractiveVarDump\Ivd;
use InteractiveVarDump\Tree;


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// some TODOs remain.
// - drag & drop.


require_once "./latest/autoload.php";


// "responsive".
$is_responsive = isset($_REQUEST['responsive']);

$color_mode = $_REQUEST['color'] ?? '';
if (!in_array($color_mode, Tree::COLOR_MODES)) {
	$color_mode = Tree::COLOR_MODE_ALL;
}

?><!DOCTYPE html>
<html>
<head>
	<meta name="charset" content="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>IVD Testing</title>

	<style type="text/css">
		:root {
			--ivd-font-size: 20px;
		}

		html {
			font-size: 16px;
		}

		html.tiny-fs {
			font-size: 10px;
		}

		html.tiny-fs #page {
			font-size: 14px;
		}

		body {
			min-width: 320px;
			margin: 0;
			padding: 1rem;
		}

		#page {
			/* overflow: hidden; */
		}
	</style>
</head>
<body>
	<div id="page">
		<p>Supported querystring controls in this testing environment:</p>

		<ul>
			<li>responsive: enable "responsive" mode.</li>
			<li>color: either of [ `all`, `link`, `box`, `none` ] values.</li>
		</ul>

		<div class="button-group">
			<button type="button" class="btn" id="butt_sim_badcssenv">Toggle: simulate bad CSS</button>
		</div>

		<hr />

	<?php
// ----------------
// testing the class method way to call it.
Ivd::dump('easy text', "test #1", [
	'color' => $color_mode,
]);



include './testing-02.inc.php';


// ----------------
$ray = [
	'CheeseCake'		=> [
		'tastes'	=> 'more delicious',
	],
	'StrawberryCake'	=> [
		'tastes'	=> 'delicious',
	],
	'Favorites'	=> [
		'game'	=> "Kirby's Dream Course",
	],
];
$ray = json_encode($ray, 0, 8);
$specialed = htmlspecialchars($ray);
$filvared = filter_var($ray, FILTER_SANITIZE_STRING);		// ↯ outdated `@since 1.4.0`.
ivd([
	'input' => $ray,
	'specialed' => $specialed,
	'filvared' => $filvared,
], "entities test", [
	'color' => $color_mode,
]);

echo "<p><i>using ivd to test ENT_QUOTES leads to misleading and confusing results.</i><br />
note how the 202 decoded becomes 130 whereas it should be 126.</p>";
qvd([
	'input' => $ray,
	'specialed' => $specialed,
	'specialed-decoded-wo-entquotes' => html_entity_decode($specialed),
	'specialed-decoded-w-entquotes' => html_entity_decode($specialed, ENT_QUOTES),
	'filvared' => $filvared,
	'filvared-decoded-wo-entquotes' => html_entity_decode($filvared),
	'filvared-decoded-w-entquotes' => html_entity_decode($filvared, ENT_QUOTES),
]);

$input = "Kirby's Dream Course";
$filvared = filter_var($input, FILTER_SANITIZE_STRING);
ivd([
	'input' => $input,
	'filvared' => $filvared,
], "directly", [
	'color' => $color_mode,
	'z_index' => 12,
]);






// ----------------


ivd(NULL, "null must still work");
ivd(new stdClass(), "empty object");
ivd([], "empty array");


// ----------------


ivd([
	'A' => 'be168106e26360abf4d1',
	'B' => 'b44e105d9db1a4ca8ce1',

], "monospace test on the side", ['monospace' => TRUE]);


// ----------------

$myo = [
	'filligreen',
	'0' => 'but this is something else.',
];

ivd($myo, "Numeric vs. quoted array keys", [
	'color' => $color_mode,
]);
//
// Note: it only has one item.


// ----------------

$test_html = "<ul> <li>Lunes</li> <li>Martes</li> <li>Miercoles</li> </ul>";

// raw string as scalar.
ivd('" disabled><a href="https', "Dumping this should not distortingly create a link in the subsequent HTML");
echo $test_html;


// array.
ivd(['" disabled><a href="https' => 'martha'], "In arrays any different? (key)");
echo $test_html;

ivd(['martha' => '" disabled><a href="https'], "In arrays any different? (value)");
echo $test_html;


// object.
$rushjet1 = new stdClass();
$rushjet1->{'" disabled><a href="https'} = 'martha';
$rushjet1->martha = '" disabled><a href="https';

ivd($rushjet1, "objects (value)");
echo $test_html;


// ----------------

include './testing-03.inc.php';


?>
	</div>
<script class="ivd-testing-scripts">
	let root = document.querySelector('html');
	let badenv_button = document.querySelector('#butt_sim_badcssenv');


	// toggle tiny font.
	badenv_button.addEventListener('click', (ev) => {

		if (root.classList.contains('tiny-fs')) {
			root.classList.remove('tiny-fs');

		} else {
			root.classList.add('tiny-fs');
		}
	});
</script>
</body>
</html>
