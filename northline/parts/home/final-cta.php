<section class="grain relative overflow-hidden bg-navy-900 py-24 text-white lg:py-36" aria-labelledby="final-title">
	<?php echo nl_img( nl_field( 'final_image' ), 'absolute inset-0 h-full w-full object-cover', '', [ 'loading' => 'lazy', 'sizes' => '100vw' ] ); ?>
	<div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,27,51,0.96)_0%,rgba(11,27,51,0.85)_45%,rgba(11,27,51,0.45)_100%)] max-lg:bg-navy-900/85 max-lg:bg-none" aria-hidden="true"></div>
	<div class="container-x relative z-10 grid items-center gap-12 lg:grid-cols-[1fr_auto]">
		<div class="max-w-[720px]">
			<h2 id="final-title" class="font-display text-[44px] leading-[0.98] tracking-[-0.03em] sm:text-[60px] lg:text-[76px]" style="font-weight:360;font-variation-settings:'opsz' 144"><?php echo nl_rich( nl_field( 'final_heading' ), 'italic text-ember' ); ?></h2>
			<p class="mt-6 max-w-[520px] text-[17px] leading-relaxed text-white/75"><?php echo nl_text( nl_field( 'final_intro' ) ); ?></p>
			<div class="mt-10 flex flex-col gap-3 sm:flex-row">
				<a href="<?php echo esc_attr( nl_phone_href() ); ?>" class="btn btn-ember h-14 px-7 text-[16px]"><?php echo nl_icon( 'phone', 'h-5 w-5', 1.75 ); ?><?php echo nl_text( nl_field( 'final_call' ) ); ?></a>
				<button type="button" data-quote="" class="btn btn-light-outline h-14 px-7 text-[16px]"><?php echo nl_text( nl_field( 'final_cta' ) ); ?><?php echo nl_icon( 'arrow', 'h-4 w-4', 2 ); ?></button>
			</div>
		</div>
		<?php echo nl_seal( 'h-36 w-36 sm:h-44 sm:w-44 lg:h-52 lg:w-52' ); ?>
	</div>
</section>
