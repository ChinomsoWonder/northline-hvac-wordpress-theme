<?php
/**
 * Seasonal offers: coupon card with countdown + side card.
 */
if ( ! nl_field( 'offers_show' ) ) {
	return;
}
$end  = date_create_immutable( (string) nl_field( 'offers_end' ) ?: 'now', wp_timezone() );
$left = max( 0, $end->getTimestamp() - time() );
$cd   = [
	'days'  => [ __( 'Days', 'northline' ), intdiv( $left, 86400 ) ],
	'hours' => [ __( 'Hours', 'northline' ), intdiv( $left, 3600 ) % 24 ],
	'mins'  => [ __( 'Mins', 'northline' ), intdiv( $left, 60 ) % 60 ],
];
$ends       = str_replace( '{date}', wp_date( 'M j', $end->getTimestamp() ), (string) nl_field( 'offer_ends_label' ) );
$side_title = str_replace( "\n", '<br>', esc_html( trim( str_replace( "\r", '', wp_strip_all_tags( preg_replace( '/<br\s*\/?>\s*/i', "\n", (string) nl_field( 'side_title' ) ) ) ) ) ) );
?>
<section class="bg-cream py-20 lg:py-28" aria-labelledby="offers-title">
	<div class="container-x">
		<div class="grid gap-6 lg:grid-cols-[1fr_minmax(0,420px)] lg:items-end">
			<h2 id="offers-title" class="h-section max-w-[640px]"><?php echo nl_rich( nl_field( 'offers_heading' ) ); ?></h2>
			<p class="text-[16px] leading-relaxed text-muted lg:pb-2"><?php echo nl_text( nl_field( 'offers_intro' ) ); ?></p>
		</div>

		<div class="mt-12 grid gap-6 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
			<article class="grain relative overflow-hidden rounded-[24px] bg-navy-900 text-white shadow-card">
				<div class="relative z-10 grid md:grid-cols-[minmax(0,1fr)_auto_260px]">
					<div class="p-7 sm:p-10">
						<p class="text-[13px] font-semibold text-ember"><?php echo nl_text( nl_field( 'offer_label' ) ); ?></p>
						<div class="mt-4 flex items-end gap-5">
							<span class="font-display text-[96px] leading-[0.8] tracking-[-0.04em] sm:text-[124px]" style="font-weight:340"><?php echo esc_html( nl_field( 'offer_price' ) ); ?></span>
							<div class="pb-1.5">
								<p class="text-[15px] text-white/55 line-through decoration-ember/80"><?php echo esc_html( nl_field( 'offer_reg' ) ); ?></p>
								<p class="mt-1 text-[18px] font-semibold"><?php echo nl_text( nl_field( 'offer_title' ) ); ?></p>
							</div>
						</div>
						<p class="mt-5 max-w-[440px] text-[15px] leading-relaxed text-white/70"><?php echo nl_text( nl_field( 'offer_text' ) ); ?></p>
						<ul class="mt-7 grid gap-x-6 gap-y-2.5 sm:grid-cols-2">
							<?php foreach ( nl_rows( 'offer_checklist' ) as $row ) : ?>
							<li class="flex items-start gap-2.5 text-[14px] text-white/85"><?php echo nl_icon( 'check', 'mt-0.5 h-4 w-4 shrink-0 text-ember', 2 ); ?><?php echo nl_text( $row['text'] ); ?></li>
							<?php endforeach; ?>
						</ul>
						<p class="mt-4 text-[13px] text-white/50"><?php echo nl_text( nl_field( 'offer_note' ) ); ?></p>
					</div>

					<div class="relative mx-7 h-px border-t border-dashed border-white/20 md:mx-0 md:my-8 md:h-auto md:w-px md:border-l md:border-t-0" aria-hidden="true">
						<span class="absolute -left-10 -top-3 h-6 w-6 rounded-full bg-cream md:-left-3 md:-top-11"></span>
						<span class="absolute -right-10 -top-3 h-6 w-6 rounded-full bg-cream md:-bottom-11 md:-left-3 md:right-auto md:top-auto"></span>
					</div>

					<div class="flex flex-col justify-between gap-8 p-7 sm:p-10 md:px-8">
						<div>
							<p class="flex items-center gap-2 text-[14px] font-medium text-white/80"><?php echo nl_icon( 'clock', 'h-4 w-4 text-ember' ); ?><?php echo nl_text( $ends ); ?></p>
							<div role="group" class="mt-4 grid grid-cols-3 gap-2" data-countdown="<?php echo esc_attr( $end->format( 'c' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( '%1$d days, %2$d hours, %3$d minutes remaining', 'northline' ), $cd['days'][1], $cd['hours'][1], $cd['mins'][1] ) ); ?>">
								<?php foreach ( $cd as $unit => [ $label, $value ] ) : ?>
								<div class="rounded-xl border border-white/10 bg-white/[0.04] py-3 text-center">
									<span class="block font-display text-[30px] leading-none tabular-nums" style="font-weight:400" data-unit="<?php echo esc_attr( $unit ); ?>"><?php echo esc_html( str_pad( (string) $value, 2, '0', STR_PAD_LEFT ) ); ?></span>
									<span class="mt-1.5 block text-[11px] text-white/50"><?php echo esc_html( $label ); ?></span>
								</div>
								<?php endforeach; ?>
							</div>
						</div>
						<div>
							<button type="button" data-quote="<?php echo esc_attr( nl_field( 'offer_preset' ) ); ?>" class="btn btn-ember h-14 w-full text-[16px]"><?php echo nl_text( nl_field( 'offer_cta' ) ); ?><?php echo nl_icon( 'arrow', 'h-4 w-4', 2 ); ?></button>
							<p class="mt-3 text-center text-[12px] text-white/50"><?php echo nl_text( nl_field( 'offer_fine' ) ); ?></p>
						</div>
					</div>
				</div>
			</article>

			<article class="flex flex-col overflow-hidden rounded-[24px] border border-line bg-white shadow-card">
				<?php echo nl_img( nl_field( 'side_image' ), 'h-48 w-full object-cover lg:h-56', null, [ 'size' => 'nl-card', 'loading' => 'lazy', 'sizes' => '(min-width: 1024px) 460px, 100vw' ] ); ?>
				<div class="flex flex-1 flex-col p-7 sm:p-9">
					<div class="flex items-end gap-4">
						<span class="font-display text-[76px] leading-[0.8] tracking-[-0.04em]" style="font-weight:340"><?php echo esc_html( nl_field( 'side_price' ) ); ?></span>
						<p class="pb-1 text-[17px] font-semibold leading-snug"><?php echo $side_title; ?></p>
					</div>
					<p class="mt-5 text-[15px] leading-relaxed text-muted"><?php echo nl_text( nl_field( 'side_text' ) ); ?></p>
					<button type="button" data-quote="<?php echo esc_attr( nl_field( 'side_preset' ) ); ?>" class="btn btn-navy-outline mt-auto h-12 w-full text-[15px] max-lg:mt-7"><?php echo nl_text( nl_field( 'side_cta' ) ); ?><?php echo nl_icon( 'arrow', 'h-4 w-4', 2 ); ?></button>
				</div>
			</article>
		</div>
	</div>
</section>
