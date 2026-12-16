<?php
/**
 * Header: utility bar + sticky site header. Opens the page wrapper and <main>.
 */
$tel = esc_attr( nl_phone_href() );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-full focus:bg-white focus:px-5 focus:py-3 focus:text-[15px] focus:font-semibold focus:text-navy-900 focus:shadow-card focus:outline-none focus:ring-2 focus:ring-ember focus:ring-offset-4 focus:ring-offset-navy-900"><?php esc_html_e( 'Skip to content', 'northline' ); ?></a>
<div id="top" class="min-h-screen w-full bg-cream text-navy-900">
<section aria-label="<?php esc_attr_e( 'Contact', 'northline' ); ?>" class="bg-navy-950 text-[13px] text-white/75">
	<div class="container-x flex h-10 items-center justify-between gap-4">
		<p class="hidden items-center gap-2 sm:flex"><?php echo nl_icon( 'flame', 'h-4 w-4 text-ember' ); ?><?php echo nl_text( nl_opt( 'util_left' ) ); ?></p>
		<div class="flex w-full items-center justify-between gap-6 sm:w-auto sm:justify-end">
			<span class="flex items-center gap-2"><span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span></span><?php echo nl_text( nl_opt( 'util_status' ) ); ?></span>
			<a href="<?php echo $tel; ?>" class="flex items-center gap-1.5 rounded-sm font-semibold text-white hover:text-ember focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-4 focus-visible:ring-offset-navy-950" style="transition:color 150ms ease-out"><?php echo nl_icon( 'phone', 'h-3.5 w-3.5' ); ?><?php echo nl_phone(); ?></a>
		</div>
	</div>
</section>
<header class="sticky top-0 z-40 border-b border-line/80 bg-white/90 backdrop-blur-md">
	<div class="container-x flex h-[68px] items-center justify-between gap-6 max-[360px]:gap-2">
		<a href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>" class="rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ember"><?php echo nl_logo(); ?><span class="sr-only"><?php echo esc_html( is_front_page() ? __( ', back to top', 'northline' ) : __( ', home', 'northline' ) ); ?></span></a>
		<div class="flex items-center gap-5">
			<div class="hidden items-center gap-3 md:flex">
				<?php echo nl_google( 'h-6 w-6' ); ?>
				<div class="leading-tight">
					<div class="flex items-center gap-1.5"><span class="text-[15px] font-semibold"><?php echo esc_html( nl_opt( 'rating' ) ); ?></span><?php echo nl_stars( 'h-3.5 w-3.5', sprintf( __( '%s out of 5 stars', 'northline' ), nl_opt( 'rating' ) ) ); ?></div>
					<p class="text-[12px] text-muted"><?php echo esc_html( sprintf( __( '%s Google reviews', 'northline' ), nl_opt( 'review_count' ) ) ); ?></p>
				</div>
			</div>
			<span class="hidden h-8 w-px bg-line md:block" aria-hidden="true"></span>
			<a href="<?php echo $tel; ?>" class="btn btn-ember h-11 px-5 text-[15px] max-[360px]:px-3"><?php echo nl_icon( 'phone', 'h-4 w-4', 1.75 ); ?><?php echo nl_text( nl_opt( 'header_cta' ) ); ?></a>
		</div>
	</div>
</header>
<main id="main">
