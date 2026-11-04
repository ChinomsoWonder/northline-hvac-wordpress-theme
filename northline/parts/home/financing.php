<section class="bg-white py-20 lg:py-24" aria-labelledby="financing-title">
	<div class="container-x">
		<div class="grain relative grid overflow-hidden rounded-[28px] bg-navy-900 text-white shadow-card lg:grid-cols-[minmax(0,1.25fr)_minmax(0,1fr)]">
			<div class="relative h-56 lg:order-2 lg:h-auto">
				<?php echo nl_img( nl_field( 'fin_image' ), 'absolute inset-0 h-full w-full object-cover', null, [ 'size' => 'nl-card', 'loading' => 'lazy', 'sizes' => '(min-width: 1024px) 520px, 100vw' ] ); ?>
				<div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(11,27,51,0)_40%,rgba(11,27,51,1)_100%)] lg:bg-[linear-gradient(90deg,rgba(11,27,51,1)_0%,rgba(11,27,51,0)_45%)]" aria-hidden="true"></div>
			</div>
			<div class="relative z-10 p-8 sm:p-12 lg:p-14">
				<p class="text-[13px] font-semibold text-ember"><?php echo nl_text( nl_field( 'fin_eyebrow' ) ); ?></p>
				<h2 id="financing-title" class="mt-4 font-display text-[38px] leading-[1.02] tracking-[-0.025em] sm:text-[52px]" style="font-weight:360"><?php echo nl_rich( nl_field( 'fin_heading' ), 'italic text-ember' ); ?></h2>
				<p class="mt-4 text-[18px] text-white/80"><?php echo nl_text( nl_field( 'fin_sub' ) ); ?></p>
				<ul class="mt-7 flex flex-wrap gap-x-6 gap-y-2.5">
					<?php foreach ( nl_rows( 'fin_perks' ) as $perk ) : ?>
					<li class="flex items-center gap-2 text-[14px] text-white/70"><?php echo nl_icon( 'check', 'h-4 w-4 text-ember', 2 ); ?><?php echo nl_text( $perk['text'] ); ?></li>
					<?php endforeach; ?>
				</ul>
				<div class="mt-9 flex flex-col gap-4 sm:flex-row sm:items-center">
					<button type="button" data-quote="<?php echo esc_attr( nl_field( 'fin_preset' ) ); ?>" class="btn btn-ember h-14 px-7 text-[16px]"><?php echo nl_text( nl_field( 'fin_cta' ) ); ?><?php echo nl_icon( 'arrow', 'h-4 w-4', 2 ); ?></button>
					<p class="text-[12.5px] leading-snug text-white/50 sm:max-w-[220px]"><?php echo nl_text( nl_field( 'fin_note' ) ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>
