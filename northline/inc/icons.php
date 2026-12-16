<?php
/**
 * Inline SVG components (ported 1:1 from the React source).
 */

defined( 'ABSPATH' ) || exit;

function nl_icon_paths(): array {
	return [
		'flame'       => '<path d="M12 21.25c-3.6 0-6.25-2.55-6.25-6 0-2.4 1.2-4.1 2.6-5.6.3 1.6 1.1 2.6 2.1 3.1-.4-3.3.8-6.4 3.3-8.5.4 2.9 2 4.6 3.4 6.2 1 1.2 1.85 2.6 1.85 4.8 0 3.45-3.4 6-7 6Z"></path><path d="M12 21.25c-1.5 0-2.6-1.05-2.6-2.5 0-1.5 1.2-2.4 2.1-3.6.5 1.2 1.3 1.6 1.9 2.2.5.5.9 1 .9 1.6 0 1.3-1 2.3-2.3 2.3Z"></path>',
		'furnace'     => '<rect x="4.5" y="2.75" width="15" height="18.5" rx="2"></rect><path d="M4.5 9h15M8 6h4M8 13h8M8 16h8M7 21.25v1M17 21.25v1"></path><circle cx="16" cy="6" r=".6" fill="currentColor"></circle>',
		'gauge'       => '<path d="M3.75 15.5a8.25 8.25 0 1 1 16.5 0"></path><path d="M12 15.5l3.6-4.2M6.5 15.5H5M19 15.5h-1.5M7.6 9.6l1 1M12 7.25v1.5"></path><circle cx="12" cy="15.5" r="1.25"></circle><path d="M4.5 19.75h15"></path>',
		'heatpump'    => '<rect x="2.75" y="5" width="18.5" height="13.5" rx="2"></rect><circle cx="10" cy="11.75" r="4"></circle><path d="M10 7.75c1 1.3 1 2.7 0 4s-1 2.7 0 4M6 11.75c1.3-1 2.7-1 4 0s2.7 1 4 0"></path><path d="M17 8.75h1.75M17 11.75h1.75M17 14.75h1.75M6 18.5v1.5M18 18.5v1.5"></path>',
		'snowflake'   => '<path d="M12 2.75v18.5M4 7.4l16 9.2M4 16.6l16-9.2"></path><path d="M9.5 4.25 12 6.5l2.5-2.25M9.5 19.75 12 17.5l2.5 2.25M4.6 10.4l3.2-.9-.8-3.2M19.4 13.6l-3.2.9.8 3.2M4.6 13.6l3.2.9-.8 3.2M19.4 10.4l-3.2-.9.8-3.2"></path>',
		'air'         => '<path d="M3 8.25h10.5a2.75 2.75 0 1 0-2.75-2.75"></path><path d="M3 12h14.25a2.75 2.75 0 1 1-2.75 2.75"></path><path d="M3 15.75h6.5"></path>',
		'calendar'    => '<rect x="3.75" y="4.75" width="16.5" height="15.5" rx="2"></rect><path d="M8 2.75v4M16 2.75v4M3.75 9.75h16.5M9 15l2 2 4-4"></path>',
		'question'    => '<circle cx="12" cy="12" r="9"></circle><path d="M9.6 9.4a2.5 2.5 0 1 1 3.4 2.35c-.6.25-1 .75-1 1.4v.6"></path><circle cx="12" cy="16.75" r=".7" fill="currentColor" stroke="none"></circle>',
		'phone'       => '<path d="M20.5 16.4v2.6a1.75 1.75 0 0 1-1.9 1.75 17.4 17.4 0 0 1-7.6-2.7 17.1 17.1 0 0 1-5.25-5.25A17.4 17.4 0 0 1 3.05 5.15 1.75 1.75 0 0 1 4.8 3.25h2.6a1.75 1.75 0 0 1 1.75 1.5c.1.85.3 1.65.6 2.45a1.75 1.75 0 0 1-.4 1.85l-1.1 1.1a14 14 0 0 0 5.25 5.25l1.1-1.1a1.75 1.75 0 0 1 1.85-.4c.8.3 1.6.5 2.45.6a1.75 1.75 0 0 1 1.5 1.9Z"></path>',
		'check'       => '<path d="M5 12.5l4.5 4.5L19 7.5"></path>',
		'arrow'       => '<path d="M4.75 12h14.5M13.5 6.25 19.25 12l-5.75 5.75"></path>',
		'lock'        => '<rect x="4.75" y="10.25" width="14.5" height="10.5" rx="2"></rect><path d="M8 10.25V7.5a4 4 0 0 1 8 0v2.75M12 14.5v2.25"></path>',
		'tag'         => '<path d="M3.25 12.1V4.75a1.5 1.5 0 0 1 1.5-1.5h7.35a1.5 1.5 0 0 1 1.06.44l7.65 7.65a1.5 1.5 0 0 1 0 2.12l-7.35 7.35a1.5 1.5 0 0 1-2.12 0L3.7 13.16a1.5 1.5 0 0 1-.45-1.06Z"></path><circle cx="8" cy="8" r="1.4"></circle>',
		'clock'       => '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3.25 2"></path>',
		'shield'      => '<path d="M12 2.75 19.5 5.6v5.65c0 4.6-3.15 8.55-7.5 9.85-4.35-1.3-7.5-5.25-7.5-9.85V5.6L12 2.75Z"></path><path d="m8.75 12 2.25 2.25 4.25-4.5"></path>',
		'award'       => '<circle cx="12" cy="9" r="5.75"></circle><path d="M8.6 13.6 7.25 21.25 12 18.75l4.75 2.5-1.35-7.65M10 9l1.5 1.5 2.75-2.75"></path>',
		'userCheck'   => '<circle cx="9.25" cy="8" r="3.75"></circle><path d="M2.75 20.25c.75-3.5 3.35-5.75 6.5-5.75 1.6 0 3 .55 4.15 1.5M15.75 11.25l2 2 3.75-3.75"></path>',
		'pin'         => '<path d="M12 21.25s-7-6-7-11.6a7 7 0 0 1 14 0c0 5.6-7 11.6-7 11.6Z"></path><circle cx="12" cy="9.5" r="2.5"></circle>',
		'plus'        => '<path d="M12 5v14M5 12h14"></path>',
		'clipboard'   => '<rect x="4.75" y="4.25" width="14.5" height="17" rx="2"></rect><path d="M9 4.25V3.5a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 .75.75v.75M8.5 10h7M8.5 13.5h7M8.5 17h4"></path>',
		'truck'       => '<path d="M2.75 15.5V6.25h11v9.25M13.75 9.75h4l3.5 3.5v2.25h-1.6M9 15.5h6.5M2.75 15.5h2.4"></path><circle cx="7" cy="16.75" r="1.75"></circle><circle cx="17.25" cy="16.75" r="1.75"></circle>',
		'home'        => '<path d="M3.25 10.5 12 3.75l8.75 6.75"></path><path d="M5.25 9v11.25h13.5V9M10 20.25v-5.5h4v5.5"></path>',
		'chevronLeft' => '<path d="M14.75 5.75 8.5 12l6.25 6.25"></path>',
	];
}

/** Icon choices for ACF select fields. */
function nl_icon_choices(): array {
	$keys = array_keys( nl_icon_paths() );
	return array_combine( $keys, $keys );
}

function nl_icon( string $name, string $class = 'h-6 w-6', $stroke = 1.5 ): string {
	$paths = nl_icon_paths();
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . esc_attr( $stroke ) . '" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}

function nl_logo( string $tone = 'dark' ): string {
	$light = 'light' === $tone;
	$word  = esc_html( (string) nl_opt( 'logo_word' ) );
	$sub   = esc_html( (string) nl_opt( 'logo_sub' ) );
	$img   = (int) nl_opt( $light ? 'logo_image_light' : 'logo_image' );
	if ( $img ) {
		return '<span class="flex items-center gap-2.5">' . wp_get_attachment_image( $img, 'medium', false, [ 'class' => 'h-9 w-auto', 'alt' => (string) nl_opt( 'biz_name' ) ?: get_bloginfo( 'name' ) ] ) . '</span>';
	}
	return '<span class="flex items-center gap-2.5"><svg viewBox="0 0 36 36" class="h-9 w-9 shrink-0" aria-hidden="true">'
		. '<rect width="36" height="36" rx="10" fill="' . ( $light ? 'rgba(255,255,255,0.08)' : '#0B1B33' ) . '" stroke="' . ( $light ? 'rgba(255,255,255,0.18)' : 'none' ) . '"></rect>'
		. '<path d="M10 22.5 18 11.5l8 11" fill="none" stroke="#F26B1D" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path>'
		. '<path d="M13.5 26.5h9" stroke="#fff" stroke-width="2.2" stroke-linecap="round"></path></svg>'
		. '<span class="flex flex-col leading-none">'
		. '<span class="font-display text-[22px] tracking-[-0.02em] ' . ( $light ? 'text-white' : 'text-navy-900' ) . '" style="font-weight:450">' . $word . '</span> '
		. '<span class="mt-1 text-[10px] font-semibold uppercase tracking-[0.2em] ' . ( $light ? 'text-white/60' : 'text-muted' ) . '">' . $sub . '</span>'
		. '</span></span>';
}

function nl_stars( string $class = 'h-4 w-4', string $label = '' ): string {
	$label = $label ?: __( 'Rated 5 out of 5 stars', 'northline' );
	$star = '<svg viewBox="0 0 20 20" class="' . esc_attr( $class ) . '" fill="currentColor" aria-hidden="true"><path d="M10 1.6l2.55 5.2 5.75.83-4.16 4.05.98 5.72L10 14.7l-5.12 2.7.98-5.72L1.7 7.63l5.75-.83L10 1.6Z"></path></svg>';
	return '<span class="flex items-center gap-0.5 text-ember" role="img" aria-label="' . esc_attr( $label ) . '">' . str_repeat( $star, 5 ) . '</span>';
}

function nl_google( string $class = 'h-5 w-5' ): string {
	return '<svg viewBox="0 0 48 48" class="' . esc_attr( $class ) . '" aria-hidden="true">'
		. '<path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3c-1.6 4.7-6.1 8-11.3 8-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 8 3l5.7-5.7C34 6.1 29.3 4 24 4 13 4 4 13 4 24s9 20 20 20 20-9 20-20c0-1.3-.1-2.6-.4-3.9z"></path>'
		. '<path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 8 3l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"></path>'
		. '<path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2c-2 1.5-4.5 2.4-7.2 2.4-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"></path>'
		. '<path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"></path></svg>';
}

function nl_laurel( bool $flip = false, string $class = 'h-14 w-5' ): string {
	$leaves = [ [ 13.2, 52, -48 ], [ 10, 44, -34 ], [ 8, 35.5, -20 ], [ 7.4, 27, -6 ], [ 8.2, 18.5, 8 ], [ 10.4, 10.5, 22 ] ];
	$out    = '<svg viewBox="0 0 22 62" class="' . esc_attr( $class ) . '"' . ( $flip ? ' style="transform:scaleX(-1)"' : '' ) . ' fill="none" stroke="currentColor" stroke-width="1.1" aria-hidden="true">';
	$out   .= '<path d="M17 60C8.5 50 5.5 34 8 20 9.3 13 11.8 7 15 2" stroke-linecap="round"></path>';
	foreach ( $leaves as [ $x, $y, $r ] ) {
		$cx   = $x - 2.8;
		$out .= '<ellipse cx="' . $cx . '" cy="' . $y . '" rx="1.8" ry="4.1" transform="rotate(' . $r . ' ' . $cx . ' ' . $y . ')"></ellipse>';
	}
	foreach ( array_slice( $leaves, 0, 5 ) as [ $x, $y, $r ] ) {
		$cx   = $x + 2.9;
		$cy   = $y - 3.6;
		$out .= '<ellipse cx="' . $cx . '" cy="' . $cy . '" rx="1.5" ry="3.4" transform="rotate(' . ( $r + 46 ) . ' ' . $cx . ' ' . $cy . ')"></ellipse>';
	}
	return $out . '</svg>';
}

function nl_seal( string $class = 'h-44 w-44' ): string {
	$ring  = esc_html( (string) nl_field( 'seal_ring' ) );
	$big   = esc_html( (string) nl_field( 'seal_big' ) );
	$small = esc_html( (string) nl_field( 'seal_small' ) );
	return '<svg viewBox="0 0 200 200" class="' . esc_attr( $class ) . '" role="img" aria-label="' . esc_attr( wp_strip_all_tags( $big . ' ' . (string) nl_field( 'seal_label' ) ) ) . '">'
		. '<defs><path id="seal-ring" d="M100 100m-78 0a78 78 0 1 1 156 0a78 78 0 1 1-156 0"></path></defs>'
		. '<circle cx="100" cy="100" r="97" fill="rgba(11,27,51,0.55)" stroke="rgba(255,255,255,0.28)" stroke-width="1"></circle>'
		. '<circle cx="100" cy="100" r="62" fill="none" stroke="#F26B1D" stroke-width="1.2"></circle>'
		. '<text fill="rgba(255,255,255,0.82)" font-family="Hanken Grotesk, sans-serif" font-size="10.5" font-weight="600" letter-spacing="2.6"><textPath href="#seal-ring" textLength="486" lengthAdjust="spacing">' . $ring . '</textPath></text>'
		. '<text x="100" y="104" text-anchor="middle" fill="#fff" font-family="\'Source Serif 4\', serif" font-size="38" font-weight="380" letter-spacing="-1">' . $big . '</text>'
		. '<text x="100" y="126" text-anchor="middle" fill="#F26B1D" font-family="\'Source Serif 4\', serif" font-style="italic" font-size="15">' . $small . '</text>'
		. '</svg>';
}
