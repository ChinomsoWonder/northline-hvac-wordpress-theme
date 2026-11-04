<?php
/**
 * ACF field groups and options pages (registered in PHP so editors can't change the structure).
 * Field names match the keys in inc/defaults.php.
 */

defined( 'ABSPATH' ) || exit;

function nl_f( string $type, string $name, string $label, array $extra = [], string $parent = '' ): array {
	return array_merge( [
		'key'   => 'field_nl_' . ( $parent ? $parent . '__' : '' ) . $name,
		'name'  => $name,
		'label' => $label,
		'type'  => $type,
	], $extra );
}

function nl_tab( string $label ): array {
	return [ 'key' => 'field_nl_tab_' . sanitize_key( $label ), 'label' => $label, 'name' => '', 'type' => 'tab', 'placement' => 'left' ];
}

function nl_rep( string $name, string $label, array $subs, array $extra = [] ): array {
	$sub_fields = [];
	foreach ( $subs as $s ) {
		$s['key']     = 'field_nl_' . $name . '__' . $s['name'];
		$sub_fields[] = $s;
	}
	return nl_f( 'repeater', $name, $label, array_merge( [ 'layout' => 'table', 'button_label' => 'Add row', 'sub_fields' => $sub_fields ], $extra ) );
}

function nl_img_f( string $name, string $label, array $extra = [] ): array {
	return nl_f( 'image', $name, $label, array_merge( [ 'return_format' => 'id', 'preview_size' => 'medium' ], $extra ) );
}

function nl_icon_f( string $name = 'icon', string $label = 'Icon', bool $allow_null = false ): array {
	return nl_f( 'select', $name, $label, [ 'choices' => nl_icon_choices(), 'allow_null' => $allow_null, 'ui' => 0 ] );
}

function nl_preset_f( string $name, string $label = 'Preselects service' ): array {
	return nl_f( 'select', $name, $label, [ 'choices' => [], 'allow_null' => 1, 'nl_preset' => 1, 'instructions' => 'Which quote-form service gets selected when this button is clicked.' ] );
}

const NL_HEADING_HELP = 'Wrap a word in *asterisks* to show it in italics.';

/** Service choices for preset selects, read straight from post meta (no get_field recursion). */
function nl_preset_choices(): array {
	$home = nl_home_id();
	$n    = $home ? (int) get_post_meta( $home, 'form_services', true ) : 0;
	$out  = [];
	for ( $i = 0; $i < $n; $i++ ) {
		$v = get_post_meta( $home, "form_services_{$i}_value", true );
		if ( $v ) {
			$out[ $v ] = get_post_meta( $home, "form_services_{$i}_label", true ) ?: $v;
		}
	}
	if ( ! $out ) {
		foreach ( nl_defaults()['form_services'] as $row ) {
			$out[ $row['value'] ] = $row['label'];
		}
	}
	return $out;
}

add_filter( 'acf/load_field/type=select', function ( $field ) {
	if ( ! empty( $field['nl_preset'] ) ) {
		$field['choices'] = nl_preset_choices();
	}
	return $field;
} );

function nl_home_fields(): array {
	$h = [ 'instructions' => NL_HEADING_HELP ];
	$t = fn( $name, $label, $x = [] ) => nl_f( 'text', $name, $label, $x );
	$a = fn( $name, $label, $x = [] ) => nl_f( 'textarea', $name, $label, array_merge( [ 'rows' => 3, 'new_lines' => '' ], $x ) );
	$phone_help = [ 'instructions' => '{phone} inserts the business phone number.' ];

	return [
		nl_tab( 'Hero' ),
		$t( 'hero_eyebrow', 'Eyebrow' ),
		$t( 'hero_heading', 'Heading', $h ),
		$a( 'hero_intro', 'Intro' ),
		nl_rep( 'hero_bullets', 'Bullets', [ $t( 'text', 'Text' ) ] ),
		$t( 'hero_cta', 'Call button', $phone_help ),
		$t( 'hero_phone_note', 'Note next to the call button' ),
		nl_img_f( 'hero_image', 'Background image' ),

		nl_tab( 'Quote form' ),
		$t( 'form_heading', 'Heading', $h ),
		$t( 'form_s1_name', 'Step 1 name' ),
		$t( 'form_s1_prompt', 'Step 1 question' ),
		nl_rep( 'form_services', 'Service options', [
			$t( 'label', 'Label' ),
			nl_icon_f(),
			$t( 'value', 'Key', [ 'instructions' => 'Short id, e.g. repair. Buttons on the page use it to preselect this option.' ] ),
		], [ 'min' => 1 ] ),
		$t( 'form_s2_name', 'Step 2 name' ),
		$t( 'form_s2_prompt', 'Step 2 question' ),
		nl_rep( 'form_timings', 'Timing options', [ $t( 'label', 'Label' ), $t( 'detail', 'Detail' ), $t( 'value', 'Key' ) ], [ 'min' => 1, 'max' => 3 ] ),
		$t( 'form_zip_label', 'ZIP label' ),
		$t( 'form_zip_ph', 'ZIP placeholder' ),
		$t( 'form_s3_name', 'Step 3 name' ),
		$t( 'form_s3_prompt', 'Step 3 question' ),
		$t( 'form_name_label', 'Name label' ),
		$t( 'form_name_ph', 'Name placeholder' ),
		$t( 'form_phone_label', 'Phone label' ),
		$t( 'form_phone_ph', 'Phone placeholder' ),
		$t( 'form_continue', 'Continue button' ),
		$t( 'form_submit', 'Submit button' ),
		$t( 'form_sending', 'Sending label' ),
		$a( 'form_consent', 'Consent text (step 3)' ),
		$t( 'form_footnote', 'Note under the form' ),
		$t( 'form_ok_heading', 'Success heading', [ 'instructions' => '{first_name} = the visitor\'s first name. ' . NL_HEADING_HELP ] ),
		$a( 'form_ok_text', 'Success text', [ 'instructions' => '{lead_phone} = the number the visitor entered.' ] ),
		$t( 'form_ok_call', 'Success call button', $phone_help ),

		nl_tab( 'Trust bar' ),
		nl_rep( 'trust_badges', 'Badges', [
			$t( 'value', 'Value', [ 'instructions' => 'Leave empty to show the icon instead.' ] ),
			nl_icon_f( 'icon', 'Icon', true ),
			$t( 'label', 'Label' ),
			$t( 'detail', 'Detail' ),
		] ),

		nl_tab( 'Offers' ),
		nl_f( 'true_false', 'offers_show', 'Show the offers section', [ 'ui' => 1, 'default_value' => 1 ] ),
		$t( 'offers_heading', 'Heading', $h ),
		$a( 'offers_intro', 'Intro' ),
		nl_f( 'date_time_picker', 'offers_end', 'Offer ends', [ 'display_format' => 'F j, Y g:i a', 'return_format' => 'Y-m-d H:i:s', 'instructions' => 'Drives the countdown and the "Offer ends" date.' ] ),
		$t( 'offer_label', 'Coupon label' ),
		$t( 'offer_price', 'Price' ),
		$t( 'offer_reg', 'Regular price (struck through)' ),
		$t( 'offer_title', 'Title' ),
		$a( 'offer_text', 'Text' ),
		nl_rep( 'offer_checklist', 'Checklist', [ $t( 'text', 'Item' ) ] ),
		$t( 'offer_note', 'Note under the checklist' ),
		$t( 'offer_ends_label', 'Deadline label', [ 'instructions' => '{date} = the end date, e.g. Nov 30.' ] ),
		$t( 'offer_cta', 'Button' ),
		nl_preset_f( 'offer_preset' ),
		$t( 'offer_fine', 'Fine print' ),
		nl_img_f( 'side_image', 'Side card image' ),
		$t( 'side_price', 'Side card price' ),
		$a( 'side_title', 'Side card title', [ 'rows' => 2, 'new_lines' => 'br' ] ),
		$a( 'side_text', 'Side card text' ),
		$t( 'side_cta', 'Side card button' ),
		nl_preset_f( 'side_preset' ),

		nl_tab( 'Services' ),
		$t( 'services_heading', 'Heading', $h ),
		$a( 'services_intro', 'Intro' ),
		$t( 'feat_badge', 'Featured: badge' ),
		$t( 'feat_title', 'Featured: title' ),
		$a( 'feat_text', 'Featured: text' ),
		nl_img_f( 'feat_image', 'Featured: image' ),
		$t( 'feat_cta', 'Featured: link label' ),
		nl_preset_f( 'feat_preset' ),
		nl_rep( 'services_items', 'Services', [ nl_icon_f(), $t( 'title', 'Title' ), nl_f( 'textarea', 'text', 'Text', [ 'rows' => 2 ] ), nl_preset_f( 'preset' ) ], [ 'layout' => 'block' ] ),
		$t( 'services_cta', 'Service card link label' ),
		nl_icon_f( 'plan_icon', 'Plan: icon' ),
		$t( 'plan_title', 'Plan: title' ),
		$a( 'plan_text', 'Plan: text' ),
		$t( 'plan_price', 'Plan: price' ),
		$t( 'plan_period', 'Plan: period' ),
		$t( 'plan_cta', 'Plan: button' ),
		nl_preset_f( 'plan_preset' ),

		nl_tab( 'Why us' ),
		$t( 'why_heading', 'Heading', $h ),
		$a( 'why_intro', 'Intro' ),
		nl_img_f( 'why_image', 'Photo' ),
		$t( 'why_caption_name', 'Caption: name' ),
		$t( 'why_caption_role', 'Caption: detail' ),
		nl_rep( 'why_items', 'Promises', [ nl_icon_f(), $t( 'title', 'Title' ), nl_f( 'textarea', 'text', 'Text', [ 'rows' => 2 ] ) ], [ 'layout' => 'block' ] ),
		nl_rep( 'why_stats', 'Stats', [ $t( 'value', 'Value' ), $t( 'label', 'Label' ) ], [ 'max' => 3 ] ),

		nl_tab( 'How it works' ),
		$t( 'how_heading', 'Heading', $h ),
		$a( 'how_intro', 'Intro' ),
		nl_rep( 'how_steps', 'Steps', [ nl_icon_f(), $t( 'meta', 'Label' ), $t( 'title', 'Title' ), nl_f( 'textarea', 'text', 'Text', [ 'rows' => 2 ] ) ], [ 'layout' => 'block' ] ),
		$t( 'how_cta', 'Quote button' ),
		$t( 'how_call', 'Call button', $phone_help ),

		nl_tab( 'Reviews' ),
		$t( 'reviews_heading', 'Heading', $h ),
		$a( 'reviews_intro', 'Intro' ),
		$t( 'reviews_badge', 'Badge on each review' ),
		nl_rep( 'reviews_items', 'Reviews', [
			$t( 'name', 'Name' ),
			$t( 'area', 'Neighborhood' ),
			$t( 'date', 'Date' ),
			nl_img_f( 'avatar', 'Photo' ),
			nl_f( 'textarea', 'quote', 'Review', [ 'rows' => 4 ] ),
		], [ 'layout' => 'block' ] ),

		nl_tab( 'Financing' ),
		$t( 'fin_eyebrow', 'Eyebrow' ),
		$t( 'fin_heading', 'Heading', $h ),
		$t( 'fin_sub', 'Subline' ),
		nl_rep( 'fin_perks', 'Perks', [ $t( 'text', 'Text' ) ] ),
		nl_img_f( 'fin_image', 'Image' ),
		$t( 'fin_cta', 'Button' ),
		nl_preset_f( 'fin_preset' ),
		$a( 'fin_note', 'Small print' ),

		nl_tab( 'Service area' ),
		$t( 'area_heading', 'Heading', $h ),
		$a( 'area_intro', 'Intro' ),
		nl_rep( 'area_items', 'Areas', [
			$t( 'name', 'Name' ),
			nl_f( 'number', 'x', 'Map X (0–600)', [ 'min' => 0, 'max' => 600 ] ),
			nl_f( 'number', 'y', 'Map Y (0–450)', [ 'min' => 0, 'max' => 450 ] ),
		] ),
		$a( 'area_footnote', 'Footnote' ),
		$t( 'area_call', 'Footnote link', $phone_help ),
		$t( 'map_label', 'Map description (screen readers)' ),
		$t( 'map_center', 'Map centre label' ),
		$t( 'map_badge_label', 'Map badge label' ),
		$t( 'map_badge_value', 'Map badge value' ),

		nl_tab( 'FAQ' ),
		$t( 'faq_heading', 'Heading', $h ),
		$a( 'faq_intro', 'Intro' ),
		$t( 'faq_call_label', 'Call card label' ),
		nl_rep( 'faq_items', 'Questions', [ $t( 'question', 'Question' ), nl_f( 'textarea', 'answer', 'Answer', [ 'rows' => 3 ] ) ], [ 'layout' => 'block' ] ),

		nl_tab( 'Final call to action' ),
		$t( 'final_heading', 'Heading', $h ),
		$a( 'final_intro', 'Intro' ),
		nl_img_f( 'final_image', 'Background image' ),
		$t( 'final_call', 'Call button', $phone_help ),
		$t( 'final_cta', 'Quote button' ),
		$t( 'seal_ring', 'Seal: ring text' ),
		$t( 'seal_big', 'Seal: big text' ),
		$t( 'seal_small', 'Seal: small text' ),
		$t( 'seal_label', 'Seal: description (screen readers)' ),
	];
}

function nl_settings_fields(): array {
	$t = fn( $name, $label, $x = [] ) => nl_f( 'text', $name, $label, $x );
	return [
		nl_tab( 'Business' ),
		$t( 'biz_name', 'Business name' ),
		$t( 'logo_word', 'Logo word' ),
		$t( 'logo_sub', 'Logo subline' ),
		nl_img_f( 'logo_image', 'Logo image (optional, replaces the drawn logo)' ),
		nl_img_f( 'logo_image_light', 'Logo image for dark backgrounds (optional)' ),
		$t( 'phone', 'Phone number', [ 'instructions' => 'As it should appear, e.g. (614) 555-0192. The call link is built from it.' ] ),
		$t( 'rating', 'Google rating' ),
		$t( 'review_count', 'Review count (short)' ),
		$t( 'review_count_exact', 'Review count (exact)' ),
		$t( 'address_street', 'Street address' ),
		$t( 'address_city', 'City' ),
		$t( 'address_region', 'State' ),
		$t( 'address_zip', 'ZIP' ),
		$t( 'license', 'Licence line' ),
		$t( 'hours', 'Office hours line' ),
		$t( 'emergency', 'Emergency line' ),
		$t( 'schema_hours', 'Opening hours for search engines', [ 'instructions' => 'e.g. Mo-Sa 07:00-19:00. Separate several with commas.' ] ),

		nl_tab( 'Header and footer' ),
		$t( 'util_left', 'Top bar text' ),
		$t( 'util_status', 'Top bar status' ),
		$t( 'header_cta', 'Header button' ),
		$t( 'mobile_call', 'Mobile bar: call' ),
		$t( 'mobile_quote', 'Mobile bar: quote' ),
		nl_f( 'textarea', 'footer_blurb', 'Footer text', [ 'rows' => 2 ] ),
		$t( 'copyright', 'Copyright', [ 'instructions' => '{year} = the current year.' ] ),
		$t( 'privacy_label', 'Privacy link label' ),
		nl_f( 'post_object', 'privacy_page', 'Privacy page', [ 'post_type' => [ 'page' ], 'return_format' => 'id', 'allow_null' => 1 ] ),

		nl_tab( 'Leads' ),
		$t( 'lead_emails', 'Send new leads to', [ 'instructions' => 'One or more emails, separated by commas. Empty = the site admin email.' ] ),
		nl_f( 'number', 'lead_retention', 'Delete leads after (months)', [ 'min' => 0, 'default_value' => 0, 'instructions' => '0 keeps leads forever.' ] ),
		nl_f( 'radio', 'lead_after', 'After a visitor submits', [ 'choices' => [ 'inline' => 'Show the success message in the form', 'thanks' => 'Go to the thank-you page' ], 'default_value' => 'inline' ] ),
		nl_f( 'post_object', 'lead_thanks_page', 'Thank-you page', [ 'post_type' => [ 'page' ], 'return_format' => 'id', 'allow_null' => 1 ] ),
	];
}

function nl_integration_fields(): array {
	$t = fn( $name, $label, $x = [] ) => nl_f( 'text', $name, $label, $x );
	return [
		nl_tab( 'Tracking' ),
		$t( 'ga4_id', 'GA4 measurement ID', [ 'placeholder' => 'G-XXXXXXXXXX' ] ),
		$t( 'ads_id', 'Google Ads conversion ID', [ 'placeholder' => 'AW-123456789' ] ),
		$t( 'ads_label', 'Google Ads conversion label', [ 'instructions' => 'Fires when a quote request is sent.' ] ),
		$t( 'pixel_id', 'Meta Pixel ID' ),
		nl_tab( 'Spam protection' ),
		$t( 'turnstile_site', 'Cloudflare Turnstile site key', [ 'instructions' => 'Optional. Leave both empty to rely on the built-in honeypot and rate limit.' ] ),
		nl_f( 'password', 'turnstile_secret', 'Cloudflare Turnstile secret key' ),
	];
}

function nl_register_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$home   = nl_home_id();
	$thanks = (int) get_option( 'nl_thanks_page_id', 0 );

	acf_add_local_field_group( [
		'key'            => 'group_nl_home',
		'title'          => 'Landing page',
		'fields'         => nl_home_fields(),
		'location'       => [ [ [ 'param' => 'page', 'operator' => '==', 'value' => (string) $home ] ] ],
		'hide_on_screen' => [ 'the_content', 'excerpt', 'discussion', 'comments', 'featured_image', 'author', 'format', 'categories', 'tags', 'send-trackbacks' ],
		'style'          => 'seamless',
	] );

	acf_add_local_field_group( [
		'key'      => 'group_nl_thanks',
		'title'    => 'Thank-you page',
		'fields'   => [
			nl_f( 'text', 'ty_heading', 'Heading', [ 'instructions' => NL_HEADING_HELP ] ),
			nl_f( 'textarea', 'ty_text', 'Text', [ 'rows' => 3 ] ),
			nl_f( 'text', 'ty_cta', 'Button label' ),
		],
		'location' => [ [ [ 'param' => 'page', 'operator' => '==', 'value' => (string) $thanks ] ] ],
		'hide_on_screen' => [ 'the_content', 'excerpt', 'discussion', 'comments', 'featured_image' ],
	] );

	acf_add_local_field_group( [
		'key'      => 'group_nl_settings',
		'title'    => 'Theme settings',
		'fields'   => nl_settings_fields(),
		'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'nl-settings' ] ] ],
	] );

	acf_add_local_field_group( [
		'key'      => 'group_nl_integrations',
		'title'    => 'Integrations',
		'fields'   => nl_integration_fields(),
		'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'nl-integrations' ] ] ],
	] );
}
add_action( 'acf/include_fields', 'nl_register_fields' );

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( [
		'page_title' => 'Theme settings',
		'menu_title' => 'Theme settings',
		'menu_slug'  => 'nl-settings',
		'capability' => 'nl_edit_settings',
		'icon_url'   => 'dashicons-admin-generic',
		'position'   => 59,
		'redirect'   => false,
	] );
	acf_add_options_sub_page( [
		'page_title'  => 'Integrations',
		'menu_title'  => 'Integrations',
		'menu_slug'   => 'nl-integrations',
		'parent_slug' => 'nl-settings',
		'capability'  => 'manage_options',
	] );
} );

// Once the settings page is saved, settings come from the database instead of the demo fallbacks.
add_action( 'acf/save_post', function ( $post_id ) {
	if ( 'options' === $post_id ) {
		update_option( 'nl_settings_imported', 1 );
	} elseif ( nl_is_fixed_page( $post_id ) ) {
		update_post_meta( (int) $post_id, '_nl_imported', 1 );
	}
}, 20 );

add_action( 'admin_notices', function () {
	if ( ! nl_acf() && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-warning"><p><strong>Northline:</strong> ACF Pro is required to edit the landing page. The site shows the demo content until it is active. See <a href="' . esc_url( admin_url( 'themes.php?page=nl-setup' ) ) . '">Northline Setup</a>.</p></div>';
	}
} );
