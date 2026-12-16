<?php
/**
 * Demo content: the original static site's copy. Used as fallbacks and by the demo import.
 * Image values are demo file names (theme /demo folder); the import swaps them for attachment IDs.
 */

defined( 'ABSPATH' ) || exit;

function nl_demo_alts(): array {
	return [
		'hero-technician-furnace.jpg' => 'Northline technician inspecting the burner of a gas furnace in a Columbus basement',
		'lead-technician.jpg'         => "Jake, a Northline lead technician, smiling in a customer's entryway",
		'warm-living-room.jpg'        => 'A warm, softly lit living room on a winter evening',
		'high-efficiency-furnace.jpg' => 'A newly installed high-efficiency furnace',
		'thermostat.jpg'              => 'Technician adjusting a home thermostat',
		'review-sarah.jpg'            => 'Sarah M.',
		'review-marcus.jpg'           => 'Marcus T.',
		'review-linda.jpg'            => 'Linda K.',
	];
}

function nl_default_settings(): array {
	return [
		'biz_name'           => 'Northline Heating & Air',
		'logo_word'          => 'Northline',
		'logo_sub'           => 'Heating & Air',
		'logo_image'         => '',
		'logo_image_light'   => '',
		'phone'              => '(614) 555-0192',
		'rating'             => '4.9',
		'review_count'       => '1,200+',
		'review_count_exact' => '1,284',
		'address_street'     => '1450 W. Fifth Ave, Suite 200',
		'address_city'       => 'Columbus',
		'address_region'     => 'OH',
		'address_zip'        => '43212',
		'license'            => 'Ohio HVAC Lic. #HV.00000',
		'hours'              => 'Office: Mon to Sat, 7am to 7pm',
		'emergency'          => 'Emergency service: 24/7, 365 days',
		'schema_hours'       => "Mo-Sa 07:00-19:00",
		'util_left'          => '24/7 Emergency Service in Columbus',
		'util_status'        => 'Technicians available now',
		'header_cta'         => 'Call Now',
		'mobile_call'        => 'Call now',
		'mobile_quote'       => 'Free quote',
		'footer_blurb'       => 'Family-owned heating and cooling for Columbus homes since 2004.',
		'copyright'          => '© {year} Northline Heating & Air LLC. All rights reserved.',
		'privacy_label'      => 'Privacy policy',
		'privacy_page'       => '',
		'lead_emails'        => '',
		'lead_retention'     => 0,
		'lead_after'         => 'inline',
		'lead_thanks_page'   => '',
		'turnstile_site'     => '',
		'turnstile_secret'   => '',
		'ga4_id'             => '',
		'pixel_id'           => '',
		'ads_id'             => '',
		'ads_label'          => '',
	];
}

function nl_defaults(): array {
	static $d = null;
	if ( null !== $d ) {
		return $d;
	}
	$d = [
		// Hero.
		'hero_eyebrow'      => "Columbus' trusted heating experts since 2004",
		'hero_heading'      => 'Stay warm this winter. *Guaranteed.*',
		'hero_intro'        => 'Furnace out? A NATE-certified Northline technician can be at your door today, with a flat, upfront price before any work begins. No surprises on the invoice, ever.',
		'hero_bullets'      => [ [ 'text' => 'Same-day service' ], [ 'text' => 'No overtime charges' ], [ 'text' => '100% satisfaction guarantee' ] ],
		'hero_cta'          => 'Call {phone}',
		'hero_phone_note'   => 'Answered by a local dispatcher, not a call center. Average pickup: 9 seconds.',
		'hero_image'        => 'hero-technician-furnace.jpg',

		// Quote form.
		'form_heading'      => 'Get your free quote in *60 seconds*',
		'form_s1_name'      => 'Your service',
		'form_s1_prompt'    => 'What can we help with?',
		'form_s2_name'      => 'Timing and location',
		'form_s2_prompt'    => 'When do you need us?',
		'form_s3_name'      => 'Contact details',
		'form_s3_prompt'    => 'Where should we send your quote?',
		'form_services'     => [
			[ 'value' => 'repair', 'label' => 'Furnace Repair', 'icon' => 'flame' ],
			[ 'value' => 'install', 'label' => 'New Furnace / AC', 'icon' => 'furnace' ],
			[ 'value' => 'tuneup', 'label' => 'Tune-Up', 'icon' => 'gauge' ],
			[ 'value' => 'heatpump', 'label' => 'Heat Pump', 'icon' => 'heatpump' ],
			[ 'value' => 'other', 'label' => 'Something else', 'icon' => 'question' ],
		],
		'form_timings'      => [
			[ 'value' => 'today', 'label' => 'Today', 'detail' => 'No heat or urgent' ],
			[ 'value' => 'week', 'label' => 'This week', 'detail' => 'Something feels off' ],
			[ 'value' => 'planning', 'label' => 'Planning', 'detail' => 'Comparing options' ],
		],
		'form_zip_label'    => 'ZIP code',
		'form_zip_ph'       => '43215',
		'form_name_label'   => 'Full name',
		'form_name_ph'      => 'Sarah Miller',
		'form_phone_label'  => 'Mobile phone',
		'form_phone_ph'     => '(614) 555-0100',
		'form_continue'     => 'Continue',
		'form_submit'       => 'Get my free quote',
		'form_sending'      => 'Sending your request',
		'form_consent'      => 'By submitting, you agree to be contacted by Northline about this request. Message and data rates may apply.',
		'form_footnote'     => 'No spam. We respond in under 10 minutes.',
		'form_ok_heading'   => "You're all set, *{first_name}.*",
		'form_ok_text'      => 'A Northline comfort advisor will call {lead_phone} within 10 minutes with your price and arrival window.',
		'form_ok_call'      => 'Need heat sooner? Call {phone}',

		// Trust bar.
		'trust_badges'      => [
			[ 'value' => '4.9', 'icon' => '', 'label' => 'Google rating', 'detail' => '1,200+ reviews' ],
			[ 'value' => 'A+', 'icon' => '', 'label' => 'BBB accredited', 'detail' => 'Since 2006' ],
			[ 'value' => 'NATE', 'icon' => '', 'label' => 'Certified technicians', 'detail' => 'Every tech, every truck' ],
			[ 'value' => '', 'icon' => 'shield', 'label' => 'Licensed & insured', 'detail' => 'Bonded in Ohio' ],
			[ 'value' => '20+', 'icon' => '', 'label' => 'Years in Columbus', 'detail' => 'Family-owned since 2004' ],
		],

		// Offers.
		'offers_show'       => true,
		'offers_heading'    => "Winter's coming. *Save* before it does.",
		'offers_intro'      => "Book by February 28 to lock in this season's pricing. Limited to the first 400 Columbus homes.",
		'offers_end'        => '2027-02-28 23:59:59',
		'offer_label'       => 'Winter tune-up special',
		'offer_price'       => '$89',
		'offer_reg'         => 'reg. $159',
		'offer_title'       => 'Furnace Tune-Up',
		'offer_text'        => 'A 21-point precision inspection that catches small problems before they turn into a no-heat call in January.',
		'offer_checklist'   => array_map( fn( $t ) => [ 'text' => $t ], [
			'Inspect heat exchanger for cracks',
			'Test carbon monoxide levels',
			'Clean and test flame sensor',
			'Check gas pressure and burners',
			'Test ignitor and safety controls',
			'Calibrate your thermostat',
			'Lubricate blower motor',
			'Measure temperature rise',
			'Tighten electrical connections',
			'Inspect flue and venting',
			'Flush condensate line',
			'Replace standard 1-inch filter',
		] ),
		'offer_note'        => 'Plus 9 more safety and efficiency checks.',
		'offer_ends_label'  => 'Offer ends {date}',
		'offer_cta'         => 'Claim this offer',
		'offer_preset'      => 'tuneup',
		'offer_fine'        => 'One per household. Columbus metro only.',
		'side_image'        => 'thermostat.jpg',
		'side_price'        => '$0',
		'side_title'        => "Diagnostic with\nany repair",
		'side_text'         => 'Approve the repair and your $99 diagnostic visit is on us. Honest answers, zero pressure.',
		'side_cta'          => 'Book a diagnostic',
		'side_preset'       => 'repair',

		// Services.
		'services_heading'  => 'Comfort, handled. *Every* season.',
		'services_intro'    => 'One trusted team for every system in your home, from a 2am furnace failure to a planned heat pump upgrade.',
		'feat_badge'        => 'Most requested this week',
		'feat_title'        => 'Furnace Repair',
		'feat_text'         => 'Same-day diagnosis on every make and model, with a flat price agreed before we pick up a tool.',
		'feat_image'        => 'high-efficiency-furnace.jpg',
		'feat_cta'          => 'Book a same-day repair',
		'feat_preset'       => 'repair',
		'services_items'    => [
			[ 'icon' => 'furnace', 'title' => 'Furnace Installation', 'text' => 'High-efficiency 96% AFUE systems, sized to your home and installed in a single day.', 'preset' => 'install' ],
			[ 'icon' => 'heatpump', 'title' => 'Heat Pumps', 'text' => 'All-electric comfort year round, eligible for up to $2,000 in federal tax credits.', 'preset' => 'heatpump' ],
			[ 'icon' => 'snowflake', 'title' => 'AC Repair', 'text' => 'Fast fixes for warm air, short cycling, and frozen coils, so July stays bearable.', 'preset' => 'other' ],
			[ 'icon' => 'air', 'title' => 'Indoor Air Quality', 'text' => 'Whole-home filtration, humidifiers, and UV purification for dry Ohio winters.', 'preset' => 'other' ],
		],
		'services_cta'      => 'Get a quote',
		'plan_icon'         => 'calendar',
		'plan_title'        => 'Maintenance Plans',
		'plan_text'         => 'The Northline Comfort Club: two precision tune-ups a year, priority scheduling, and 15% off every repair.',
		'plan_price'        => '$14.99',
		'plan_period'       => '/month',
		'plan_cta'          => 'Join the Comfort Club',
		'plan_preset'       => 'tuneup',

		// Why.
		'why_heading'       => 'Honest work, done right the *first* time.',
		'why_intro'         => "We've built Northline on a simple idea: treat every home like it belongs to our own family. That means real promises, written down, and kept.",
		'why_image'         => 'lead-technician.jpg',
		'why_caption_name'  => 'Jake W., Lead Technician',
		'why_caption_role'  => '14 years at Northline, NATE-certified',
		'why_items'         => [
			[ 'icon' => 'tag', 'title' => 'Upfront flat-rate pricing', 'text' => 'You approve one fixed price before work begins. It never changes, even if the job runs long.' ],
			[ 'icon' => 'clock', 'title' => "Arrive on time or you don't pay", 'text' => "A 2-hour window, a text when we're 30 minutes out. If we're late, the service call is free." ],
			[ 'icon' => 'userCheck', 'title' => 'Background-checked technicians', 'text' => 'Drug-tested, background-checked, and NATE-certified. Never subcontracted, ever.' ],
			[ 'icon' => 'award', 'title' => '2-year labor warranty', 'text' => 'If a repair we made fails within 24 months, we come back and fix it at no charge.' ],
		],
		'why_stats'         => [
			[ 'value' => '18,000+', 'label' => 'Homes served in Central Ohio' ],
			[ 'value' => '20 yrs', 'label' => 'Family-owned in Columbus' ],
			[ 'value' => '60 min', 'label' => 'Average emergency response' ],
		],

		// How it works.
		'how_heading'       => 'Warm again in *three* simple steps.',
		'how_intro'         => "No phone trees, no vague arrival windows, no surprise invoices. Here's exactly what happens after you reach out.",
		'how_steps'         => [
			[ 'icon' => 'clipboard', 'meta' => 'Takes 60 seconds', 'title' => 'Request a quote', 'text' => 'Call us or use the 60-second form. A real Columbus dispatcher confirms your arrival window in minutes, not hours.' ],
			[ 'icon' => 'truck', 'meta' => 'Most calls before 2pm', 'title' => 'We arrive same day', 'text' => 'Your technician shows up on time, finds the real problem, and gives you a flat price before touching a thing.' ],
			[ 'icon' => 'home', 'meta' => '100% guaranteed', 'title' => 'Enjoy a warm home', 'text' => 'We fix it right, clean up after ourselves, and back every repair with a 2-year labor warranty.' ],
		],
		'how_cta'           => 'Start with step one',
		'how_call'          => 'Or call {phone}',

		// Reviews.
		'reviews_heading'   => 'Columbus homeowners trust *Northline.*',
		'reviews_intro'     => 'Real words from real neighbors, unedited and pulled straight from Google.',
		'reviews_badge'     => 'Verified Google review',
		'reviews_items'     => [
			[ 'name' => 'Sarah M.', 'area' => 'Dublin', 'date' => 'January 2026', 'avatar' => 'review-sarah.jpg', 'quote' => 'Our furnace quit at 9pm on the coldest night in January. Northline had someone at our door by 10:15, and the heat was back on before midnight. The price was exactly what they quoted on the phone.' ],
			[ 'name' => 'Marcus T.', 'area' => 'Westerville', 'date' => 'December 2025', 'avatar' => 'review-marcus.jpg', 'quote' => "Two companies told us we needed a whole new system. Jake found a cracked flame sensor, replaced it for $185, and showed me the old part. That's how you earn a customer for life." ],
			[ 'name' => 'Linda K.', 'area' => 'Upper Arlington', 'date' => 'November 2025', 'avatar' => 'review-linda.jpg', 'quote' => 'Kind, punctual, and tidy from the first call to the final walkthrough. They laid floor covers, explained every option without pressure, and our new furnace is whisper quiet.' ],
		],

		// Financing.
		'fin_eyebrow'       => 'Flexible financing',
		'fin_heading'       => 'Furnace replacement from *$89*/month',
		'fin_sub'           => '0% APR for 18 months, approval in minutes.',
		'fin_perks'         => [ [ 'text' => 'Soft credit check only' ], [ 'text' => 'No prepayment penalty' ], [ 'text' => 'Terms up to 120 months' ] ],
		'fin_image'         => 'high-efficiency-furnace.jpg',
		'fin_cta'           => 'Check my rate',
		'fin_preset'        => 'install',
		'fin_note'          => "Checking won't affect your credit score. Subject to credit approval.",

		// Service area.
		'area_heading'      => 'Trucks stationed across *Central Ohio.*',
		'area_intro'        => "Our technicians start their day in your part of town, so help is usually less than 30 minutes away. Inside I-270 or just beyond it, we've got you covered.",
		'area_items'        => [
			[ 'name' => 'Dublin', 'x' => 176, 'y' => 128 ],
			[ 'name' => 'Worthington', 'x' => 302, 'y' => 102 ],
			[ 'name' => 'Westerville', 'x' => 412, 'y' => 80 ],
			[ 'name' => 'Gahanna', 'x' => 438, 'y' => 184 ],
			[ 'name' => 'Reynoldsburg', 'x' => 464, 'y' => 268 ],
			[ 'name' => 'Grove City', 'x' => 234, 'y' => 356 ],
			[ 'name' => 'Hilliard', 'x' => 128, 'y' => 216 ],
			[ 'name' => 'Upper Arlington', 'x' => 226, 'y' => 172 ],
		],
		'area_footnote'     => "Don't see your town? We serve 40+ communities within 30 miles of downtown.",
		'area_call'         => 'Call {phone}',
		'map_label'         => "Map of Northline's service area across the Columbus metro",
		'map_center'        => 'Downtown Columbus',
		'map_badge_label'   => 'Average arrival this week',
		'map_badge_value'   => '47 minutes',

		// FAQ.
		'faq_heading'       => 'Straight answers, *no* fine print.',
		'faq_intro'         => 'The questions Columbus homeowners ask us most. Something else on your mind? A real person picks up.',
		'faq_call_label'    => 'Talk to a dispatcher, 24/7',
		'faq_items'         => [
			[ 'question' => 'How much does a furnace repair cost in Columbus?', 'answer' => 'Most repairs fall between $150 and $650. Your technician diagnoses the problem first, then gives you a flat, written price. You approve it before any work starts, and the $99 diagnostic is free when you go ahead with the repair.' ],
			[ 'question' => 'Can you really come out the same day?', 'answer' => 'Yes. Calls received before 2pm are typically serviced the same day, and emergency technicians are on call 24/7 across the Columbus metro. During cold snaps we prioritize homes with no heat, seniors, and families with infants.' ],
			[ 'question' => 'Do you offer financing on new systems?', 'answer' => "Qualified homeowners get 0% APR for 18 months, with payments from $89/month. The application takes about two minutes, and checking your rate won't affect your credit score." ],
			[ 'question' => 'What warranty comes with your work?', 'answer' => 'Every repair carries our 2-year labor warranty. New installations include 10 years of parts and labor coverage when registered, plus our 100% satisfaction guarantee.' ],
			[ 'question' => 'Do you charge extra for nights, weekends, or holidays?', 'answer' => 'Never. Our price at 2am on Christmas morning is the same as 2pm on a Tuesday. No overtime, no trip charges, no surprises on the invoice.' ],
			[ 'question' => 'Which furnace and AC brands do you service?', 'answer' => "Every major brand, including Carrier, Trane, Lennox, Rheem, Goodman, American Standard, York, and Bryant. We're also a factory-authorized dealer for Carrier and Lennox." ],
		],

		// Final CTA.
		'final_heading'     => "Don't wait for the *cold.* Book your service today.",
		'final_intro'       => "Same-day openings fill fast once the temperature drops below freezing. Lock in your spot now and we'll take it from there.",
		'final_image'       => 'warm-living-room.jpg',
		'final_call'        => 'Call {phone}',
		'final_cta'         => 'Get my free quote',
		'seal_ring'         => 'SATISFACTION GUARANTEED • NORTHLINE HEATING & AIR • COLUMBUS •',
		'seal_big'          => '100%',
		'seal_small'        => 'Guaranteed',
		'seal_label'        => 'satisfaction guaranteed',

		// Thank-you page.
		'ty_heading'        => "Thanks. *We're on it.*",
		'ty_text'           => 'A Northline comfort advisor will call you within 10 minutes with your price and arrival window.',
		'ty_cta'            => 'Back to the home page',
	];
	return $d;
}
