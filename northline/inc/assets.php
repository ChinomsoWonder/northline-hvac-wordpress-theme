<?php
/**
 * Front-end assets.
 */

defined( 'ABSPATH' ) || exit;

function nl_asset_ver( string $rel ): string {
	$file = NL_DIR . '/' . $rel;
	return file_exists( $file ) ? (string) filemtime( $file ) : NL_VERSION;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'northline', NL_URI . '/assets/css/site.css', [], nl_asset_ver( 'assets/css/site.css' ) );
	wp_enqueue_script( 'northline', NL_URI . '/assets/js/site.js', [], nl_asset_ver( 'assets/js/site.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );

	$site_key = (string) nl_opt( 'turnstile_site' );
	if ( $site_key && is_front_page() ) {
		wp_enqueue_script( 'cf-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit', [], null, [ 'strategy' => 'defer', 'in_footer' => true ] );
	}

	$thanks = nl_thanks_id();
	wp_localize_script( 'northline', 'NL', [
		'endpoint'  => esc_url_raw( rest_url( 'northline/v1/quote' ) ),
		'services'  => nl_service_labels(),
		'timings'   => nl_timing_labels(),
		'after'     => ( 'thanks' === nl_opt( 'lead_after' ) && $thanks ) ? 'thanks' : 'inline',
		'thanksUrl' => $thanks ? get_permalink( $thanks ) : '',
		'turnstile' => $site_key,
		'adsSendTo' => nl_opt( 'ads_id' ) && nl_opt( 'ads_label' ) ? nl_opt( 'ads_id' ) . '/' . nl_opt( 'ads_label' ) : '',
		'okHeading' => nl_rich( nl_field( 'form_ok_heading' ) ),
		'okText'    => nl_text( nl_field( 'form_ok_text' ) ),
		'i18n'      => [
			/* translators: 1: current step, 2: total steps */
			'step'      => __( 'Step %1$d of %2$d', 'northline' ),
			/* translators: 1: days, 2: hours, 3: minutes */
			'remaining' => __( '%1$d days, %2$d hours, %3$d minutes remaining', 'northline' ),
		],
		'errors'    => [
			'service' => __( 'Choose a service to continue.', 'northline' ),
			'timing'  => __( 'Let us know when you need us.', 'northline' ),
			'zip'     => __( 'Enter a 5-digit ZIP code.', 'northline' ),
			'name'    => __( 'Enter your name.', 'northline' ),
			'phone'   => __( 'Enter a 10-digit phone number.', 'northline' ),
			'server'  => sprintf( __( 'Something went wrong. Please call us at %s.', 'northline' ), nl_opt( 'phone' ) ),
			'captcha' => __( 'Please complete the verification and try again.', 'northline' ),
		],
	] );

	// The landing templates don't use blocks: drop block and global styles there.
	if ( is_front_page() || ( is_page() && (int) get_queried_object_id() === $thanks ) ) {
		foreach ( [ 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles', 'core-block-supports' ] as $h ) {
			wp_dequeue_style( $h );
		}
	}
}, 20 );

add_action( 'wp_head', function () {
	foreach ( [ 'source-serif-4-latin-opsz-normal', 'hanken-grotesk-latin-wght-normal' ] as $f ) {
		echo '<link rel="preload" href="' . esc_url( NL_URI . "/assets/fonts/$f.woff2" ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
}, 1 );

add_filter( 'should_load_separate_core_block_assets', '__return_true' );
