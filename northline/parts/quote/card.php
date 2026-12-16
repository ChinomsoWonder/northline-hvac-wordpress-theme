<?php
/**
 * 3-step quote card. Steps, validation and submit are handled in assets/js/site.js.
 */

if ( ! function_exists( 'nl_option_tile' ) ) :
/** Option tile (radio-style button). One tile per group is a Tab stop; arrow keys move between them (site.js). */
function nl_option_tile( string $group, string $value, string $label, string $detail = '', string $icon = '', string $layout = 'stack', string $class = '', bool $tab_stop = false ): string {
	$layout_cls = 'stack' === $layout ? 'min-h-[96px] flex-col justify-between gap-3' : 'items-center gap-3';
	$cls        = trim( "relative flex rounded-2xl border p-4 text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ember focus-visible:ring-offset-2 $layout_cls border-line bg-white hover:border-navy-900/35 hover:bg-cream/60 $class" );
	$html       = '<button type="button" role="radio" aria-checked="false" tabindex="' . ( $tab_stop ? '0' : '-1' ) . '" data-tile="' . esc_attr( $group ) . '" data-value="' . esc_attr( $value ) . '" class="' . esc_attr( $cls ) . '" style="transition:background-color 150ms cubic-bezier(0.23,1,0.32,1), border-color 150ms cubic-bezier(0.23,1,0.32,1)">';
	if ( $icon ) {
		$html .= nl_icon( $icon, 'h-7 w-7 shrink-0 text-navy-900' );
	}
	$html .= '<span class="pr-6"><span class="block text-[15px] font-semibold leading-tight text-navy-900">' . esc_html( $label ) . '</span>';
	if ( $detail ) {
		$html .= '<span class="mt-1 block text-[12.5px] leading-tight text-muted">' . esc_html( $detail ) . '</span>';
	}
	$html .= '</span><span class="absolute right-3 top-3 grid h-5 w-5 place-items-center rounded-full border border-line-control bg-white text-transparent" aria-hidden="true">' . nl_icon( 'check', 'h-3 w-3', 2.4 ) . '</span></button>';
	return $html;
}

/** Step prompt. Receives focus when the step opens, so it also says which step it is. */
function nl_step_prompt( int $n, string $text ): string {
	return '<p id="quote-step-' . $n . '" tabindex="-1" class="mb-3 rounded-sm text-[14px] font-medium text-muted focus:outline-none focus-visible:ring-2 focus-visible:ring-navy-900 focus-visible:ring-offset-4">'
		/* translators: 1: current step, 2: total steps */
		. '<span class="sr-only">' . esc_html( sprintf( __( 'Step %1$d of %2$d', 'northline' ), $n, 3 ) ) . ': </span>'
		. '<span id="quote-step-' . $n . '-text">' . nl_text( $text ) . '</span></p>';
}

/** Text input with label and error slot. */
function nl_text_field( string $id, string $name, string $label, string $placeholder, string $autocomplete, string $inputmode, string $type = 'text' ): string {
	return '<div><label for="' . esc_attr( $id ) . '" class="block text-[13px] font-semibold text-navy-900">' . esc_html( $label ) . '</label>'
		. '<input id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" type="' . esc_attr( $type ) . '" value="" placeholder="' . esc_attr( $placeholder ) . '" inputmode="' . esc_attr( $inputmode ) . '" autocomplete="' . esc_attr( $autocomplete ) . '" required aria-invalid="false"'
		. ' class="mt-1.5 h-12 w-full rounded-xl border bg-white px-4 text-[15px] text-navy-900 placeholder:text-muted/70 focus:outline-none focus:ring-4 border-line-control focus:border-navy-900 focus:ring-navy-900/10" style="transition:border-color 150ms ease-out, box-shadow 150ms ease-out">'
		. '<p id="' . esc_attr( $id ) . '-error" class="mt-1.5 text-[12.5px] font-medium text-red-600" hidden></p></div>';
}
endif;

$services = nl_rows( 'form_services' );
$timings  = nl_rows( 'form_timings' );
$last     = count( $services ) - 1;
$names    = [ nl_field( 'form_s1_name' ), nl_field( 'form_s2_name' ), nl_field( 'form_s3_name' ) ];
?>
<div class="rounded-[24px] bg-white p-6 text-navy-900 shadow-float sm:p-8" data-quote-card data-step-names="<?php echo esc_attr( wp_json_encode( $names ) ); ?>" data-submit-label="<?php echo esc_attr( nl_tokens( (string) nl_field( 'form_submit' ) ) ); ?>">
	<div data-quote-form>
		<div class="flex items-center justify-between text-[13px]">
			<span class="font-semibold" data-step-label><?php echo esc_html( sprintf( __( 'Step %1$d of %2$d', 'northline' ), 1, 3 ) ); ?></span>
			<span class="text-muted" data-step-name><?php echo esc_html( $names[0] ); ?></span>
		</div>
		<div class="mt-3 grid grid-cols-3 gap-1.5" aria-hidden="true">
			<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
			<span class="h-1 overflow-hidden rounded-full bg-line"><span class="block h-full rounded-full bg-ember" data-progress style="width:<?php echo 1 === $i ? '100%' : '0%'; ?>;transition:width 250ms cubic-bezier(0.23,1,0.32,1)"></span></span>
			<?php endfor; ?>
		</div>

		<h2 class="mt-6 font-display text-[28px] leading-[1.06] tracking-[-0.015em] sm:text-[30px]" style="font-weight:400"><?php echo nl_rich( nl_field( 'form_heading' ) ); ?></h2>

		<form novalidate class="mt-5" data-form>
			<div class="nl-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

			<div data-panel="1">
				<?php echo nl_step_prompt( 1, (string) nl_field( 'form_s1_prompt' ) ); ?>
				<div role="radiogroup" aria-labelledby="quote-step-1-text" aria-required="true" data-group="service" class="grid grid-cols-2 gap-2.5">
					<?php
					foreach ( $services as $i => $s ) {
						echo nl_option_tile( 'service', $s['value'], $s['label'], '', (string) $s['icon'], $i === $last ? 'row' : 'stack', $i === $last ? 'col-span-2' : '', 0 === $i );
					}
					?>
				</div>
				<p class="mt-3 text-[12.5px] font-medium text-red-600" role="alert" id="quote-service-error" data-error="service" hidden></p>
			</div>

			<div data-panel="2" hidden>
				<?php echo nl_step_prompt( 2, (string) nl_field( 'form_s2_prompt' ) ); ?>
				<div class="space-y-5">
					<div role="radiogroup" aria-labelledby="quote-step-2-text" aria-required="true" data-group="timing" class="grid grid-cols-3 gap-2">
						<?php
						foreach ( $timings as $i => $t ) {
							echo nl_option_tile( 'timing', $t['value'], $t['label'], (string) $t['detail'], '', 'stack', 'min-h-[88px] !p-3.5', 0 === $i );
						}
						?>
					</div>
					<?php echo nl_text_field( 'quote-zip', 'zip', nl_field( 'form_zip_label' ), nl_field( 'form_zip_ph' ), 'postal-code', 'numeric' ); ?>
				</div>
				<p class="mt-3 text-[12.5px] font-medium text-red-600" role="alert" id="quote-timing-error" data-error="timing" hidden></p>
			</div>

			<div data-panel="3" hidden>
				<?php echo nl_step_prompt( 3, (string) nl_field( 'form_s3_prompt' ) ); ?>
				<div class="space-y-4">
					<?php echo nl_text_field( 'quote-name', 'name', nl_field( 'form_name_label' ), nl_field( 'form_name_ph' ), 'name', 'text' ); ?>
					<?php echo nl_text_field( 'quote-phone', 'phone', nl_field( 'form_phone_label' ), nl_field( 'form_phone_ph' ), 'tel', 'tel', 'tel' ); ?>
				</div>
				<div data-turnstile class="mt-4 empty:hidden"></div>
				<p class="mt-3 text-[12.5px] font-medium text-red-600" role="alert" data-error="form" hidden></p>
			</div>

			<div class="mt-6 flex items-center gap-3">
				<button type="button" data-back aria-label="<?php esc_attr_e( 'Go back a step', 'northline' ); ?>" class="btn h-14 w-14 shrink-0 border border-line-strong text-navy-900 hover:border-navy-900" hidden><?php echo nl_icon( 'chevronLeft', 'h-5 w-5' ); ?></button>
				<button type="submit" class="btn btn-ember h-14 flex-1 text-[16px]" data-submit>
<?php echo nl_text( nl_field( 'form_continue' ) ); ?><?php echo str_replace( '<svg ', '<svg data-label-icon ', nl_icon( 'arrow', 'h-4 w-4', 2 ) ); ?><span class="contents" data-label-busy hidden><span class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span><?php echo nl_text( nl_field( 'form_sending' ) ); ?></span>
				</button>
			</div>
			<p class="mt-3 text-[11.5px] leading-relaxed text-muted" data-consent hidden><?php echo nl_text( nl_field( 'form_consent' ) ); ?></p>
		</form>
		<noscript><p class="mt-4 text-[14px] text-muted"><?php echo esc_html( sprintf( __( 'Please call us at %s to request a quote.', 'northline' ), nl_opt( 'phone' ) ) ); ?></p></noscript>
	</div>

	<div data-success hidden role="status" aria-live="polite">
		<span class="grid h-14 w-14 place-items-center rounded-full bg-ember-soft text-ember"><?php echo nl_icon( 'check', 'h-7 w-7', 2 ); ?></span>
		<h2 class="mt-6 rounded-sm font-display text-[30px] leading-[1.05] tracking-[-0.015em] focus:outline-none focus-visible:ring-2 focus-visible:ring-navy-900 focus-visible:ring-offset-4" style="font-weight:400" tabindex="-1" data-ok-heading></h2>
		<p class="mt-3 text-[15px] leading-relaxed text-muted" data-ok-text></p>
		<dl class="mt-6 divide-y divide-line rounded-2xl border border-line text-[14px]">
			<div class="flex justify-between px-4 py-3"><dt class="text-muted"><?php esc_html_e( 'Service', 'northline' ); ?></dt><dd class="font-semibold" data-ok="service"></dd></div>
			<div class="flex justify-between px-4 py-3"><dt class="text-muted"><?php esc_html_e( 'Timing', 'northline' ); ?></dt><dd class="font-semibold" data-ok="timing"></dd></div>
			<div class="flex justify-between px-4 py-3"><dt class="text-muted"><?php esc_html_e( 'ZIP code', 'northline' ); ?></dt><dd class="font-semibold" data-ok="zip"></dd></div>
		</dl>
		<a href="<?php echo esc_attr( nl_phone_href() ); ?>" class="btn btn-navy-outline mt-6 h-12 w-full text-[15px]"><?php echo nl_icon( 'phone', 'h-4 w-4' ); ?><?php echo nl_text( nl_field( 'form_ok_call' ) ); ?></a>
	</div>
</div>
