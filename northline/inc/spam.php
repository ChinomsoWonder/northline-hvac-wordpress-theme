<?php
/**
 * Spam protection for the quote endpoint: IP rate limit + optional Cloudflare Turnstile.
 * (The honeypot and minimum fill time are checked in nl_handle_quote.)
 */

defined( 'ABSPATH' ) || exit;

const NL_RATE_LIMIT = 5; // Submissions per IP per hour.

function nl_client_ip(): string {
	return sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
}

/** @return true|string True when allowed, otherwise an error code. */
function nl_spam_check( string $token ) {
	$key   = 'nl_rl_' . md5( nl_client_ip() . wp_salt( 'nonce' ) );
	$count = (int) get_transient( $key );
	if ( $count >= NL_RATE_LIMIT ) {
		return 'rate';
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$secret = (string) nl_opt( 'turnstile_secret' );
	if ( $secret && nl_opt( 'turnstile_site' ) ) {
		if ( ! $token ) {
			return 'captcha';
		}
		$res = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', [
			'timeout' => 8,
			'body'    => [ 'secret' => $secret, 'response' => $token, 'remoteip' => nl_client_ip() ],
		] );
		if ( is_wp_error( $res ) ) {
			return true; // Don't lose a lead because Cloudflare is unreachable.
		}
		$body = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( empty( $body['success'] ) ) {
			return 'captcha';
		}
	}
	return true;
}
