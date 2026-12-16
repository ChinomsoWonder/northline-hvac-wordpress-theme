<?php
$areas = nl_rows( 'area_items' );
?>
<section class="bg-white pb-20 lg:pb-28" aria-labelledby="area-title">
	<div class="container-x grid items-center gap-12 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)] lg:gap-16" data-area>
		<div>
			<h2 id="area-title" class="h-section"><?php echo nl_rich( nl_field( 'area_heading' ) ); ?></h2>
			<p class="mt-5 max-w-[460px] text-[16.5px] leading-relaxed text-muted"><?php echo nl_text( nl_field( 'area_intro' ) ); ?></p>
			<ul class="mt-8 flex flex-wrap gap-2.5" aria-label="<?php esc_attr_e( 'Neighborhoods we serve', 'northline' ); ?>">
				<?php foreach ( $areas as $a ) : ?>
				<li><button type="button" data-area-chip="<?php echo esc_attr( $a['name'] ); ?>" aria-pressed="false" class="inline-flex items-center gap-1.5 rounded-full border px-4 py-2 text-[14px] font-medium focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ember border-line bg-cream text-navy-900" style="transition:background-color 150ms ease-out, border-color 150ms ease-out, color 150ms ease-out"><?php echo nl_icon( 'pin', 'h-3.5 w-3.5 text-muted' ); ?><?php echo esc_html( $a['name'] ); ?></button></li>
				<?php endforeach; ?>
			</ul>
			<p class="mt-7 text-[14px] text-muted"><?php echo nl_text( nl_field( 'area_footnote' ) ); ?> <a href="<?php echo esc_attr( nl_phone_href() ); ?>" class="rounded-sm font-semibold text-navy-900 underline decoration-ember decoration-2 underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-900 focus-visible:ring-offset-4"><?php echo nl_text( nl_field( 'area_call' ) ); ?></a></p>
		</div>

		<div class="relative overflow-hidden rounded-[24px] border border-line bg-cream-deep shadow-card">
			<svg viewBox="0 0 600 450" class="block h-auto w-full" role="img" aria-label="<?php echo esc_attr( nl_field( 'map_label' ) ); ?>">
				<defs><pattern id="map-streets" width="26" height="26" patternUnits="userSpaceOnUse"><path d="M26 0H0V26" fill="none" stroke="#E6DFD3" stroke-width="1"></path></pattern></defs>
				<rect width="600" height="450" fill="url(#map-streets)"></rect>
				<ellipse cx="300" cy="226" rx="262" ry="200" fill="#0B1B33" fill-opacity="0.035"></ellipse>
				<path d="M92 0C150 92 214 128 250 200S286 330 262 450" fill="none" stroke="#C9D5E4" stroke-width="8" stroke-linecap="round"></path>
				<path d="M318 0C312 72 302 130 262 206" fill="none" stroke="#C9D5E4" stroke-width="4.5" stroke-linecap="round"></path>
				<path d="M520 0C500 80 470 140 452 210" fill="none" stroke="#C9D5E4" stroke-width="3.5" stroke-linecap="round"></path>
				<path d="M0 252 600 212" stroke="#fff" stroke-width="7"></path>
				<path d="M112 450 486 0" stroke="#fff" stroke-width="7"></path>
				<path d="M300 0v450" stroke="#fff" stroke-width="4"></path>
				<ellipse cx="300" cy="226" rx="214" ry="164" fill="none" stroke="#fff" stroke-width="9"></ellipse>
				<ellipse cx="300" cy="226" rx="214" ry="164" fill="none" stroke="#0B1B33" stroke-opacity="0.2" stroke-width="1.5"></ellipse>
				<g font-family="Hanken Grotesk, sans-serif" font-size="10.5" font-weight="600" fill="#586377">
					<rect x="497" y="296" width="36" height="17" rx="4" fill="#fff" stroke="#D3D6DC"></rect><text x="515" y="308" text-anchor="middle">I-270</text>
					<rect x="22" y="236" width="30" height="17" rx="4" fill="#fff" stroke="#D3D6DC"></rect><text x="37" y="248" text-anchor="middle">I-70</text>
					<rect x="152" y="396" width="30" height="17" rx="4" fill="#fff" stroke="#D3D6DC"></rect><text x="167" y="408" text-anchor="middle">I-71</text>
				</g>
				<g>
					<circle cx="292" cy="228" r="18" fill="#0B1B33" fill-opacity="0.08"></circle>
					<circle cx="292" cy="228" r="7" fill="#0B1B33"></circle>
					<text x="306" y="248" font-family="Hanken Grotesk, sans-serif" font-size="12" font-weight="700" fill="#0B1B33" stroke="#F2EDE4" stroke-width="4" style="paint-order:stroke"><?php echo esc_html( nl_field( 'map_center' ) ); ?></text>
				</g>
				<?php
				foreach ( $areas as $a ) :
					$x = (float) $a['x'];
					$y = (float) $a['y'];
					?>
				<g data-area-pin="<?php echo esc_attr( $a['name'] ); ?>" class="cursor-default">
					<circle cx="<?php echo $x; ?>" cy="<?php echo $y; ?>" r="18" fill="#F26B1D" fill-opacity="0.16" data-halo style="display:none"></circle>
					<circle cx="<?php echo $x; ?>" cy="<?php echo $y; ?>" r="5.5" fill="#fff" stroke="#0B1B33" stroke-width="1.6" style="transition:r 160ms ease-out, fill 160ms ease-out" data-dot></circle>
					<text x="<?php echo $x + 12; ?>" y="<?php echo $y + 4; ?>" font-family="Hanken Grotesk, sans-serif" font-size="12" font-weight="500" fill="#38445A" stroke="#F2EDE4" stroke-width="4" style="paint-order:stroke" data-label><?php echo esc_html( $a['name'] ); ?></text>
				</g>
				<?php endforeach; ?>
			</svg>
			<div class="absolute left-4 top-4 rounded-2xl bg-white/95 px-4 py-3 shadow-soft backdrop-blur sm:left-5 sm:top-5">
				<p class="text-[11.5px] text-muted"><?php echo nl_text( nl_field( 'map_badge_label' ) ); ?></p>
				<p class="font-display text-[24px] leading-tight tracking-[-0.02em]" style="font-weight:420"><?php echo nl_text( nl_field( 'map_badge_value' ) ); ?></p>
			</div>
		</div>
	</div>
</section>
