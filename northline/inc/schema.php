<?php
/**
 * LocalBusiness (HVACBusiness) structured data. Added to Yoast's graph when Yoast is active,
 * otherwise printed as its own JSON-LD block on the front page.
 */

defined( 'ABSPATH' ) || exit;

function nl_business_schema(): array {
	$home  = home_url( '/' );
	$hero  = nl_field( 'hero_image' );
	$image = is_numeric( $hero ) ? wp_get_attachment_image_url( (int) $hero, 'full' ) : NL_URI . '/demo/' . $hero;
	$hours = array_filter( array_map( 'trim', explode( ',', (string) nl_opt( 'schema_hours' ) ) ) );

	$node = [
		'@type'      => 'HVACBusiness',
		'@id'        => $home . '#localbusiness',
		'name'       => nl_opt( 'biz_name' ),
		'url'        => $home,
		'telephone'  => preg_replace( '/^tel:/', '', nl_phone_href() ),
		'image'      => $image,
		'address'    => [
			'@type'           => 'PostalAddress',
			'streetAddress'   => nl_opt( 'address_street' ),
			'addressLocality' => nl_opt( 'address_city' ),
			'addressRegion'   => nl_opt( 'address_region' ),
			'postalCode'      => nl_opt( 'address_zip' ),
			'addressCountry'  => 'US',
		],
		'areaServed' => array_map( fn( $a ) => [ '@type' => 'City', 'name' => $a['name'] ], nl_rows( 'area_items' ) ),
	];
	if ( $hours ) {
		$node['openingHours'] = array_values( $hours );
	}
	return array_filter( $node );
}

add_filter( 'wpseo_schema_graph', function ( $graph ) {
	if ( is_front_page() ) {
		$graph[] = nl_business_schema();
	}
	return $graph;
} );

add_action( 'wp_head', function () {
	if ( is_front_page() && ! defined( 'WPSEO_VERSION' ) ) {
		$data = array_merge( [ '@context' => 'https://schema.org' ], nl_business_schema() );
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}, 20 );
