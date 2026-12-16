<?php
$card_transition = 'transition:border-color 200ms cubic-bezier(0.23,1,0.32,1), box-shadow 200ms cubic-bezier(0.23,1,0.32,1), background-color 200ms cubic-bezier(0.23,1,0.32,1)';
?>
<section class="bg-white py-20 lg:py-28" aria-labelledby="services-title">
	<div class="container-x">
		<div class="grid gap-6 lg:grid-cols-[1fr_minmax(0,420px)] lg:items-end">
			<h2 id="services-title" class="h-section max-w-[620px]"><?php echo nl_rich( nl_field( 'services_heading' ) ); ?></h2>
			<p class="text-[16px] leading-relaxed text-muted lg:pb-2"><?php echo nl_text( nl_field( 'services_intro' ) ); ?></p>
		</div>

		<div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
			<div class="group relative isolate flex min-h-[420px] flex-col justify-end overflow-hidden rounded-[24px] bg-navy-900 p-7 text-white has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-ember has-[:focus-visible]:ring-offset-2 sm:col-span-2 sm:p-9 lg:row-span-2">
				<?php echo nl_img( nl_field( 'feat_image' ), 'absolute inset-0 -z-10 h-full w-full object-cover group-hover:scale-[1.03]', '', [ 'size' => 'nl-card', 'loading' => 'lazy', 'sizes' => '(min-width: 1024px) 600px, 100vw', 'style' => 'transition:transform 300ms cubic-bezier(0.23,1,0.32,1)' ] ); ?>
				<div class="absolute inset-0 -z-10 bg-[linear-gradient(180deg,rgba(11,27,51,0)_15%,rgba(11,27,51,0.94)_88%)]" aria-hidden="true"></div>
				<div>
					<span class="inline-flex items-center gap-2 rounded-full bg-navy-900/80 px-3 py-1 text-[12px] font-medium backdrop-blur"><span class="h-1.5 w-1.5 rounded-full bg-ember"></span><?php echo nl_text( nl_field( 'feat_badge' ) ); ?></span>
					<h3 class="mt-4 font-display text-[36px] leading-none tracking-[-0.02em] sm:text-[42px]" style="font-weight:380"><?php echo nl_text( nl_field( 'feat_title' ) ); ?></h3>
					<p class="mt-3 max-w-[440px] text-[15.5px] leading-relaxed text-white/75"><?php echo nl_text( nl_field( 'feat_text' ) ); ?></p>
					<button type="button" data-quote="<?php echo esc_attr( nl_field( 'feat_preset' ) ); ?>" class="mt-6 inline-flex items-center gap-2 text-left text-[15px] font-semibold text-ember after:absolute after:inset-0 after:content-[''] focus-visible:outline-none"><?php echo nl_text( nl_field( 'feat_cta' ) ); ?><span class="sr-only">: <?php echo nl_text( nl_field( 'feat_title' ) ); ?></span><?php echo nl_icon( 'arrow', 'h-4 w-4 transition-transform duration-150 ease-out group-hover:translate-x-1', 2 ); ?></button>
				</div>
			</div>
			<?php foreach ( nl_rows( 'services_items' ) as $s ) : ?>
			<div class="group relative flex flex-col rounded-[20px] border border-line bg-white p-6 hover:border-navy-900/25 hover:shadow-card has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-ember has-[:focus-visible]:ring-offset-2" style="<?php echo esc_attr( $card_transition ); ?>">
				<span class="grid h-12 w-12 place-items-center rounded-xl bg-cream text-navy-900"><?php echo nl_icon( (string) $s['icon'], 'h-6 w-6' ); ?></span>
				<h3 class="mt-7 text-[18px] font-semibold tracking-[-0.01em]"><?php echo nl_text( $s['title'] ); ?></h3>
				<p class="mt-2 text-[14.5px] leading-relaxed text-muted"><?php echo nl_text( $s['text'] ); ?></p>
				<button type="button" data-quote="<?php echo esc_attr( $s['preset'] ); ?>" class="mt-auto inline-flex items-center gap-1.5 pt-6 text-left text-[14px] font-semibold text-navy-900 after:absolute after:inset-0 after:content-[''] focus-visible:outline-none"><?php echo nl_text( nl_field( 'services_cta' ) ); ?><span class="sr-only">: <?php echo nl_text( $s['title'] ); ?></span><?php echo nl_icon( 'arrow', 'h-4 w-4 text-ember transition-transform duration-150 ease-out group-hover:translate-x-1', 2 ); ?></button>
			</div>
			<?php endforeach; ?>
		</div>

		<div class="mt-5 flex flex-col gap-6 rounded-[20px] border border-line bg-cream p-6 sm:p-8 md:flex-row md:items-center md:justify-between">
			<div class="flex items-start gap-5">
				<span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-white text-navy-900 shadow-soft"><?php echo nl_icon( (string) nl_field( 'plan_icon' ), 'h-6 w-6' ); ?></span>
				<div>
					<h3 class="text-[18px] font-semibold tracking-[-0.01em]"><?php echo nl_text( nl_field( 'plan_title' ) ); ?></h3>
					<p class="mt-1.5 max-w-[560px] text-[14.5px] leading-relaxed text-muted"><?php echo nl_text( nl_field( 'plan_text' ) ); ?></p>
				</div>
			</div>
			<div class="flex flex-wrap items-center gap-x-4 gap-y-4 sm:gap-x-6 md:shrink-0">
				<p class="leading-none"><span class="font-display text-[32px] tracking-[-0.02em]" style="font-weight:400"><?php echo esc_html( nl_field( 'plan_price' ) ); ?></span><span class="text-[14px] text-muted"><?php echo esc_html( nl_field( 'plan_period' ) ); ?></span></p>
				<button type="button" data-quote="<?php echo esc_attr( nl_field( 'plan_preset' ) ); ?>" class="btn btn-navy-outline h-12 px-6 text-[15px]"><?php echo nl_text( nl_field( 'plan_cta' ) ); ?></button>
			</div>
		</div>
	</div>
</section>
