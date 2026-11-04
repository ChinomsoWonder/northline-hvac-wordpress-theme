<?php
/**
 * Thank-you page (used when Theme settings → Leads → "Go to the thank-you page" is chosen).
 */
get_header();
$pid = get_queried_object_id();
?>
<section class="grain relative overflow-hidden bg-navy-900 py-20 text-white md:py-28">
	<div class="container-x relative z-10 flex justify-center">
		<div class="w-full max-w-[520px] rounded-[24px] bg-white p-7 text-navy-900 shadow-float sm:p-10" data-thanks>
			<span class="grid h-14 w-14 place-items-center rounded-full bg-ember-soft text-ember"><?php echo nl_icon( 'check', 'h-7 w-7', 2 ); ?></span>
			<h1 class="mt-6 font-display text-[34px] leading-[1.05] tracking-[-0.015em] sm:text-[40px]" style="font-weight:400"><?php echo nl_rich( nl_field( 'ty_heading', $pid ) ); ?></h1>
			<p class="mt-3 text-[15.5px] leading-relaxed text-muted"><?php echo nl_text( nl_field( 'ty_text', $pid ) ); ?></p>
			<a href="<?php echo esc_attr( nl_phone_href() ); ?>" class="btn btn-ember mt-8 h-12 w-full text-[15px]"><?php echo nl_icon( 'phone', 'h-4 w-4', 1.75 ); ?><?php echo nl_text( nl_field( 'form_ok_call' ) ); ?></a>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-navy-outline mt-3 h-12 w-full text-[15px]"><?php echo nl_text( nl_field( 'ty_cta', $pid ) ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
