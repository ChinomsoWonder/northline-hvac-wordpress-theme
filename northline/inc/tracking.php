<?php
/**
 * GA4 / Google Ads / Meta Pixel tags. Each loads only when its ID is set.
 * Conversion events are fired from assets/js/site.js.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
	if ( is_admin() || is_preview() ) {
		return;
	}
	$ga4   = preg_replace( '/[^A-Z0-9-]/i', '', (string) nl_opt( 'ga4_id' ) );
	$ads   = preg_replace( '/[^A-Z0-9-]/i', '', (string) nl_opt( 'ads_id' ) );
	$pixel = preg_replace( '/\D/', '', (string) nl_opt( 'pixel_id' ) );

	$gtag = $ga4 ?: $ads;
	if ( $gtag ) {
		echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr( $gtag ) . '"></script>' . "\n";
		echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());";
		foreach ( array_filter( [ $ga4, $ads ] ) as $id ) {
			echo "gtag('config','" . esc_js( $id ) . "');";
		}
		echo "</script>\n";
	}
	if ( $pixel ) {
		echo "<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','" . esc_js( $pixel ) . "');fbq('track','PageView');</script>\n";
	}
}, 5 );
