<?php
/**
 * Dependency-free test runner for Nepali Date Converter.
 *
 * Stubs the small set of WordPress functions the plugin files need at load
 * time, promotes every PHP warning/notice/deprecation to a failure, and
 * exercises the calendar engine, wrappers, frontend flag, and settings
 * sanitizer/merge logic.
 *
 * Run: php tests/run.php
 *
 * @package Nepali_Date_Converter
 */

error_reporting( E_ALL );
set_error_handler(
	function ( $severity, $message, $file, $line ) {
		throw new ErrorException( $message, 0, $severity, $file, $line );
	}
);

define( 'ABSPATH', '/tmp/' );
define( 'NEPALI_DATE_CONVERTER_NAME', 'nepali-date-converter/nepali-date-converter.php' );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'DAY_IN_SECONDS', 86400 );
define( 'WEEK_IN_SECONDS', 604800 );
define( 'MONTH_IN_SECONDS', 2592000 );
define( 'YEAR_IN_SECONDS', 31536000 );

$GLOBALS['ndc_test_has_option'] = false;
$GLOBALS['ndc_test_option_value'] = null;
$GLOBALS['ndc_test_screen'] = null;
$GLOBALS['ndc_test_can_manage'] = false;

function __( $s, $d = null ) { return $s; }
function esc_html__( $s, $d = null ) { return $s; }
function esc_html_e( $s, $d = null ) { echo $s; }
function esc_html( $s ) { return is_scalar( $s ) ? (string) $s : ''; }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_js( $s ) { return (string) $s; }
function wp_kses_post( $s ) { return $s; }
function sanitize_text_field( $s ) { return is_scalar( $s ) ? trim( strip_tags( (string) $s ) ) : ''; }
function sanitize_key( $k ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $k ) ); }
function apply_filters() { $args = func_get_args(); return $args[1]; }
function add_action() { return true; }
function add_filter() { return true; }
function add_shortcode() { return true; }
function wp_parse_args( $args, $defaults ) { return array_merge( (array) $defaults, (array) $args ); }
function selected( $selected, $current, $display = true ) { return $display && $selected == $current ? ' selected="selected"' : ''; }
function get_option( $key, $default = false ) {
	if ( $GLOBALS['ndc_test_has_option'] ) {
		return $GLOBALS['ndc_test_option_value'];
	}
	return $default;
}
function get_current_screen() { return $GLOBALS['ndc_test_screen']; }
function wp_unslash( $v ) { return $v; }
function wp_create_nonce( $action ) { return 'testnonce-' . $action; }
function check_ajax_referer() { return true; }
function current_user_can( $cap ) { return ! empty( $GLOBALS['ndc_test_can_manage'] ); }
function wp_send_json_error( $data = null ) { throw new Exception( 'JSON_ERROR:' . ( is_string( $data ) ? $data : json_encode( $data ) ) ); }
function wp_send_json_success( $data = null ) { throw new Exception( 'JSON_SUCCESS:' . ( is_string( $data ) ? $data : json_encode( $data ) ) ); }
function wp_die() { throw new Exception( 'WP_DIE' ); }
function is_admin() { return true; }
function is_front_page() { return false; }
function is_home() { return false; }
function is_archive() { return false; }
function is_single() { return false; }
function get_post_types( $args = array(), $output = 'names' ) {
	return array(
		'post' => (object) array( 'name' => 'post', 'label' => 'Posts' ),
		'page' => (object) array( 'name' => 'page', 'label' => 'Pages' ),
		'elementor_library' => (object) array( 'name' => 'elementor_library', 'label' => 'Elementor Library' ),
	);
}

$root = dirname( __DIR__ );
require $root . '/inc/frameworks/nepali-calendar/nepali-calendar.php';
require $root . '/inc/functions/functions.php';
require $root . '/inc/class/ndc-frontend.php';
require $root . '/inc/class/ndc-post-date.php';

$failures = array();
$checks   = 0;

function check( $condition, $label ) {
	global $failures, $checks;
	$checks++;
	if ( ! $condition ) {
		$failures[] = $label;
		echo "FAIL: $label\n";
	}
}

function run_case( $label, $fn ) {
	try {
		$fn();
	} catch ( Throwable $e ) {
		check( false, "$label threw " . get_class( $e ) . ': ' . $e->getMessage() );
	}
}

$cal = new NDC_Nepali_Calendar();

function nep_tuple( $o ) {
	return array( (int) $o['nep_date']['year'], (int) $o['nep_date']['month'], (int) $o['nep_date']['date'] );
}
function eng_tuple( $o ) {
	return array( (int) $o['eng_date']['year'], (int) $o['eng_date']['month'], (int) $o['eng_date']['date'] );
}
function check_skeleton( $o, $from, $label ) {
	check( is_array( $o ), "$label: returns array" );
	if ( ! is_array( $o ) ) {
		return;
	}
	foreach ( array( 'from', 'eng_date', 'nep_date', 'result', 'error' ) as $k ) {
		check( array_key_exists( $k, $o ), "$label: has key $k" );
	}
	check( $o['from'] === $from, "$label: from=$from" );
}

// --- Anchors (both directions) ---
run_case(
	'anchors',
	function () use ( $cal ) {
		$o = $cal->eng_to_nep( array( 'year' => 1943, 'month' => 4, 'day' => 14 ), 'eng_char', 'Y-m-d' );
		check_skeleton( $o, 'eng', 'anchor min eng' );
		check( nep_tuple( $o ) === array( 2000, 1, 1 ), '1943-04-14 -> 2000-01-01' );
		check( $o['error'] === '', 'anchor min: no error' );

		$o = $cal->nep_to_eng( array( 'year' => 2000, 'month' => 1, 'day' => 1 ), 'Y-m-d' );
		check( eng_tuple( $o ) === array( 1943, 4, 14 ), '2000-01-01 -> 1943-04-14' );

		$o = $cal->eng_to_nep( array( 'year' => 2043, 'month' => 4, 'day' => 15 ), 'eng_char', 'Y-m-d' );
		check( nep_tuple( $o ) === array( 2099, 12, 31 ), '2043-04-15 -> 2099-12-31' );

		$o = $cal->nep_to_eng( array( 'year' => 2099, 'month' => 12, 'day' => 31 ), 'Y-m-d' );
		check( eng_tuple( $o ) === array( 2043, 4, 15 ), '2099-12-31 -> 2043-04-15' );
	}
);

// --- Just outside bounds ---
run_case(
	'bounds',
	function () use ( $cal ) {
		foreach ( array( array( 1943, 4, 13 ), array( 2043, 4, 16 ), array( 2043, 12, 31 ) ) as $d ) {
			$o = $cal->eng_to_nep( array( 'year' => $d[0], 'month' => $d[1], 'day' => $d[2] ), 'eng_char', 'Y-m-d' );
			check_skeleton( $o, 'eng', 'outside ' . implode( '-', $d ) );
			check( $o['error'] !== '', implode( '-', $d ) . ': error set' );
			check( $o['result'] === '', implode( '-', $d ) . ': result empty' );
		}
	}
);

// --- PR #18 boundaries ---
run_case(
	'pr18',
	function () use ( $cal ) {
		$pairs = array(
			array( array( 2026, 12, 16 ), array( 2083, 9, 1 ) ),
			array( array( 2027, 2, 13 ), array( 2083, 11, 1 ) ),
			array( array( 2027, 4, 14 ), array( 2084, 1, 1 ) ),
		);
		foreach ( $pairs as $p ) {
			$o = $cal->eng_to_nep( array( 'year' => $p[0][0], 'month' => $p[0][1], 'day' => $p[0][2] ), 'eng_char', 'Y-m-d' );
			check( nep_tuple( $o ) === $p[1], 'eng ' . implode( '-', $p[0] ) . ' -> ' . implode( '-', $p[1] ) );
			$o = $cal->nep_to_eng( array( 'year' => $p[1][0], 'month' => $p[1][1], 'day' => $p[1][2] ), 'Y-m-d' );
			check( eng_tuple( $o ) === $p[0], 'nep ' . implode( '-', $p[1] ) . ' -> ' . implode( '-', $p[0] ) );
		}
	}
);

// --- Weekday anchor ---
run_case(
	'weekday',
	function () use ( $cal ) {
		$o = $cal->eng_to_nep( array( 'year' => 1943, 'month' => 4, 'day' => 14 ), 'eng_char', 'l' );
		check( $o['result'] === 'Budhabar', '1943-04-14 is Budhabar (Wednesday)' );
		$o = $cal->eng_to_nep( array( 'year' => 1943, 'month' => 4, 'day' => 14 ), 'nep_char', 'l' );
		check( $o['result'] === 'बुधबार', '1943-04-14 is Wednesday in Nepali chars' );
		$o = $cal->eng_to_nep( array( 'year' => 2026, 'month' => 12, 'day' => 9 ), 'nep_char', 'l' );
		check( $o['result'] === 'बुधबार', '2026-12-09 is Wednesday' );
	}
);

// --- Invalid month-days ---
run_case(
	'invalid',
	function () use ( $cal ) {
		$bad_eng = array(
			array( 2027, 2, 30 ),
			array( 2023, 2, 29 ),
			array( 2026, 13, 1 ),
			array( 2026, 0, 1 ),
			array( 2026, 1, 0 ),
		);
		foreach ( $bad_eng as $d ) {
			$o = $cal->eng_to_nep( array( 'year' => $d[0], 'month' => $d[1], 'day' => $d[2] ) );
			check( $o['error'] !== '' && $o['result'] === '', 'eng invalid ' . implode( '-', $d ) );
		}
		$o = $cal->eng_to_nep( array( 'year' => 2024, 'month' => 2, 'day' => 29 ) );
		check( $o['error'] === '', '2024-02-29 (leap) valid' );

		$bad_nep = array(
			array( 2083, 8, 30 ),
			array( 2083, 8, 32 ),
			array( 2083, 10, 30 ),
			array( 2083, 13, 1 ),
			array( 2083, 1, 0 ),
			array( 1999, 1, 1 ),
			array( 2100, 1, 1 ),
		);
		foreach ( $bad_nep as $d ) {
			$o = $cal->nep_to_eng( array( 'year' => $d[0], 'month' => $d[1], 'day' => $d[2] ) );
			check( $o['error'] !== '' && $o['result'] === '', 'nep invalid ' . implode( '-', $d ) );
		}
		$o = $cal->nep_to_eng( array( 'year' => 2083, 'month' => 9, 'day' => 30 ) );
		check( $o['error'] === '', '2083 Poush 30 valid (29->30 fix)' );
	}
);

// --- Missing keys / malformed inputs ---
run_case(
	'missing-keys',
	function () use ( $cal ) {
		$o = $cal->eng_to_nep( array() );
		check_skeleton( $o, 'eng', 'eng empty array' );
		check( $o['error'] !== '', 'eng empty array: error set' );

		$o = $cal->nep_to_eng( array( 'year' => 2083 ) );
		check_skeleton( $o, 'nep', 'nep partial array' );
		check( $o['error'] !== '', 'nep partial: error set' );

		$o = $cal->eng_to_nep( array( 'year' => array( 1 ), 'month' => new stdClass(), 'day' => 1 ) );
		check( $o['error'] !== '', 'eng non-scalar values: error, no warning' );

		$o = ndc_eng_to_nep_date( array() );
		check_skeleton( $o, 'eng', 'wrapper eng empty' );
		check( $o['error'] !== '', 'wrapper eng empty: error set' );

		$o = ndc_nep_to_eng_date( array( 'year' => 2083 ) );
		check( is_array( $o ) && $o['error'] !== '', 'wrapper nep partial: error set' );

		$o = ndc_convert_eng_to_nep( '2026-12' );
		check( is_array( $o ) && $o['error'] !== '', 'convert_eng malformed string: error set' );

		$o = ndc_convert_eng_to_nep( '2026-12-16', 'eng_char', 'Y-m-d' );
		check( $o['result'] === '2083-09-01', 'convert_eng valid string' );

		$o = ndc_convert_nep_to_eng( '2083-09-01', 'Y-m-d' );
		check( $o['result'] === '2026-12-16', 'convert_nep valid string' );
	}
);

// --- Data integrity + property round-trips ---
run_case(
	'property',
	function () use ( $cal ) {
		$ref  = new ReflectionClass( $cal );
		$prop = $ref->getProperty( 'calendar_data' );
		$prop->setAccessible( true );
		$data = $prop->getValue( $cal );

		check( count( $data ) === 100, 'calendar_data has 100 years' );
		foreach ( $data as $i => $row ) {
			check( $row[0] === 2000 + $i, "sequential year at index $i" );
			$total = 0;
			for ( $m = 1; $m <= 12; $m++ ) {
				check( $row[ $m ] >= 29 && $row[ $m ] <= 32, "month length sane $row[0]-$m" );
				$total += $row[ $m ];
			}
			check( $total === 365 || $total === 366, "year total 365/366 for $row[0]" );
		}
		check(
			$data[83] === array( 2083, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			'BS 2083 row matches PR #18 values'
		);

		$mismatch = null;
		for ( $y = 2000; $y <= 2099 && null === $mismatch; $y++ ) {
			for ( $m = 1; $m <= 12; $m++ ) {
				foreach ( array( 1, $data[ $y - 2000 ][ $m ] ) as $day ) {
					$to_eng = $cal->nep_to_eng( array( 'year' => $y, 'month' => $m, 'day' => $day ), 'Y-m-d' );
					if ( $to_eng['error'] !== '' ) {
						$mismatch = "nep_to_eng error at $y-$m-$day: {$to_eng['error']}";
						break 2;
					}
					$e    = $to_eng['eng_date'];
					$back = $cal->eng_to_nep( array( 'year' => $e['year'], 'month' => $e['month'], 'day' => $e['date'] ), 'eng_char', 'Y-m-d' );
					if ( $back['error'] !== '' || nep_tuple( $back ) !== array( $y, $m, $day ) ) {
						$mismatch = "round-trip mismatch at $y-$m-$day";
						break 2;
					}
					$back2 = $cal->nep_to_eng( array( 'year' => (int) $back['nep_date']['year'], 'month' => (int) $back['nep_date']['month'], 'day' => (int) $back['nep_date']['date'] ), 'Y-m-d' );
					if ( eng_tuple( $back2 ) !== array( (int) $e['year'], (int) $e['month'], (int) $e['date'] ) ) {
						$mismatch = "reverse round-trip mismatch at $y-$m-$day";
						break 2;
					}
				}
			}
		}
		check( null === $mismatch, 'all 1,200 month-starts and month-ends round-trip both directions' . ( $mismatch ? " ($mismatch)" : '' ) );
	}
);

// --- External tables (Hamro Patro + KhataIN, accessed 2026-12-09) ---
run_case(
	'external-2082-2084',
	function () use ( $cal ) {
		$expected = array(
			2082 => array(
				'2025-04-14', '2025-05-15', '2025-06-15', '2025-07-17', '2025-08-17', '2025-09-17',
				'2025-10-18', '2025-11-17', '2025-12-16', '2026-01-15', '2026-02-13', '2026-03-15',
			),
			2084 => array(
				'2027-04-14', '2027-05-15', '2027-06-15', '2027-07-17', '2027-08-17', '2027-09-17',
				'2027-10-17', '2027-11-16', '2027-12-16', '2028-01-14', '2028-02-13', '2028-03-14',
			),
		);
		foreach ( $expected as $year => $starts ) {
			foreach ( $starts as $idx => $ad ) {
				$m = $idx + 1;
				$o = $cal->nep_to_eng( array( 'year' => $year, 'month' => $m, 'day' => 1 ), 'Y-m-d' );
				$parts = explode( '-', $ad );
				check(
					eng_tuple( $o ) === array( (int) $parts[0], (int) $parts[1], (int) $parts[2] ),
					"external $year-$m-1 = $ad"
				);
			}
		}
	}
);

// --- Wrappers: range + human time diff + post types ---
run_case(
	'wrappers',
	function () use ( $cal ) {
		$range = $cal->get_english_date_range();
		check( $range === array( 'first' => 1943, 'last' => 2043 ), 'english date range derived 1943-2043' );

		$t    = 1700000000;
		$diff = ndc_human_time_diff( $t, $t + 30 );
		check( strpos( $diff, '३०' ) !== false && strpos( $diff, 'सेकेन्ड' ) !== false, 'human diff seconds in Nepali digits' );
		$diff = ndc_human_time_diff( $t, $t + 300 );
		check( strpos( $diff, 'मिनेट' ) !== false, 'human diff minutes' );

		$types = ndc_get_post_types();
		$names = array();
		foreach ( $types as $type ) {
			$names[] = $type['value'];
		}
		check( in_array( 'post', $names, true ), 'get_post_types includes post' );
		check( ! in_array( 'elementor_library', $names, true ), 'get_post_types excludes elementor_library by default' );
	}
);

// --- Frontend converter-used flag ---
run_case(
	'frontend-flag',
	function () {
		$ref  = new ReflectionClass( 'NDC_Frontend' );
		$prop = $ref->getProperty( 'converter_used' );
		$prop->setAccessible( true );
		$frontend = NDC_Frontend::get_instance();

		$prop->setValue( null, false );
		ob_start();
		$frontend->today_date( array() );
		ob_end_clean();
		check( NDC_Frontend::is_converter_used() === false, 'today_date does not set converter flag' );

		$prop->setValue( null, false );
		ob_start();
		$frontend->nepali_date_converter( array() );
		$html = ob_get_clean();
		check( NDC_Frontend::is_converter_used() === true, 'nepali_date_converter sets converter flag' );
		check( strpos( $html, 'nepali-date-converter-trigger' ) !== false, 'converter markup rendered' );
	}
);

// --- Settings: sanitize (no $_POST nonce), merge, screen guard, AJAX capability ---
run_case(
	'settings',
	function () {
		unset( $_POST['ndc_post_date_nonce'] );
		$post_date = NDC_Post_Date::get_instance();

		$out = $post_date->sanitize_options(
			array(
				'active'          => array( 'date' => '1' ),
				'date_format'     => array( 'selected' => 'Y-m-d', 'custom' => '' ),
				'human_time_diff' => array( 'suffix' => 'अघि' ),
				'post_types'      => array( 'post', 'page' ),
			)
		);
		check( $out['active']['date'] === true && $out['active']['time'] === false, 'sanitize without POST nonce works' );
		check( $out['human_time_diff']['suffix'] === 'अघि', 'sanitize suffix kept' );
		check( $out['post_types'] === array( 'post', 'page' ), 'sanitize post_types' );

		$out = $post_date->sanitize_options( array( 'active' => array( 'time' => '1' ) ) );
		check( $out['human_time_diff']['suffix'] === '', 'sanitize partial: missing suffix defaults empty' );
		check( $out['post_types'] === array(), 'sanitize partial: post_types defaults empty' );

		$out = $post_date->sanitize_options( array( 'post_types' => 'post' ) );
		check( $out['post_types'] === array(), 'sanitize non-array post_types -> empty, no TypeError' );

		$out = $post_date->sanitize_options( array( 'post_types' => array( 'post', 123, array( 'x' ) ) ) );
		check( $out['post_types'] === array( 'post', '123' ), 'sanitize post_types filters non-scalars' );

		// Idempotency: the canonical stored shape (explicit false toggles)
		// must round-trip unchanged through update_option()/sanitize.
		$canonical = array(
			'active'          => array(
				'date'          => false,
				'time'          => false,
				'modified_date' => false,
				'modified_time' => false,
			),
			'date_format'     => array( 'selected' => 'F j, Y', 'custom' => '' ),
			'force_format'    => false,
			'human_time_diff' => array(
				'front'   => false,
				'home'    => false,
				'archive' => false,
				'single'  => false,
				'suffix'  => 'अगाडि',
			),
			'post_types'      => array( 'post' ),
		);
		$out = $post_date->sanitize_options( $canonical );
		check( $out === $canonical, 'sanitize idempotent: explicit false toggles stay false' );
		check(
			$post_date->sanitize_options( $out ) === $out,
			'sanitize idempotent: second pass identical'
		);

		$out = $post_date->sanitize_options(
			array(
				'active'       => array( 'date' => '0', 'time' => '1' ),
				'force_format' => 0,
			)
		);
		check( $out['active']['date'] === false && $out['active']['time'] === true, "sanitize toggles: '0' false, '1' true" );
		check( $out['force_format'] === false, 'sanitize toggles: 0 stays false' );

		// init() merge semantics.
		$ref  = new ReflectionClass( $post_date );
		$prop = $ref->getProperty( 'options' );
		$prop->setAccessible( true );

		$GLOBALS['ndc_test_has_option']   = true;
		$GLOBALS['ndc_test_option_value'] = array(
			'active'     => array( 'date' => true ),
			'post_types' => array(),
		);
		$post_date->init();
		$opts = $prop->getValue( $post_date );
		check( $opts['active']['date'] === true, 'init merge: stored active.date kept' );
		check( $opts['active']['time'] === false, 'init merge: missing active.time filled from defaults' );
		check( $opts['post_types'] === array(), 'init merge: intentional empty post_types preserved' );
		check( $opts['human_time_diff']['suffix'] === 'अगाडि', 'init merge: missing section filled from defaults' );

		$GLOBALS['ndc_test_option_value'] = 'bogus-string';
		$post_date->init();
		$opts = $prop->getValue( $post_date );
		check( $opts['post_types'] === array( 'post' ), 'init merge: non-array stored option coerced to defaults' );

		$GLOBALS['ndc_test_has_option'] = false;

		// add_settings_js null-screen guard.
		$GLOBALS['ndc_test_screen'] = null;
		ob_start();
		$post_date->add_settings_js();
		$js = ob_get_clean();
		check( $js === '', 'add_settings_js: null screen produces no output, no warning' );

		$GLOBALS['ndc_test_screen'] = (object) array( 'id' => 'options-general' );
		ob_start();
		$post_date->add_settings_js();
		$js = ob_get_clean();
		check( strpos( $js, 'ndcNonce' ) !== false, 'add_settings_js: options-general prints script' );
		$GLOBALS['ndc_test_screen'] = null;

		// AJAX preview capability check.
		$_POST['date'] = 'Y-m-d';
		$GLOBALS['ndc_test_can_manage'] = false;
		$threw = '';
		try {
			$post_date->ajax_get_date_format();
		} catch ( Exception $e ) {
			$threw = $e->getMessage();
		}
		check( strpos( $threw, 'JSON_ERROR' ) !== false, 'ajax preview denied without manage_options' );

		$GLOBALS['ndc_test_can_manage'] = true;
		$threw = '';
		try {
			$post_date->ajax_get_date_format();
		} catch ( Exception $e ) {
			$threw = $e->getMessage();
		}
		check( strpos( $threw, 'JSON_SUCCESS' ) !== false, 'ajax preview succeeds with manage_options' );
		$GLOBALS['ndc_test_can_manage'] = false;
		unset( $_POST['date'] );
	}
);

// --- Post date conversion guards ---
run_case(
	'post-date',
	function () {
		$post_date = NDC_Post_Date::get_instance();
		$ref       = new ReflectionClass( $post_date );
		$prop      = $ref->getProperty( 'options' );
		$prop->setAccessible( true );
		$prop->setValue(
			$post_date,
			array(
				'active'          => array( 'date' => true, 'time' => false, 'modified_date' => false, 'modified_time' => false ),
				'date_format'     => array( 'selected' => 'F j, Y', 'custom' => '' ),
				'force_format'    => false,
				'human_time_diff' => array( 'front' => false, 'home' => false, 'archive' => false, 'single' => false, 'suffix' => 'अगाडि' ),
				'post_types'      => array( 'post' ),
			)
		);

		$post   = (object) array( 'post_date' => '2026-12-16 10:00:00', 'post_type' => 'post' );
		$result = $post_date->convert_post_date_to_nepali( 'December 16, 2026', 'F j, Y', $post );
		check( strpos( $result, 'पुस' ) !== false, 'post date converts to Nepali Poush (' . $result . ')' );

		$bad    = (object) array( 'post_date' => 'not-a-date', 'post_type' => 'post' );
		$result = $post_date->convert_post_date_to_nepali( 'Original Date', 'F j, Y', $bad );
		check( $result === 'Original Date', 'invalid post date falls back to original string' );

		$machine = '2026-12-16T10:00:00+00:00';
		$result  = $post_date->convert_post_date_to_nepali( $machine, 'c', $post );
		check( $result === $machine, 'machine-readable c format is left unchanged' );
		$result = $post_date->convert_post_date_to_nepali( $machine, DATE_W3C, $post );
		check( $result === $machine, 'machine-readable DATE_W3C format is left unchanged' );
	}
);

echo "\n$checks checks, " . count( $failures ) . " failures\n";
if ( $failures ) {
	echo "FAILED:\n - " . implode( "\n - ", $failures ) . "\n";
	exit( 1 );
}
echo "ALL TESTS PASSED\n";
