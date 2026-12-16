<section class="bg-cream py-20 lg:py-28" aria-labelledby="faq-title">
	<div class="container-x grid gap-12 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] lg:gap-20">
		<div class="lg:sticky lg:top-28 lg:self-start">
			<h2 id="faq-title" class="h-section"><?php echo nl_rich( nl_field( 'faq_heading' ) ); ?></h2>
			<p class="mt-5 max-w-[400px] text-[16.5px] leading-relaxed text-muted"><?php echo nl_text( nl_field( 'faq_intro' ) ); ?></p>
			<a href="<?php echo esc_attr( nl_phone_href() ); ?>" class="mt-8 flex max-w-[360px] items-center gap-4 rounded-2xl border border-line bg-white p-4 shadow-soft hover:border-navy-900/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-900 focus-visible:ring-offset-2 focus-visible:ring-offset-cream" style="transition:border-color 160ms ease-out">
				<span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-ember text-white"><?php echo nl_icon( 'phone', 'h-5 w-5' ); ?></span>
				<span>
					<span class="block text-[13px] text-muted"><?php echo nl_text( nl_field( 'faq_call_label' ) ); ?></span>
					<span class="block text-[17px] font-semibold"><?php echo nl_phone(); ?></span>
				</span>
			</a>
		</div>
		<div class="border-t border-line" data-faq>
			<?php foreach ( nl_rows( 'faq_items' ) as $i => $faq ) : $open = 0 === $i; $id = 'faq-' . $i; ?>
			<div class="border-b border-line">
				<h3>
					<button type="button" id="<?php echo esc_attr( $id ); ?>-trigger" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $id ); ?>-panel" class="flex w-full items-center justify-between gap-6 py-6 text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-900 focus-visible:ring-offset-4 focus-visible:ring-offset-cream">
						<span class="text-[17px] font-semibold tracking-[-0.01em] sm:text-[18px]"><?php echo esc_html( $faq['question'] ); ?></span>
						<span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border <?php echo $open ? 'border-navy-900 bg-navy-900 text-white' : 'border-line-strong text-navy-900'; ?>" style="transition:background-color 180ms ease-out, border-color 180ms ease-out, color 180ms ease-out" aria-hidden="true"><?php echo nl_icon( 'plus', 'h-4 w-4 transition-transform duration-200 ease-out' . ( $open ? ' rotate-45' : '' ), 1.75 ); ?></span>
					</button>
				</h3>
				<div id="<?php echo esc_attr( $id ); ?>-panel" role="region" aria-labelledby="<?php echo esc_attr( $id ); ?>-trigger" class="overflow-hidden"<?php echo $open ? '' : ' hidden'; ?>>
					<p class="max-w-[640px] pb-7 pr-12 text-[15.5px] leading-relaxed text-muted"><?php echo nl_text( $faq['answer'] ); ?></p>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
