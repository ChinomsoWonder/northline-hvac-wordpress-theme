<?php
$rating = (string) nl_opt( 'rating' );
?>
<section class="bg-cream py-20 lg:py-28" aria-labelledby="reviews-title">
	<div class="container-x">
		<div class="grid gap-10 lg:grid-cols-[1fr_auto] lg:items-end">
			<div class="min-w-0">
				<h2 id="reviews-title" class="h-section max-w-[640px]"><?php echo nl_rich( nl_field( 'reviews_heading' ) ); ?></h2>
				<p class="mt-5 max-w-[520px] text-[16.5px] leading-relaxed text-muted"><?php echo nl_text( nl_field( 'reviews_intro' ) ); ?></p>
			</div>
			<div class="flex min-w-0 flex-wrap items-center gap-4 rounded-[20px] border border-line bg-white px-5 py-6 shadow-soft sm:flex-nowrap sm:gap-6 sm:px-7">
				<?php echo nl_google( 'h-10 w-10 shrink-0' ); ?>
				<span class="h-14 w-px bg-line" aria-hidden="true"></span>
				<span class="font-display text-[64px] leading-[0.8] tracking-[-0.04em]" style="font-weight:360"><?php echo esc_html( $rating ); ?></span>
				<div>
					<?php echo nl_stars( 'h-5 w-5', sprintf( __( '%s out of 5 stars', 'northline' ), $rating ) ); ?>
					<p class="mt-2 text-[13.5px] text-muted"><?php printf( esc_html__( 'Based on %s Google reviews', 'northline' ), '<span class="font-semibold text-navy-900">' . esc_html( nl_opt( 'review_count_exact' ) ) . '</span>' ); ?></p>
				</div>
			</div>
		</div>
		<div class="mt-14 grid gap-5 md:grid-cols-3">
			<?php foreach ( nl_rows( 'reviews_items' ) as $r ) : ?>
			<figure class="flex flex-col rounded-[20px] border border-line bg-white p-7 shadow-soft">
				<div class="flex items-center justify-between gap-3">
					<?php echo nl_stars( 'h-4 w-4' ); ?>
					<span class="inline-flex items-center gap-1.5 rounded-full bg-cream px-2.5 py-1 text-[11.5px] font-medium text-navy-900"><?php echo nl_google( 'h-3.5 w-3.5' ); ?><?php echo nl_text( nl_field( 'reviews_badge' ) ); ?></span>
				</div>
				<blockquote class="mb-8 mt-6 font-display text-[19px] leading-[1.5] tracking-[-0.005em] text-navy-900" style="font-weight:380">“<?php echo esc_html( $r['quote'] ); ?>”</blockquote>
				<figcaption class="mt-auto flex items-center gap-3.5 border-t border-line pt-6">
					<?php echo nl_img( $r['avatar'], 'h-11 w-11 shrink-0 rounded-full object-cover', '', [ 'size' => 'thumbnail', 'loading' => 'lazy' ] ); ?>
					<span class="flex-1">
						<span class="block text-[15px] font-semibold"><?php echo esc_html( $r['name'] ); ?></span>
						<span class="flex items-center gap-1 text-[13px] text-muted"><?php echo nl_icon( 'pin', 'h-3.5 w-3.5' ); ?><?php echo esc_html( $r['area'] ); ?></span>
					</span>
					<span class="text-[12px] text-muted"><?php echo esc_html( $r['date'] ); ?></span>
				</figcaption>
			</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
