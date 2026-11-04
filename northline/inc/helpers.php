<?php
/**
 * Content helpers. Every template reads content through nl_field() / nl_opt(),
 * which fall back to the demo values until the demo import (or an editor) has saved real ones.
 */

defined( 'ABSPATH' ) || exit;

function nl_home_id(): int {
	if ( 'page' === get_option( 'show_on_front' ) && get_option( 'page_on_front' ) ) {
		return (int) get_option( 'page_on_front' );
	}
	return (int) get_option( 'nl_home_page_id', 0 );
}

function nl_thanks_id(): int {
	$id = (int) nl_opt( 'lead_thanks_page' );
	return $id ?: (int) get_option( 'nl_thanks_page_id', 0 );
}

function nl_is_fixed_page( $id ): bool {
	$id = (int) $id;
	return $id && ( $id === nl_home_id() || $id === (int) get_option( 'nl_thanks_page_id', 0 ) );
}

function nl_acf(): bool {
	return function_exists( 'get_field' );
}

/** Home-page field (or a field on another post when $post_id is given). */
function nl_field( string $name, $post_id = null ) {
	$post_id = $post_id ?: nl_home_id();
	if ( nl_acf() && $post_id && get_post_meta( $post_id, '_nl_imported', true ) ) {
		return get_field( $name, $post_id );
	}
	return nl_defaults()[ $name ] ?? '';
}

/** Theme settings field. */
function nl_opt( string $name ) {
	if ( nl_acf() && get_option( 'nl_settings_imported' ) ) {
		return get_field( $name, 'option' );
	}
	return nl_default_settings()[ $name ] ?? '';
}

/** Repeater rows as an array (never null). */
function nl_rows( string $name, $post_id = null ): array {
	$rows = nl_field( $name, $post_id );
	return is_array( $rows ) ? $rows : [];
}

/** Replace {phone}, {year} and {business} tokens. */
function nl_tokens( string $text ): string {
	return strtr( $text, [
		'{phone}'    => (string) nl_opt( 'phone' ),
		'{year}'     => wp_date( 'Y' ),
		'{business}' => (string) nl_opt( 'biz_name' ),
	] );
}

/** Escaped text with *word* turned into <em>. */
function nl_rich( $text, string $em_class = 'italic', string $em_style = '' ): string {
	$html  = esc_html( nl_tokens( (string) $text ) );
	$style = $em_style ? ' style="' . esc_attr( $em_style ) . '"' : '';
	return preg_replace( '/\*(.+?)\*/', '<em class="' . esc_attr( $em_class ) . '"' . $style . '>$1</em>', $html );
}

/** Plain escaped text with tokens. */
function nl_text( $text ): string {
	return esc_html( nl_tokens( (string) $text ) );
}

function nl_phone_href( ?string $phone = null ): string {
	$digits = preg_replace( '/\D/', '', $phone ?? (string) nl_opt( 'phone' ) );
	if ( 10 === strlen( $digits ) ) {
		$digits = '1' . $digits;
	}
	return 'tel:+' . $digits;
}

function nl_phone(): string {
	return esc_html( (string) nl_opt( 'phone' ) );
}

/**
 * Image from an ACF image field (attachment ID) or a demo file name.
 * $alt: null = the attachment's own alt text, '' = decorative.
 */
function nl_img( $img, string $class, ?string $alt = null, array $attrs = [] ): string {
	if ( is_array( $img ) ) {
		$img = $img['ID'] ?? 0;
	}
	$size = $attrs['size'] ?? 'nl-hero';
	unset( $attrs['size'] );
	if ( is_numeric( $img ) && (int) $img ) {
		$a = array_merge( [ 'class' => $class ], $attrs );
		if ( null !== $alt ) {
			$a['alt'] = $alt;
		}
		return wp_get_attachment_image( (int) $img, $size, false, $a );
	}
	if ( ! $img ) {
		return '';
	}
	$file = basename( (string) $img );
	$alt  = $alt ?? ( nl_demo_alts()[ $file ] ?? '' );
	$html = '<img src="' . esc_url( NL_URI . '/demo/' . $file ) . '" alt="' . esc_attr( $alt ) . '" class="' . esc_attr( $class ) . '"';
	foreach ( $attrs as $k => $v ) {
		$html .= ' ' . $k . '="' . esc_attr( $v ) . '"';
	}
	return $html . '>';
}

/** Service key list: [ key => label ] from the quote form options. */
function nl_service_labels(): array {
	$out = [];
	foreach ( nl_rows( 'form_services' ) as $row ) {
		$out[ $row['value'] ] = $row['label'];
	}
	return $out;
}

function nl_timing_labels(): array {
	$out = [];
	foreach ( nl_rows( 'form_timings' ) as $row ) {
		$out[ $row['value'] ] = $row['label'];
	}
	return $out;
}

function nl_privacy_url(): string {
	$id = (int) nl_opt( 'privacy_page' );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return get_permalink( $id );
	}
	return get_privacy_policy_url() ?: '#privacy';
}
