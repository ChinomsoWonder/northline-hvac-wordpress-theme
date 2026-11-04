<?php
/**
 * One-click demo import: pages, images and every field. Never overwrites content that already exists.
 */

defined( 'ABSPATH' ) || exit;

const NL_IMAGE_FIELDS = [ 'hero_image', 'side_image', 'feat_image', 'why_image', 'fin_image', 'final_image' ];

/** Upload a demo image once; returns the attachment ID. */
function nl_demo_media( string $file ): int {
	$map = (array) get_option( 'nl_media_map', [] );
	if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
		return (int) $map[ $file ];
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$src = NL_DIR . '/demo/' . $file;
	$tmp = wp_tempnam( $file );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return 0;
	}
	$alt = nl_demo_alts()[ $file ] ?? '';
	$id  = media_handle_sideload( [ 'name' => $file, 'tmp_name' => $tmp ], 0, $alt );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	$map[ $file ] = $id;
	update_option( 'nl_media_map', $map, false );
	return (int) $id;
}

function nl_demo_page( string $option, string $title, string $slug ): int {
	$id = (int) get_option( $option, 0 );
	if ( $id && get_post( $id ) && 'trash' !== get_post_status( $id ) ) {
		return $id;
	}
	$id = (int) wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug ] );
	update_option( $option, $id );
	return $id;
}

/** Swap demo file names for attachment IDs (top-level image fields and review avatars). */
function nl_demo_resolve( string $name, $value ) {
	if ( in_array( $name, NL_IMAGE_FIELDS, true ) ) {
		return nl_demo_media( $value );
	}
	if ( 'reviews_items' === $name ) {
		foreach ( $value as &$row ) {
			$row['avatar'] = nl_demo_media( $row['avatar'] );
		}
	}
	return $value;
}

/** Write values through ACF using field keys, so repeaters and images are stored the ACF way. */
function nl_demo_write( array $values, $target, string $prefix = '' ): void {
	foreach ( $values as $name => $value ) {
		update_field( 'field_nl_' . $name, nl_demo_resolve( $name, $value ), $target );
	}
}

/**
 * @param bool $set_front Make the Home page the static front page.
 * @return array Summary of what was created or skipped.
 */
function nl_demo_import( bool $set_front = true ): array {
	if ( ! function_exists( 'update_field' ) ) {
		return [ 'error' => 'ACF Pro is not active.' ];
	}
	nl_register_fields();
	nl_install_roles();
	$log = [];

	$home   = nl_demo_page( 'nl_home_page_id', 'Home', 'home' );
	$thanks = nl_demo_page( 'nl_thanks_page_id', 'Thank You', 'thank-you' );

	$defaults = nl_defaults();
	$ty       = [ 'ty_heading' => $defaults['ty_heading'], 'ty_text' => $defaults['ty_text'], 'ty_cta' => $defaults['ty_cta'] ];
	$home_d   = array_diff_key( $defaults, $ty );

	if ( get_post_meta( $home, '_nl_imported', true ) ) {
		$log[] = "Home #$home already has content: skipped";
	} else {
		nl_demo_write( $home_d, $home );
		update_post_meta( $home, '_nl_imported', 1 );
		$log[] = "Home #$home filled";
	}

	if ( get_post_meta( $thanks, '_nl_imported', true ) ) {
		$log[] = "Thank-you #$thanks already has content: skipped";
	} else {
		nl_demo_write( $ty, $thanks );
		update_post_meta( $thanks, '_nl_imported', 1 );
		update_post_meta( $thanks, '_yoast_wpseo_meta-robots-noindex', 1 );
		$log[] = "Thank-you #$thanks filled";
	}

	if ( get_option( 'nl_settings_imported' ) ) {
		$log[] = 'Theme settings already saved: skipped';
	} else {
		$settings                     = nl_default_settings();
		$settings['lead_thanks_page'] = $thanks;
		$settings['privacy_page']     = (int) get_option( 'wp_page_for_privacy_policy' ) ?: '';
		nl_demo_write( $settings, 'option' );
		update_option( 'nl_settings_imported', 1 );
		$log[] = 'Theme settings filled';
	}

	if ( $set_front ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
		$log[] = 'Front page set';
	}
	$log[] = count( (array) get_option( 'nl_media_map', [] ) ) . ' demo images in the Media Library';
	return $log;
}
