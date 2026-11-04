<section class="bg-cream py-20 lg:py-28" aria-labelledby="why-title">
	<div class="container-x grid items-center gap-14 lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)] lg:gap-20">
		<figure class="relative">
			<div class="aspect-[4/5] overflow-hidden rounded-[24px] bg-navy-800 shadow-card">
				<?php echo nl_img( nl_field( 'why_image' ), 'h-full w-full object-cover', null, [ 'size' => 'nl-card', 'loading' => 'lazy', 'sizes' => '(min-width: 1024px) 560px, 100vw' ] ); ?>
			</div>
			<figcaption class="absolute bottom-5 left-5 right-5 flex items-center gap-4 rounded-2xl bg-white/95 p-4 shadow-card backdrop-blur sm:right-auto sm:max-w-[320px]">
				<span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-navy-900 text-white"><?php echo nl_icon( 'award', 'h-5 w-5' ); ?></span>
				<span>
					<span class="block text-[15px] font-semibold"><?php echo nl_text( nl_field( 'why_caption_name' ) ); ?></span>
					<span class="block text-[13px] text-muted"><?php echo nl_text( nl_field( 'why_caption_role' ) ); ?></span>
				</span>
			</figcaption>
		</figure>
		<div>
			<h2 id="why-title" class="h-section"><?php echo nl_rich( nl_field( 'why_heading' ) ); ?></h2>
			<p class="mt-5 max-w-[520px] text-[16.5px] leading-relaxed text-muted"><?php echo nl_text( nl_field( 'why_intro' ) ); ?></p>
			<div class="mt-10 grid gap-x-10 sm:grid-cols-2">
				<?php foreach ( nl_rows( 'why_items' ) as $item ) : ?>
				<div class="border-t border-line py-6">
					<?php echo nl_icon( (string) $item['icon'], 'h-7 w-7 text-ember' ); ?>
					<h3 class="mt-4 text-[17px] font-semibold tracking-[-0.01em]"><?php echo nl_text( $item['title'] ); ?></h3>
					<p class="mt-1.5 text-[14.5px] leading-relaxed text-muted"><?php echo nl_text( $item['text'] ); ?></p>
				</div>
				<?php endforeach; ?>
			</div>
			<dl class="mt-6 grid grid-cols-3 rounded-2xl bg-navy-900 py-6 text-white">
				<?php foreach ( nl_rows( 'why_stats' ) as $stat ) : ?>
				<div class="border-l border-white/10 px-4 first:border-l-0 sm:px-6">
					<dt class="sr-only"><?php echo nl_text( $stat['label'] ); ?></dt>
					<dd class="font-display text-[28px] leading-none tracking-[-0.02em] sm:text-[36px]" style="font-weight:380"><?php echo esc_html( $stat['value'] ); ?></dd>
					<dd class="mt-2 text-[12.5px] leading-snug text-white/60 sm:text-[13px]"><?php echo nl_text( $stat['label'] ); ?></dd>
				</div>
				<?php endforeach; ?>
			</dl>
		</div>
	</div>
</section>
