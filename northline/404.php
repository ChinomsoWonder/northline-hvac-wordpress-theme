<?php
get_header();
?>
<section class="grain relative overflow-hidden bg-navy-900 py-24 text-white lg:py-32">
	<div class="container-x relative z-10 max-w-[720px] text-center">
		<p class="text-[13px] font-semibold text-ember">404</p>
		<h1 class="mt-4 font-display text-[44px] leading-[0.98] tracking-[-0.03em] sm:text-[60px]" style="font-weight:360"><?php echo nl_rich( __( 'This page went *cold.*', 'northline' ), 'italic text-ember' ); ?></h1>
		<p class="mx-auto mt-6 max-w-[480px] text-[17px] leading-relaxed text-white/75"><?php esc_html_e( "The page you're looking for doesn't exist. Head back home or give us a call.", 'northline' ); ?></p>
		<div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-ember h-14 px-7 text-[16px]"><?php esc_html_e( 'Back to the home page', 'northline' ); ?></a>
			<a href="<?php echo esc_attr( nl_phone_href() ); ?>" class="btn btn-light-outline h-14 px-7 text-[16px]"><?php echo nl_icon( 'phone', 'h-4 w-4' ); ?><?php echo nl_phone(); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
