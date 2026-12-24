<?php
/** Isolated regression checks for shared product-card pricing. */

define( 'ABSPATH', __DIR__ );

function esc_html__( $text, $domain ) {
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function wc_price( $price ) {
	return '$' . number_format( (float) $price, 2, '.', '' );
}

function wc_format_sale_price( $regular, $sale ) {
	return '<del>' . $regular . '</del> <ins>' . $sale . '</ins>';
}

$test_variations = array();
function wc_get_product( $product_id ) {
	global $test_variations;
	return isset( $test_variations[ $product_id ] ) ? $test_variations[ $product_id ] : false;
}

require dirname( __DIR__ ) . '/inc/pricing.php';

class BBQ_Run_Test_Variation {
	private $raw_price;

	public function __construct( $raw_price ) {
		$this->raw_price = $raw_price;
	}

	public function get_price_suffix() {
		return ' incl. ' . wc_price( $this->raw_price * 1.2 ) . ' / excl. ' . wc_price( $this->raw_price );
	}
}

class BBQ_Run_Test_Product {
	private $price;
	private $variable;
	private $variation_prices;
	private $price_html;

	public function __construct( $price, $variable = false, $variation_prices = array(), $price_html = 'NATIVE' ) {
		$this->price           = $price;
		$this->variable        = $variable;
		$this->variation_prices = $variation_prices;
		$this->price_html      = $price_html;
	}

	public function get_price() {
		return $this->price;
	}

	public function is_type( $type ) {
		return $this->variable && 'variable' === $type;
	}

	public function get_variation_prices( $for_display ) {
		if ( ! $for_display ) {
			throw new RuntimeException( 'Variable prices must use WooCommerce display values.' );
		}
		return $this->variation_prices;
	}

	public function get_price_html() {
		return $this->price_html;
	}

	public function get_price_suffix( $price ) {
		return ' incl. ' . wc_price( $price * 1.2 ) . ' / excl. ' . wc_price( $price );
	}
}

$test_variations = array( 7 => new BBQ_Run_Test_Variation( 10 ) );
$cases = array(
	'simple' => array( new BBQ_Run_Test_Product( '12.5' ), 'NATIVE' ),
	'zero is a price' => array( new BBQ_Run_Test_Product( '0' ), 'NATIVE' ),
	'blank price' => array( new BBQ_Run_Test_Product( '' ), 'Prix sur demande' ),
	'equal variable prices' => array( new BBQ_Run_Test_Product( '10', true, array( 'price' => array( 10, 10 ) ), 'EQUAL' ), 'EQUAL' ),
	'different variable tax display and sale' => array(
		new BBQ_Run_Test_Product(
			'10',
			true,
			array(
				'price'         => array( 7 => 12.0, 8 => 20.0 ),
				'regular_price' => array( 7 => 15.0, 8 => 20.0 ),
			)
		),
		'À partir de</span> <del>$15.00</del> <ins>$12.00</ins> incl. $12.00 / excl. $10.00'
	),
	'unavailable minimum variation omits suffix' => array(
		new BBQ_Run_Test_Product( '10', true, array( 'price' => array( 99 => 12.0, 100 => 20.0 ) ) ),
		'À partir de</span> $12.00'
	),
);

foreach ( $cases as $name => $case ) {
	$actual = bbq_run_product_card_price_html( $case[0] );
	if ( false === strpos( $actual, $case[1] ) ) {
		fwrite( STDERR, $name . ' failed: ' . $actual . PHP_EOL );
		exit( 1 );
	}
	echo $name . ": ok\n";
}
