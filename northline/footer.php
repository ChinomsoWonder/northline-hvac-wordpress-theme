<?php
/**
 * Footer + mobile sticky bar. Closes <main> and the page wrapper.
 */
$tel = esc_attr( nl_phone_href() );
?>
</main>
<footer class="bg-navy-950 pb-28 pt-14 text-[14px] text-white/60 md:pb-12">
	<div class="container-x">
		<div class="grid gap-10 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
			<div>
				<?php echo nl_logo( 'light' ); ?>
				<p class="mt-5 max-w-[280px] leading-relaxed"><?php echo nl_text( nl_opt( 'footer_blurb' ) ); ?></p>
			</div>
			<div>
				<p class="font-semibold text-white"><?php esc_html_e( 'Visit', 'northline' ); ?></p>
				<address class="mt-3 not-italic leading-relaxed"><?php echo esc_html( nl_opt( 'address_street' ) ); ?><br><?php echo esc_html( trim( nl_opt( 'address_city' ) . ', ' . nl_opt( 'address_region' ) . ' ' . nl_opt( 'address_zip' ), ', ' ) ); ?></address>
			</div>
			<div>
				<p class="font-semibold text-white"><?php esc_html_e( 'Hours', 'northline' ); ?></p>
				<p class="mt-3 leading-relaxed"><?php echo esc_html( nl_opt( 'hours' ) ); ?><br><?php echo esc_html( nl_opt( 'emergency' ) ); ?></p>
			</div>
			<div>
				<p class="font-semibold text-white"><?php esc_html_e( 'Call', 'northline' ); ?></p>
				<a href="<?php echo $tel; ?>" class="mt-3 block w-fit rounded-sm text-white hover:text-ember focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-4 focus-visible:ring-offset-navy-950" style="transition:color 150ms ease-out"><?php echo nl_phone(); ?></a>
				<p class="mt-1"><?php echo esc_html( nl_opt( 'license' ) ); ?></p>
			</div>
		</div>
		<div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-[13px] sm:flex-row sm:items-center sm:justify-between">
			<p><?php echo nl_text( nl_opt( 'copyright' ) ); ?></p>
			<a href="<?php echo esc_url( nl_privacy_url() ); ?>" class="rounded-sm underline-offset-4 hover:text-white hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-4 focus-visible:ring-offset-navy-950"><?php echo esc_html( nl_opt( 'privacy_label' ) ); ?></a>
		</div>
	</div>
</footer>
<nav aria-label="<?php esc_attr_e( 'Quick contact', 'northline' ); ?>" class="fixed inset-x-0 bottom-0 z-50 grid grid-cols-2 gap-3 border-t border-line bg-white/95 px-4 pt-3 backdrop-blur-md md:hidden" style="padding-bottom:max(env(safe-area-inset-bottom), 12px)">
	<a href="<?php echo $tel; ?>" class="btn btn-ember h-12 text-[15px]"><?php echo nl_icon( 'phone', 'h-4 w-4', 1.75 ); ?><?php echo nl_text( nl_opt( 'mobile_call' ) ); ?></a>
	<?php if ( is_front_page() ) : ?>
	<button type="button" data-quote="" class="btn btn-navy-outline h-12 text-[15px]"><?php echo nl_text( nl_opt( 'mobile_quote' ) ); ?></button>
	<?php else : ?>
	<a href="<?php echo esc_url( home_url( '/#quote' ) ); ?>" class="btn btn-navy-outline h-12 text-[15px]"><?php echo nl_text( nl_opt( 'mobile_quote' ) ); ?></a>
	<?php endif; ?>
</nav>
</div>
<?php wp_footer(); ?>
</body>
</html>
