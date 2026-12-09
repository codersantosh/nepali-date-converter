<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Nepali Date Converter - Calendar Conversion Class
 *
 * Handles conversion between English and Nepali dates with proper formatting.
 *
 * @package Nepali Date Converter
 * @since 1.0.0
 *
Day of Month
d   Numeric, with leading zeros     01–31
j   Numeric, without leading zeros  1–31
S   The English suffix for the day of the month     st, nd or th in the 1st, 2nd or 15th.//This is not supported

Weekday
l   Full name  (lowercase 'L')  Sunday – Saturday
D   Three letter name   Mon – Sun

Month
m   Numeric, with leading zeros     01–12
n   Numeric, without leading zeros  1–12
F   Textual full    January – December
M   Textual three letters   Jan - Dec

Year
Y   Numeric, 4 digits   Eg., 1999, 2003
y   Numeric, 2 digits   Eg., 99, 03

*/

if ( ! class_exists( 'NDC_Nepali_Calendar' ) ) {
	/**
	 * Class NDC_Nepali_Calendar
	 *
	 * Handles conversion between English and Nepali dates and provides formatting options.
	 */
	class NDC_Nepali_Calendar {

		/**
		 * Nepali calendar data
		 *
		 * @var array
		 * @access private
		 * @since 1.0
		 */
		private $calendar_data = array(
			0  => array( 2000, 30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			1  => array( 2001, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			2  => array( 2002, 31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			3  => array( 2003, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			4  => array( 2004, 30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			5  => array( 2005, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			6  => array( 2006, 31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			7  => array( 2007, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			8  => array( 2008, 31, 31, 31, 32, 31, 31, 29, 30, 30, 29, 29, 31 ),
			9  => array( 2009, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			10 => array( 2010, 31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			11 => array( 2011, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			12 => array( 2012, 31, 31, 31, 32, 31, 31, 29, 30, 30, 29, 30, 30 ),
			13 => array( 2013, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			14 => array( 2014, 31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			15 => array( 2015, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			16 => array( 2016, 31, 31, 31, 32, 31, 31, 29, 30, 30, 29, 30, 30 ),
			17 => array( 2017, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			18 => array( 2018, 31, 32, 31, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			19 => array( 2019, 31, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			20 => array( 2020, 31, 31, 31, 32, 31, 31, 30, 29, 30, 29, 30, 30 ),
			21 => array( 2021, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			22 => array( 2022, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 30 ),
			23 => array( 2023, 31, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			24 => array( 2024, 31, 31, 31, 32, 31, 31, 30, 29, 30, 29, 30, 30 ),
			25 => array( 2025, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			26 => array( 2026, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			27 => array( 2027, 30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			28 => array( 2028, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			29 => array( 2029, 31, 31, 32, 31, 32, 30, 30, 29, 30, 29, 30, 30 ),
			30 => array( 2030, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			31 => array( 2031, 30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			32 => array( 2032, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			33 => array( 2033, 31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			34 => array( 2034, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			35 => array( 2035, 30, 32, 31, 32, 31, 31, 29, 30, 30, 29, 29, 31 ),
			36 => array( 2036, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			37 => array( 2037, 31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			38 => array( 2038, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			39 => array( 2039, 31, 31, 31, 32, 31, 31, 29, 30, 30, 29, 30, 30 ),
			40 => array( 2040, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			41 => array( 2041, 31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			42 => array( 2042, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			43 => array( 2043, 31, 31, 31, 32, 31, 31, 29, 30, 30, 29, 30, 30 ),
			44 => array( 2044, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			45 => array( 2045, 31, 32, 31, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			46 => array( 2046, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			47 => array( 2047, 31, 31, 31, 32, 31, 31, 30, 29, 30, 29, 30, 30 ),
			48 => array( 2048, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			49 => array( 2049, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 30 ),
			50 => array( 2050, 31, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			51 => array( 2051, 31, 31, 31, 32, 31, 31, 30, 29, 30, 29, 30, 30 ),
			52 => array( 2052, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			53 => array( 2053, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 30 ),
			54 => array( 2054, 31, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			55 => array( 2055, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			56 => array( 2056, 31, 31, 32, 31, 32, 30, 30, 29, 30, 29, 30, 30 ),
			57 => array( 2057, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			58 => array( 2058, 30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			59 => array( 2059, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			60 => array( 2060, 31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			61 => array( 2061, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			62 => array( 2062, 30, 32, 31, 32, 31, 31, 29, 30, 29, 30, 29, 31 ),
			63 => array( 2063, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			64 => array( 2064, 31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			65 => array( 2065, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			66 => array( 2066, 31, 31, 31, 32, 31, 31, 29, 30, 30, 29, 29, 31 ),
			67 => array( 2067, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			68 => array( 2068, 31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			69 => array( 2069, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			70 => array( 2070, 31, 31, 31, 32, 31, 31, 29, 30, 30, 29, 30, 30 ),
			71 => array( 2071, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			72 => array( 2072, 31, 32, 31, 32, 31, 30, 30, 29, 30, 29, 30, 30 ),
			73 => array( 2073, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
			74 => array( 2074, 31, 31, 31, 32, 31, 31, 30, 29, 30, 29, 30, 30 ),
			75 => array( 2075, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			76 => array( 2076, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 30 ),
			77 => array( 2077, 31, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			78 => array( 2078, 31, 31, 31, 32, 31, 31, 30, 29, 30, 29, 30, 30 ),
			79 => array( 2079, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			80 => array( 2080, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 30 ),
			81 => array( 2081, 31, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31 ),
			82 => array( 2082, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			83 => array( 2083, 31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30 ),
			84 => array( 2084, 31, 31, 32, 31, 31, 30, 30, 30, 29, 30, 30, 30 ),
			85 => array( 2085, 31, 32, 31, 32, 30, 31, 30, 30, 29, 30, 30, 30 ),
			86 => array( 2086, 30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 30, 30 ),
			87 => array( 2087, 31, 31, 32, 31, 31, 31, 30, 30, 29, 30, 30, 30 ),
			88 => array( 2088, 30, 31, 32, 32, 30, 31, 30, 30, 29, 30, 30, 30 ),
			89 => array( 2089, 30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 30, 30 ),
			90 => array( 2090, 30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 30, 30 ),
			91 => array( 2091, 31, 31, 32, 31, 31, 31, 30, 30, 29, 30, 30, 30 ),
			92 => array( 2092, 30, 31, 32, 32, 31, 30, 30, 30, 29, 30, 30, 30 ),
			93 => array( 2093, 30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 30, 30 ),
			94 => array( 2094, 31, 31, 32, 31, 31, 30, 30, 30, 29, 30, 30, 30 ),
			95 => array( 2095, 31, 31, 32, 31, 31, 31, 30, 29, 30, 30, 30, 30 ),
			96 => array( 2096, 30, 31, 32, 32, 32, 30, 30, 29, 30, 29, 30, 30 ),
			97 => array( 2097, 31, 32, 31, 32, 31, 30, 30, 30, 29, 30, 30, 30 ),
			98 => array( 2098, 31, 31, 32, 31, 31, 31, 29, 30, 29, 30, 29, 31 ),
			99 => array( 2099, 31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31 ),
		);

		/**
		 * Month Days
		 *
		 * @var array
		 * @since 1.0.0
		 */
		private $month_days = array( 31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31 );

		/**
		 * Leap Month Days
		 *
		 * @var array
		 * @since 1.0.0
		 */
		private $leap_month_days = array( 31, 29, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31 );

		/**
		 * Reference dates (shared between conversions).
		 *
		 * Reference dates for calendar conversion:
		 *
		 * English date: January 1, 1944 (1944-01-01)
		 * Corresponds to Nepali date: Poush 17, 2000 (2000-09-17)
		 * Note: $ref_nep_day is 16 (not 17) because the algorithm:
		 *   1. Starts counting from day 0 (zero-based)
		 *   2. First increments the day ($nep_day++) before checking bounds
		 * So initializing at 16 makes the first iteration land on correct day 17.
		 *
		 * Nepali date: Baisakh 1, 2000 (2000-01-01)
		 * Corresponds to English date: April 14, 1943 (1943-04-14)
		 * Note: $ref_eng_day is 14 (not 15) because the algorithm:
		 *   1. Uses zero-based day counting internally
		 *   2. First increments the day ($eng_day++) before checking bounds
		 * So initializing at 14 makes the first iteration land on correct day 15.
		 *
		 * @var array
		 * @since 3.0.0
		 */
		private $ref_dates = array(
			'eng_to_nep' => array(
				'eng_year'    => 1944,
				'nep_year'    => 2000,
				'nep_month'   => 9,
				'nep_day'     => 16,
				'day_of_week' => 6,
			),
			'nep_to_eng' => array(
				'nep_year'  => 2000,
				'eng_year'  => 1943,
				'eng_month' => 4,
				'eng_day'   => 14,
			),
		);

		/**
		 * English to Nepali number mapping
		 *
		 * @var array
		 * @since 1.0.0
		 */
		public $eng_nep_num = array(
			'0' => '०',
			'1' => '१',
			'2' => '२',
			'3' => '३',
			'4' => '४',
			'5' => '५',
			'6' => '६',
			'7' => '७',
			'8' => '८',
			'9' => '९',
		);

		/**
		 * English to Nepali month names (long)
		 *
		 * @var array
		 * @since 1.0.0
		 */
		public $long_eng_nep_mth = array(
			'January'   => 'बैशाख',
			'February'  => 'जेष्ठ',
			'March'     => 'असार',
			'April'     => 'साउन',
			'May'       => 'भदौ',
			'June'      => 'अशोज',
			'July'      => 'कार्तिक',
			'August'    => 'मंसिर',
			'September' => 'पुस',
			'October'   => 'माघ',
			'November'  => 'फाल्गुन',
			'December'  => 'चैत्र',
		);

		/**
		 * English to Nepali month names (long) in English characters
		 *
		 * @var array
		 * @since 1.0.0
		 */
		public $long_eng_nep_mth_in_eng = array(
			'January'   => 'Baishakh',
			'February'  => 'Jestha',
			'March'     => 'Ashad',
			'April'     => 'Shrawan',
			'May'       => 'Bhadra',
			'June'      => 'Ashwin',
			'July'      => 'Kartik',
			'August'    => 'Mangshir',
			'September' => 'Poush',
			'October'   => 'Magh',
			'November'  => 'Falgun',
			'December'  => 'Chaitra',
		);

		/**
		 * English to Nepali month names (short)
		 *
		 * @var array
		 * @since 1.0.0
		 */
		public $short_eng_nep_mth = array(
			'Jan' => 'बैशाख',
			'Feb' => 'जेष्ठ',
			'Mar' => 'असार',
			'Apr' => 'साउन',
			'May' => 'भदौ',
			'Jun' => 'अशोज',
			'Jul' => 'कार्तिक',
			'Aug' => 'मंसिर',
			'Sep' => 'पुस',
			'Oct' => 'माघ',
			'Nov' => 'फाल्गुन',
			'Dec' => 'चैत्र',
		);

		/**
		 * English to Nepali month names (short) in English characters
		 *
		 * @var array
		 * @since 1.0.0
		 */
		public $short_eng_nep_mth_in_eng = array(
			'Jan' => 'Baishakh',
			'Feb' => 'Jestha',
			'Mar' => 'Ashad',
			'Apr' => 'Shrawan',
			'May' => 'Bhadra',
			'Jun' => 'Ashwin',
			'Jul' => 'Kartik',
			'Aug' => 'Mangshir',
			'Sep' => 'Poush',
			'Oct' => 'Magh',
			'Nov' => 'Falgun',
			'Dec' => 'Chaitra',
		);

		/**
		 * English to Nepali day names (long)
		 *
		 * @var array
		 * @since 1.0.0
		 */
		public $long_eng_nep_day = array(
			'Sunday'    => 'आइतवार',
			'Monday'    => 'सोमवार',
			'Tuesday'   => 'मङ्लबार',
			'Wednesday' => 'बुधबार',
			'Thursday'  => 'बिहिबार',
			'Friday'    => 'शुक्रबार',
			'Saturday'  => 'शनिबार',
		);

		/**
		 * English to Nepali day names (long) in English characters
		 *
		 * @var array
		 * @since 1.0.0
		 */
		public $long_eng_nep_day_eng = array(
			'Sunday'    => 'Aaitabar',
			'Monday'    => 'Sombar',
			'Tuesday'   => 'Mangalbar',
			'Wednesday' => 'Budhabar',
			'Thursday'  => 'Bihibar',
			'Friday'    => 'Sukrabar',
			'Saturday'  => 'Sanibar',
		);

		/**
		 * English to Nepali day names (short)
		 *
		 * @var array
		 * @since 1.0.0
		 */
		public $short_eng_nep_day = array(
			'Sun' => 'आइत',
			'Mon' => 'सोम',
			'Tue' => 'मङ्ल',
			'Wed' => 'बुध',
			'Thu' => 'बिहि',
			'Fri' => 'शुक्र',
			'Sat' => 'शनि',
		);

		/**
		 * English to Nepali day names (short) in English characters
		 *
		 * @var array
		 * @since 1.0.0
		 */
		public $short_eng_nep_day_eng = array(
			'Sun' => 'Aaita',
			'Mon' => 'Som',
			'Tue' => 'Mangal',
			'Wed' => 'Budha',
			'Thu' => 'Bihi',
			'Fri' => 'Sukra',
			'Sat' => 'Sani',
		);

		/**
		 * Date data structure
		 *
		 * @var array
		 * @since 1.0.0
		 */
		private $date_data = array(
			'eng_date' => array(
				'year'  => '',
				'month' => '',
				'date'  => '',
			),
			'nep_date' => array(
				'year'  => '',
				'month' => '',
				'date'  => '',
			),
			'from'     => '',
			'result'   => '',
			'error'    => '',
		);

		/**
		 * Singleton instance
		 *
		 * @var NDC_Nepali_Calendar|null
		 * @since 2.0.0
		 */
		private static $instance = null;

		/**
		 * Gets the singleton instance
		 *
		 * @return NDC_Nepali_Calendar
		 * @since 2.0.0
		 */
		public static function get_instance(): NDC_Nepali_Calendar {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Gets the Nepali date range
		 *
		 * @return array First and last years in the Nepali calendar data
		 * @since 1.0.0
		 */
		public function get_nepali_date_range(): array {
			$first_year = $this->calendar_data[0][0];
			$last_year  = end( $this->calendar_data )[0];

			return array(
				'first' => $first_year,
				'last'  => $last_year,
			);
		}

		/**
		 * Gets the approximate English date range
		 *
		 * @return array Approximate English years corresponding to Nepali range
		 * @since 1.0.0
		 */
		public function get_english_date_range(): array {
			$min_date      = $this->get_english_min_date();
			$max_date      = $this->get_english_max_date();
			return array(
				'first' => $min_date[0],
				'last'  => $max_date[0],
			);
		}

		/**
		 * Checks if an English date is within the supported range
		 *
		 * @param int $year Year.
		 * @param int $month Month.
		 * @param int $day Day.
		 * @return bool|string True if valid, error message if invalid
		 * @since 1.0.0
		 */
		private function validate_english_date( int $year, int $month, int $day ) {
			if ( $month < 1 || $month > 12 ) {
				return __( 'Error! month value can be between 1-12 only', 'nepali-date-converter' );
			}

			if ( $day < 1 ) {
				return __( 'Error! day value can be between 1-31 only', 'nepali-date-converter' );
			}

			$month_days = $this->is_leap_year( $year ) ? $this->leap_month_days : $this->month_days;
			if ( $day > $month_days[ $month - 1 ] ) {
				return sprintf(
					// translators: %d represents the maximum number of days in the given month.
					__( 'Error! day value can be between 1-%d only', 'nepali-date-converter' ),
					$month_days[ $month - 1 ]
				);
			}

			$english_range = $this->get_english_date_range();
			$date_tuple    = array( $year, $month, $day );

			if ( $this->compare_date_tuple( $date_tuple, $this->get_english_min_date() ) < 0
			|| $this->compare_date_tuple( $date_tuple, $this->get_english_max_date() ) > 0 ) {
				return sprintf(
				// translators: %1$d represents the first year, %2$d represents the last year in the supported Nepali date range.
					__( 'Supported only between %1$d-%2$d', 'nepali-date-converter' ),
					$english_range['first'],
					$english_range['last']
				);
			}

			return true;
		}

		/**
		 * Checks if a Nepali date is within the supported range
		 *
		 * @param int $year Year.
		 * @param int $month Month.
		 * @param int $day Day.
		 * @return bool|string True if valid, error message if invalid
		 * @since 1.0.0
		 */
		private function validate_nepali_date( int $year, int $month, int $day ) {
			$nepali_range = $this->get_nepali_date_range();

			if ( $year < $nepali_range['first'] || $year > $nepali_range['last'] ) {
				return sprintf(
				// translators: %1$d represents the first year, %2$d represents the last year in the supported Nepali date range.
					__( 'Supported only between %1$d-%2$d', 'nepali-date-converter' ),
					$nepali_range['first'],
					$nepali_range['last']
				);
			}

			if ( $month < 1 || $month > 12 ) {
				return __( 'Error! month value can be between 1-12 only', 'nepali-date-converter' );
			}

			if ( $day < 1 ) {
				return __( 'Error! day value can be between 1-32 only', 'nepali-date-converter' );
			}

			$cal_index    = $year - $nepali_range['first'];
			$days_in_month = $this->calendar_data[ $cal_index ][ $month ];
			if ( $day > $days_in_month ) {
				return sprintf(
					// translators: %d represents the maximum number of days in the given month.
					__( 'Error! day value can be between 1-%d only', 'nepali-date-converter' ),
					$days_in_month
				);
			}

			return true;
		}

		/**
		 * Normalizes a date input array to integer year/month/day/hour/min/sec.
		 *
		 * Non-scalar or missing values become 0 so validation can report them
		 * instead of raising warnings or type errors.
		 *
		 * @param array $input_date Raw date input.
		 * @return array Normalized date input.
		 */
		private function normalize_date_input( array $input_date ): array {
			$normalized = array();
			foreach ( array( 'year', 'month', 'day', 'hour', 'min', 'sec' ) as $key ) {
				$raw                    = $input_date[ $key ] ?? null;
				$normalized[ $key ]     = is_scalar( $raw ) ? (int) $raw : 0;
			}
			return $normalized;
		}

		/**
		 * Builds the standard conversion result skeleton.
		 *
		 * @param string $from     Conversion direction ('eng' or 'nep').
		 * @param array  $eng_date English date array.
		 * @param array  $nep_date Nepali date array.
		 * @param string $result   Formatted result, empty on error.
		 * @param string $error    Error message, empty on success.
		 * @return array Date data skeleton.
		 */
		private function build_date_data( string $from, array $eng_date, array $nep_date, string $result = '', string $error = '' ): array {
			return array(
				'from'     => $from,
				'eng_date' => $eng_date,
				'nep_date' => $nep_date,
				'result'   => $result,
				'error'    => $error,
			);
		}

		/**
		 * Compares two (year, month, day) tuples.
		 *
		 * @param array $a First date tuple.
		 * @param array $b Second date tuple.
		 * @return int Negative if $a is earlier, 0 if equal, positive if later.
		 */
		private function compare_date_tuple( array $a, array $b ): int {
			for ( $i = 0; $i < 3; $i++ ) {
				if ( $a[ $i ] !== $b[ $i ] ) {
					return $a[ $i ] < $b[ $i ] ? -1 : 1;
				}
			}
			return 0;
		}

		/**
		 * Floor division for possibly negative dividends.
		 *
		 * @param int $a Dividend.
		 * @param int $b Divisor (positive).
		 * @return int Floored quotient.
		 */
		private function floor_div( int $a, int $b ): int {
			if ( $a >= 0 ) {
				return intdiv( $a, $b );
			}
			return - intdiv( - $a + $b - 1, $b );
		}

		/**
		 * Days since 1970-01-01 for a Gregorian date (Hinnant's algorithm).
		 *
		 * @param int $y Year.
		 * @param int $m Month.
		 * @param int $d Day.
		 * @return int Days since epoch.
		 */
		private function days_from_civil( int $y, int $m, int $d ): int {
			$y   -= $m <= 2 ? 1 : 0;
			$era  = $this->floor_div( $y, 400 );
			$yoe  = $y - $era * 400;
			$mp   = $m > 2 ? $m - 3 : $m + 9;
			$doy  = intdiv( 153 * $mp + 2, 5 ) + $d - 1;
			$doe  = $yoe * 365 + intdiv( $yoe, 4 ) - intdiv( $yoe, 100 ) + $doy;
			return $era * 146097 + $doe - 719468;
		}

		/**
		 * Inverse of days_from_civil().
		 *
		 * @param int $z Days since epoch.
		 * @return array (year, month, day) tuple.
		 */
		private function civil_from_days( int $z ): array {
			$z   += 719468;
			$era  = $this->floor_div( $z, 146097 );
			$doe  = $z - $era * 146097;
			$yoe  = intdiv( $doe - intdiv( $doe, 1460 ) + intdiv( $doe, 36524 ) - intdiv( $doe, 146096 ), 365 );
			$y    = $yoe + $era * 400;
			$doy  = $doe - ( 365 * $yoe + intdiv( $yoe, 4 ) - intdiv( $yoe, 100 ) );
			$mp   = intdiv( 5 * $doy + 2, 153 );
			$d    = $doy - intdiv( 153 * $mp + 2, 5 ) + 1;
			$m    = $mp + ( $mp < 10 ? 3 : -9 );
			$y   += $m <= 2 ? 1 : 0;
			return array( $y, $m, $d );
		}

		/**
		 * Total number of days covered by the Nepali calendar data.
		 *
		 * @return int Total days.
		 */
		private function get_calendar_total_days(): int {
			static $total_days = null;
			if ( null === $total_days ) {
				$total_days = 0;
				foreach ( $this->calendar_data as $year_data ) {
					for ( $m = 1; $m <= 12; $m++ ) {
						$total_days += $year_data[ $m ];
					}
				}
			}
			return $total_days;
		}

		/**
		 * First supported English date tuple (1943-04-14, the shared anchor).
		 *
		 * @return array (year, month, day) tuple.
		 */
		private function get_english_min_date(): array {
			$ref = $this->ref_dates['nep_to_eng'];
			return array( $ref['eng_year'], $ref['eng_month'], $ref['eng_day'] );
		}

		/**
		 * Last supported English date tuple, derived from the calendar data.
		 *
		 * @return array (year, month, day) tuple.
		 */
		private function get_english_max_date(): array {
			$min     = $this->get_english_min_date();
			$ordinal = $this->days_from_civil( $min[0], $min[1], $min[2] ) + $this->get_calendar_total_days() - 1;
			return $this->civil_from_days( $ordinal );
		}

		/**
		 * Determines if a year is a leap year
		 *
		 * @param int $year Year to check.
		 * @return bool True if leap year, false otherwise
		 * @since 1.0.0
		 */
		public function is_leap_year( int $year ): bool {
			if ( 0 === $year % 100 ) {
				return 0 === $year % 400;
			}
			return 0 === $year % 4;
		}

		/**
		 * Converts a number to two-character string with leading zero if needed
		 *
		 * @param string $str Number string.
		 * @return string Two-character string
		 * @since 1.0.0
		 */
		private function get_two_char_str( string $str ): string {
			if ( strlen( $str ) === 0 ) {
				return '00';
			}
			if ( strlen( $str ) === 1 ) {
				return '0' . $str;
			}
			return $str;
		}

		/**
		 * Converts English date to Nepali date.
		 *
		 * @param array  $input_date Array with year, month, day, hour, min, sec.
		 * @param string $date_format Output format ('nep_char' or 'eng_char').
		 * @param string $format PHP date format string.
		 * @return array Converted date data.
		 * @since 1.0.0
		 */
		public function eng_to_nep( array $input_date, string $date_format = 'nep_char', string $format = 'D, F j, Y' ): array {
			$input_date = $this->normalize_date_input( $input_date );
			$year       = $input_date['year'];
			$month      = $input_date['month'];
			$day        = $input_date['day'];

			$this->date_data = $this->build_date_data(
				'eng',
				array(
					'year'  => $year,
					'month' => $month,
					'date'  => $day,
				),
				array(
					'year'  => '',
					'month' => '',
					'date'  => '',
				)
			);

			$validation = $this->validate_english_date( $year, $month, $day );
			if ( true !== $validation ) {
				$this->date_data['error'] = $validation;
				return $this->date_data;
			}

			$min_date = $this->get_english_min_date();
			$offset   = $this->days_from_civil( $year, $month, $day )
				- $this->days_from_civil( $min_date[0], $min_date[1], $min_date[2] );

			// 1943-04-14 (offset 0) was a Wednesday. Placeholders use 1=Sunday .. 7=Saturday.
			$day_of_week = ( 3 + $offset ) % 7 + 1;

			$nepali_range = $this->get_nepali_date_range();
			$nep_year     = $nepali_range['first'];
			$nep_month    = 1;
			$cal_index    = 0;
			$remaining    = $offset;

			while ( true ) {
				$year_days = 0;
				for ( $m = 1; $m <= 12; $m++ ) {
					$year_days += $this->calendar_data[ $cal_index ][ $m ];
				}
				if ( $remaining < $year_days ) {
					break;
				}
				$remaining -= $year_days;
				++$nep_year;
				++$cal_index;
			}

			while ( true ) {
				$month_days = $this->calendar_data[ $cal_index ][ $nep_month ];
				if ( $remaining < $month_days ) {
					break;
				}
				$remaining -= $month_days;
				++$nep_month;
			}

			$nep_day = $remaining + 1;

			$hour = $input_date['hour'] ?? 0;
			$min  = $input_date['min'] ?? 0;
			$sec  = $input_date['sec'] ?? 0;

			$date_str = sprintf( '%04d-%02d-%02d %02d:%02d:%02d', $year, $month, $day, $hour, $min, $sec );

			try {
				$datetime  = new DateTimeImmutable( $date_str, new DateTimeZone( 'UTC' ) );
				$timestamp = $datetime->getTimestamp();
			} catch ( Exception $e ) {
				$this->date_data['error'] = __( 'Invalid date', 'nepali-date-converter' );
				return $this->date_data;
			}

			$replacements = array(
				'd' => $this->get_two_char_str( $nep_day ),
				'j' => $nep_day,
				'l' => gmdate( 'l', $timestamp ),
				'D' => gmdate( 'D', $timestamp ),
				'm' => $this->get_two_char_str( $nep_month ),
				'n' => $nep_month,
				'F' => array_keys( $this->long_eng_nep_mth )[ $nep_month - 1 ],
				'M' => array_keys( $this->short_eng_nep_mth )[ $nep_month - 1 ],
				'Y' => $nep_year,
				'y' => substr( (string) $nep_year, 2 ),
				'a' => gmdate( 'a', $timestamp ),
				'A' => gmdate( 'A', $timestamp ),
				'g' => gmdate( 'g', $timestamp ),
				'h' => gmdate( 'h', $timestamp ),
				'G' => gmdate( 'G', $timestamp ),
				'H' => gmdate( 'H', $timestamp ),
				'i' => gmdate( 'i', $timestamp ),
				's' => gmdate( 's', $timestamp ),
				'T' => gmdate( 'T', $timestamp ),
				'c' => sprintf(
					'%d-%02d-%02dस%02d:%02d:%02d+00:00',
					$nep_year,
					$nep_month,
					$nep_day,
					gmdate( 'H', $timestamp ),
					gmdate( 'i', $timestamp ),
					gmdate( 's', $timestamp )
				),
				'r' => sprintf(
					'%s, %d %s %d %02d:%02d:%02d +0000',
					gmdate( 'D', $timestamp ),
					$nep_day,
					array_keys( $this->short_eng_nep_mth )[ $nep_month - 1 ],
					$nep_year,
					gmdate( 'H', $timestamp ),
					gmdate( 'i', $timestamp ),
					gmdate( 's', $timestamp )
				),
			);

			$nepali_date = strtr( $format, $replacements );

			$day_placeholder = 'day' . $day_of_week;
			$long_day_map    = array_fill_keys( array( 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ), $day_placeholder . '_long' );
			$short_day_map   = array_fill_keys( array( 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat' ), $day_placeholder . '_short' );

			if ( 'eng_char' === $date_format ) {
				$nepali_date = strtr( $nepali_date, $this->long_eng_nep_mth_in_eng );
				$nepali_date = strtr( $nepali_date, $this->short_eng_nep_mth_in_eng );
				$nepali_date = strtr( $nepali_date, $long_day_map );
				$nepali_date = strtr( $nepali_date, $short_day_map );
				$nepali_date = strtr(
					$nepali_date,
					array(
						'day1_long'  => 'Aaitabar',
						'day2_long'  => 'Sombar',
						'day3_long'  => 'Mangalbar',
						'day4_long'  => 'Budhabar',
						'day5_long'  => 'Bihibar',
						'day6_long'  => 'Sukrabar',
						'day7_long'  => 'Sanibar',
						'day1_short' => 'Aaita',
						'day2_short' => 'Som',
						'day3_short' => 'Mangal',
						'day4_short' => 'Budha',
						'day5_short' => 'Bihi',
						'day6_short' => 'Sukra',
						'day7_short' => 'Sani',
					)
				);
				$nepali_date = strtr(
					$nepali_date,
					array(
						'am' => 'Bihana',
						'pm' => 'Madhyanha',
					)
				);
			} else {
				$nepali_date = strtr( $nepali_date, $this->eng_nep_num );
				$nepali_date = strtr( $nepali_date, $this->long_eng_nep_mth );
				$nepali_date = strtr( $nepali_date, $this->short_eng_nep_mth );
				$nepali_date = strtr( $nepali_date, $long_day_map );
				$nepali_date = strtr( $nepali_date, $short_day_map );
				$nepali_date = strtr(
					$nepali_date,
					array(
						'day1_long'  => 'आइतवार',
						'day2_long'  => 'सोमवार',
						'day3_long'  => 'मङ्लबार',
						'day4_long'  => 'बुधबार',
						'day5_long'  => 'बिहिबार',
						'day6_long'  => 'शुक्रबार',
						'day7_long'  => 'शनिबार',
						'day1_short' => 'आइत',
						'day2_short' => 'सोम',
						'day3_short' => 'मङ्ल',
						'day4_short' => 'बुध',
						'day5_short' => 'बिहि',
						'day6_short' => 'शुक्र',
						'day7_short' => 'शनि',
					)
				);
				$nepali_date = strtr(
					$nepali_date,
					array(
						'am' => 'बिहान',
						'pm' => 'मध्यान्ह',
					)
				);
			}

			$this->date_data['nep_date'] = array(
				'year'  => $nep_year,
				'month' => $nep_month,
				'date'  => $nep_day,
			);
			$this->date_data['result']   = $nepali_date;

			return $this->date_data;
		}

		/**
		 * Converts Nepali date to English date
		 *
		 * @param array  $input_date Array with year, month, day.
		 * @param string $format PHP date format string.
		 * @return array Converted date data
		 * @since 1.0.0
		 */
		public function nep_to_eng( array $input_date, string $format = 'D, F j, Y' ): array {
			$input_date = $this->normalize_date_input( $input_date );
			$year       = $input_date['year'];
			$month      = $input_date['month'];
			$day        = $input_date['day'];

			$this->date_data = $this->build_date_data(
				'nep',
				array(
					'year'  => '',
					'month' => '',
					'date'  => '',
				),
				array(
					'year'  => $year,
					'month' => $month,
					'date'  => $day,
				)
			);

			$validation = $this->validate_nepali_date( $year, $month, $day );
			if ( true !== $validation ) {
				$this->date_data['error'] = $validation;
				return $this->date_data;
			}

			$ref           = $this->ref_dates['nep_to_eng'];
			$ref_nep_year  = $ref['nep_year'];
			$ref_eng_year  = $ref['eng_year'];
			$ref_eng_month = $ref['eng_month'];
			$ref_eng_day   = $ref['eng_day'];

			$total_days = 0;
			$cal_index  = 0;

			// Calculate total days from reference Nepali date to input date.
			for ( $y = $ref_nep_year; $y < $year; $y++ ) {
				for ( $m = 1; $m <= 12; $m++ ) {
					$total_days += $this->calendar_data[ $cal_index ][ $m ];
				}
				++$cal_index;
			}

			// Add days from months in current year.
			for ( $m = 1; $m < $month; $m++ ) {
				$total_days += $this->calendar_data[ $cal_index ][ $m ];
			}

			// Add days in current month.
			$total_days += $day - 1; // Subtract 1 because we start counting from day 1.

			// Convert to English date.
			$eng_year  = $ref_eng_year;
			$eng_month = $ref_eng_month;
			$eng_day   = $ref_eng_day;

			while ( $total_days > 0 ) {
				// Get the correct month days array based on leap year.
				$current_month_days    = $this->is_leap_year( $eng_year ) ? $this->leap_month_days : $this->month_days;
				$days_in_current_month = $current_month_days[ $eng_month - 1 ]; // -1 because array is 0-based

				$days_remaining_in_month = $days_in_current_month - $eng_day + 1;

				if ( $total_days >= $days_remaining_in_month ) {
					$total_days -= $days_remaining_in_month;
					$eng_day     = 1;
					++$eng_month;

					if ( $eng_month > 12 ) {
						$eng_month = 1;
						++$eng_year;
					}
				} else {
					$eng_day   += $total_days;
					$total_days = 0;
				}
			}

			// Create DateTime object for proper formatting.
			$date_str       = sprintf( '%d-%d-%d', $eng_year, $eng_month, $eng_day );
			$date_obj       = new DateTime( $date_str );
			$formatted_date = $date_obj->format( $format );

			$this->date_data['eng_date'] = array(
				'year'  => $eng_year,
				'month' => $eng_month,
				'date'  => $eng_day,
			);
			$this->date_data['result']   = $formatted_date;

			return $this->date_data;
		}
	}
}
/**
 * Return Instance
 * NDC_Nepali_Calendar
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'ndc_nepali_calendar' ) ) {

	function ndc_nepali_calendar(): NDC_Nepali_Calendar {//phpcs:ignore
		return NDC_Nepali_Calendar::get_instance();
	}
}
