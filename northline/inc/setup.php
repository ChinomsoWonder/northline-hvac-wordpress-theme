<?php
/**
 * Appearance → Northline Setup: checklist, demo import and test email.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_theme_page( 'Northline Setup', 'Northline Setup', 'manage_options', 'nl-setup', 'nl_setup_page' );
} );

add_action( 'after_switch_theme', function () {
	set_transient( 'nl_setup_notice', 1, DAY_IN_SECONDS );
} );

add_action( 'admin_notices', function () {
	if ( get_transient( 'nl_setup_notice' ) && current_user_can( 'manage_options' ) && 'appearance_page_nl-setup' !== get_current_screen()->id ) {
		echo '<div class="notice notice-info is-dismissible"><p><strong>Northline is active.</strong> Finish the setup in <a href="' . esc_url( admin_url( 'themes.php?page=nl-setup' ) ) . '">Appearance → Northline Setup</a>.</p></div>';
	}
} );

function nl_plugin_active( string $file ): bool {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	return is_plugin_active( $file );
}

function nl_smtp_configured(): bool {
	$s = get_option( 'fluentmail-settings' );
	return is_array( $s ) && ! empty( $s['connections'] );
}

function nl_setup_checks(): array {
	$home      = nl_home_id();
	$demo_tel  = nl_default_settings()['phone'];
	$tracking  = array_filter( [ 'GA4' => nl_opt( 'ga4_id' ), 'Google Ads' => nl_opt( 'ads_id' ), 'Meta Pixel' => nl_opt( 'pixel_id' ) ] );
	$settings  = admin_url( 'admin.php?page=nl-settings' );
	$integr    = admin_url( 'admin.php?page=nl-integrations' );
	$recips    = implode( ', ', nl_lead_recipients() );
	return [
		[ nl_acf(), 'ACF Pro is active', 'Required for editing. Install and activate ACF Pro (Plugins → Add New → Upload).', '' ],
		[ nl_plugin_active( 'fluent-smtp/fluent-smtp.php' ), 'FluentSMTP is active', 'Required so lead emails reach the inbox.', admin_url( 'plugin-install.php?s=fluentsmtp&tab=search&type=term' ) ],
		[ (bool) ( $home && get_post_meta( $home, '_nl_imported', true ) ), 'Landing page content exists', 'Import the demo content below, then edit it.', '' ],
		[ 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === $home && $home, 'Home is the front page', 'Settings → Reading → "A static page", Homepage: Home.', admin_url( 'options-reading.php' ) ],
		[ nl_opt( 'phone' ) !== $demo_tel, 'Business details are your own', 'Still showing demo data. Replace the phone, address, rating, reviews and claims before launch.', $settings ],
		[ (bool) nl_opt( 'lead_emails' ), 'Lead alerts go to: ' . $recips, 'No address set, so alerts go to the site admin email.', $settings ],
		[ nl_smtp_configured(), 'SMTP is connected', 'Connect Gmail, Outlook, Brevo or another mailer in FluentSMTP, then send a test below.', admin_url( 'options-general.php?page=fluent-mail' ) ],
		[ (bool) $tracking, 'Tracking: ' . ( $tracking ? implode( ', ', array_keys( $tracking ) ) : 'none' ), 'Optional. Add GA4, Google Ads or Meta Pixel IDs.', $integr ],
		[ (bool) nl_opt( 'turnstile_site' ), 'Cloudflare Turnstile', 'Optional. The honeypot and rate limit are always on.', $integr ],
		[ defined( 'WPSEO_VERSION' ), 'Yoast SEO is active', 'Recommended for titles, descriptions and the sitemap.', admin_url( 'plugin-install.php?s=yoast&tab=search&type=term' ) ],
		[ nl_plugin_active( 'litespeed-cache/litespeed-cache.php' ) || ! str_contains( strtolower( $_SERVER['SERVER_SOFTWARE'] ?? '' ), 'litespeed' ), 'Caching', 'This host runs LiteSpeed: install LiteSpeed Cache.', admin_url( 'plugin-install.php?s=litespeed+cache&tab=search&type=term' ) ],
	];
}

function nl_setup_page(): void {
	delete_transient( 'nl_setup_notice' );
	$msg = sanitize_key( $_GET['nl_msg'] ?? '' );
	echo '<div class="wrap"><h1>Northline Setup</h1>';
	if ( 'imported' === $msg ) {
		echo '<div class="notice notice-success"><p>' . esc_html( (string) get_transient( 'nl_import_log' ) ) . '</p></div>';
	} elseif ( 'mail_ok' === $msg ) {
		echo '<div class="notice notice-success"><p>Test email sent to ' . esc_html( implode( ', ', nl_lead_recipients() ) ) . '. Check the inbox (and spam folder).</p></div>';
	} elseif ( 'mail_fail' === $msg ) {
		echo '<div class="notice notice-error"><p>The test email could not be sent. Check the FluentSMTP connection.</p></div>';
	}

	echo '<table class="widefat striped" style="max-width:900px"><tbody>';
	foreach ( nl_setup_checks() as [ $ok, $label, $help, $link ] ) {
		echo '<tr><td style="width:28px;font-size:18px">' . ( $ok ? '✅' : '⚠️' ) . '</td><td><strong>' . esc_html( $label ) . '</strong>';
		if ( ! $ok ) {
			echo '<br><span class="description">' . esc_html( $help ) . '</span>';
		}
		echo '</td><td style="width:90px">' . ( $link ? '<a href="' . esc_url( $link ) . '">Open</a>' : '' ) . '</td></tr>';
	}
	echo '</tbody></table>';

	$post = admin_url( 'admin-post.php' );
	echo '<h2>Demo content</h2><p>Creates the Home and Thank You pages, uploads the demo images and fills every field. Pages and settings that already have content are left alone.</p>';
	echo '<form method="post" action="' . esc_url( $post ) . '"><input type="hidden" name="action" value="nl_import_demo">';
	wp_nonce_field( 'nl_import_demo' );
	echo '<label><input type="checkbox" name="set_front" value="1" checked> Make Home the front page</label><p><button class="button button-primary">Import demo content</button></p></form>';

	echo '<h2>Lead emails</h2><form method="post" action="' . esc_url( $post ) . '"><input type="hidden" name="action" value="nl_test_email">';
	wp_nonce_field( 'nl_test_email' );
	echo '<p><button class="button">Send a test lead email</button></p></form>';

	echo '<h2>Where things are edited</h2><ul style="list-style:disc;margin-left:20px">'
		. '<li><strong>Pages → Home:</strong> every section of the landing page, including the quote form wording and options.</li>'
		. '<li><strong>Theme settings:</strong> business details, header and footer, lead emails, after-submit behaviour.</li>'
		. '<li><strong>Theme settings → Integrations:</strong> GA4, Google Ads, Meta Pixel, Turnstile keys.</li>'
		. '<li><strong>Leads:</strong> every quote request, status and CSV export.</li>'
		. '<li>In headings, wrap a word in <code>*asterisks*</code> to show it in italics. <code>{phone}</code> inserts the phone number.</li>'
		. '</ul></div>';
}

add_action( 'admin_post_nl_import_demo', function () {
	check_admin_referer( 'nl_import_demo' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	$log = nl_demo_import( ! empty( $_POST['set_front'] ) );
	set_transient( 'nl_import_log', implode( '. ', (array) $log ) . '.', MINUTE_IN_SECONDS * 5 );
	wp_safe_redirect( admin_url( 'themes.php?page=nl-setup&nl_msg=imported' ) );
	exit;
} );

add_action( 'admin_post_nl_test_email', function () {
	check_admin_referer( 'nl_test_email' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	$ok = wp_mail( nl_lead_recipients(), 'Test: new quote request alert', "This is a test of the lead alert email from " . home_url( '/' ) . ".\n\nIf it arrived in your inbox, lead alerts are working." );
	wp_safe_redirect( admin_url( 'themes.php?page=nl-setup&nl_msg=' . ( $ok ? 'mail_ok' : 'mail_fail' ) ) );
	exit;
} );
