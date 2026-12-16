<section class="grain relative overflow-hidden bg-navy-900 py-20 text-white lg:py-28" aria-labelledby="how-title">
	<div class="container-x relative z-10">
		<div class="grid gap-6 lg:grid-cols-[1fr_minmax(0,400px)] lg:items-end">
			<h2 id="how-title" class="h-section"><?php echo nl_rich( nl_field( 'how_heading' ), 'italic text-ember' ); ?></h2>
			<p class="text-[16px] leading-relaxed text-white/65 lg:pb-2"><?php echo nl_text( nl_field( 'how_intro' ) ); ?></p>
		</div>
		<div class="relative mt-14 md:mt-20">
			<span class="absolute left-7 top-2 h-[calc(100%-2rem)] w-px bg-white/15 md:left-0 md:right-0 md:top-7 md:h-px md:w-full" aria-hidden="true"></span>
			<ol class="grid gap-10 md:grid-cols-3 md:gap-8">
			<?php foreach ( nl_rows( 'how_steps' ) as $i => $step ) : ?>
			<li class="relative flex gap-6 md:block">
				<span class="relative z-10 grid h-14 w-14 shrink-0 place-items-center rounded-full border border-white/20 bg-navy-900 font-display text-[24px]" style="font-weight:400"><?php echo (int) $i + 1; ?></span>
				<div class="md:mt-8 md:pr-6">
					<p class="flex items-center gap-2 text-[13px] font-semibold text-ember"><?php echo nl_icon( (string) $step['icon'], 'h-4 w-4' ); ?><?php echo nl_text( $step['meta'] ); ?></p>
					<h3 class="mt-3 font-display text-[28px] leading-tight tracking-[-0.015em]" style="font-weight:400"><?php echo nl_text( $step['title'] ); ?></h3>
					<p class="mt-3 max-w-[340px] text-[15px] leading-relaxed text-white/65"><?php echo nl_text( $step['text'] ); ?></p>
				</div>
			</li>
			<?php endforeach; ?>
			</ol>
		</div>
		<div class="mt-14 flex flex-col gap-4 border-t border-white/10 pt-10 sm:flex-row sm:items-center">
			<button type="button" data-quote="" class="btn btn-ember h-14 px-7 text-[16px]"><?php echo nl_text( nl_field( 'how_cta' ) ); ?><?php echo nl_icon( 'arrow', 'h-4 w-4', 2 ); ?></button>
			<a href="<?php echo esc_attr( nl_phone_href() ); ?>" class="btn btn-light-outline h-14 px-7 text-[16px]"><?php echo nl_icon( 'phone', 'h-4 w-4' ); ?><?php echo nl_text( nl_field( 'how_call' ) ); ?></a>
		</div>
	</div>
</section>
