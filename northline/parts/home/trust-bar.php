<?php
$badges = nl_rows( 'trust_badges' );
$last   = count( $badges ) - 1;
?>
<section aria-label="<?php esc_attr_e( 'Credentials and ratings', 'northline' ); ?>" class="border-b border-line bg-cream">
	<div class="container-x grid grid-cols-2 gap-y-10 py-12 sm:grid-cols-3 lg:grid-cols-5 lg:py-14">
		<?php foreach ( $badges as $i => $b ) : ?>
		<div class="flex flex-col items-center text-center lg:border-l lg:border-line lg:first:border-l-0<?php echo $i === $last ? ' col-span-2 sm:col-span-1' : ''; ?>">
			<div class="flex items-center gap-1.5 text-navy-900/55">
				<?php echo nl_laurel(); ?>
				<span class="grid min-w-[60px] place-items-center font-display text-[30px] leading-none tracking-[-0.02em] text-navy-900" style="font-weight:420"><?php echo '' !== (string) $b['value'] ? esc_html( $b['value'] ) : nl_icon( (string) $b['icon'], 'h-8 w-8', 1.4 ); ?></span>
				<?php echo nl_laurel( true ); ?>
			</div>
			<p class="mt-3 text-[14px] font-semibold"><?php echo nl_text( $b['label'] ); ?></p>
			<p class="mt-0.5 text-[12.5px] text-muted"><?php echo nl_text( $b['detail'] ); ?></p>
		</div>
		<?php endforeach; ?>
	</div>
</section>
