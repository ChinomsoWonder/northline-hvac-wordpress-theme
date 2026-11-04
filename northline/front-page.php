<?php
/**
 * Landing page.
 */
get_header();
foreach ( [ 'hero', 'trust-bar', 'offers', 'services', 'why', 'how', 'reviews', 'financing', 'service-area', 'faq', 'final-cta' ] as $nl_part ) {
	get_template_part( 'parts/home/' . $nl_part );
}
get_footer();
