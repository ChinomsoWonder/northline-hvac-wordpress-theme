<?php
/**
 * Hero with the quote card.
 */
?>
<section class="grain relative overflow-hidden bg-navy-900 text-white">
	<?php echo nl_img( nl_field( 'hero_image' ), 'absolute inset-0 h-full w-full object-cover object-[62%_center]', null, [ 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ] ); ?>
	<div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,27,51,0.97)_0%,rgba(11,27,51,0.9)_34%,rgba(11,27,51,0.45)_62%,rgba(11,27,51,0.6)_100%)] max-lg:bg-navy-900/85 max-lg:bg-none" aria-hidden="true"></div>
	<div class="absolute inset-x-0 bottom-0 h-48 bg-gradient-to-t from-navy-900/80 to-transparent" aria-hidden="true"></div>

	<div class="container-x relative z-10 grid items-center gap-12 pb-16 pt-12 md:pb-24 md:pt-16 lg:grid-cols-[minmax(0,1fr)_448px] lg:gap-16 lg:pb-28 lg:pt-20">
		<div class="nl-rise max-w-[640px]">
			<p class="flex items-center gap-3 text-[14px] font-medium text-white/80"><span class="h-px w-8 bg-ember" aria-hidden="true"></span><?php echo nl_text( nl_field( 'hero_eyebrow' ) ); ?></p>
			<h1 class="mt-6 font-display text-[50px] leading-[0.96] tracking-[-0.03em] sm:text-[68px] lg:text-[84px]" style="font-weight:360;font-variation-settings:'opsz' 144"><?php echo nl_rich( nl_field( 'hero_heading' ), 'italic text-ember', 'font-weight:340' ); ?></h1>
			<p class="mt-6 max-w-[520px] text-[17px] leading-relaxed text-white/75 sm:text-[18px]"><?php echo nl_text( nl_field( 'hero_intro' ) ); ?></p>

			<ul class="mt-8 flex flex-wrap gap-x-6 gap-y-3">
				<?php foreach ( nl_rows( 'hero_bullets' ) as $row ) : ?>
				<li class="flex items-center gap-2.5 text-[15px] font-medium"><span class="grid h-6 w-6 place-items-center rounded-full border border-ember/50 text-ember"><?php echo nl_icon( 'check', 'h-3.5 w-3.5', 2.2 ); ?></span><?php echo nl_text( $row['text'] ); ?></li>
				<?php endforeach; ?>
			</ul>

			<div class="mt-10 flex flex-col gap-5 sm:flex-row sm:items-center">
				<a href="<?php echo esc_attr( nl_phone_href() ); ?>" class="btn btn-ember h-14 px-7 text-[16px]"><?php echo nl_icon( 'phone', 'h-5 w-5', 1.75 ); ?><?php echo nl_text( nl_field( 'hero_cta' ) ); ?></a>
				<p class="max-w-[240px] text-[13.5px] leading-snug text-white/65"><?php echo nl_text( nl_field( 'hero_phone_note' ) ); ?></p>
			</div>
		</div>

		<div id="quote" class="nl-rise nl-rise-card scroll-mt-28 w-full lg:justify-self-end">
			<?php get_template_part( 'parts/quote/card' ); ?>
			<p class="mt-4 flex items-center justify-center gap-2 text-[13px] text-white/70"><?php echo nl_icon( 'lock', 'h-4 w-4' ); ?><?php echo nl_text( nl_field( 'form_footnote' ) ); ?></p>
		</div>
	</div>
</section>
