<?php
/**
 * Leads: storage (private CPT), REST submit endpoint, email alert, admin list, CSV export, retention.
 */

defined( 'ABSPATH' ) || exit;

const NL_LEAD_STATUSES = [ 'new' => 'New', 'contacted' => 'Contacted', 'won' => 'Won', 'lost' => 'Lost' ];
const NL_ATTR_KEYS     = [ 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'landing', 'referrer' ];

add_action( 'init', function () {
	register_post_type( 'nl_lead', [
		'labels'          => [
			'name'          => 'Leads',
			'singular_name' => 'Lead',
			'all_items'     => 'All leads',
			'edit_item'     => 'Lead',
			'search_items'  => 'Search leads',
			'not_found'     => 'No leads yet.',
			'menu_name'     => 'Leads',
		],
		'public'          => false,
		'show_ui'         => true,
		'show_in_rest'    => false,
		'menu_position'   => 3,
		'menu_icon'       => 'dashicons-phone',
		'supports'        => false,
		'capability_type' => [ 'nl_lead', 'nl_leads' ],
		'map_meta_cap'    => true,
		'capabilities'    => [ 'create_posts' => 'do_not_allow' ],
	] );
} );

/* ---------- Submit endpoint ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'northline/v1', '/quote', [
		'methods'             => 'POST',
		'callback'            => 'nl_handle_quote',
		'permission_callback' => '__return_true',
	] );
} );

function nl_handle_quote( WP_REST_Request $req ) {
	nocache_headers();
	$p = $req->get_json_params() ?: $req->get_body_params();

	// Bots: honeypot filled or too fast. Pretend success so they don't retry.
	if ( ! empty( $p['website'] ) || (int) ( $p['elapsed'] ?? 0 ) < 3000 ) {
		return new WP_REST_Response( [ 'ok' => true ], 200 );
	}

	$spam = nl_spam_check( (string) ( $p['turnstile'] ?? '' ) );
	if ( true !== $spam ) {
		return new WP_REST_Response( [ 'ok' => false, 'error' => $spam ], 'captcha' === $spam ? 400 : 429 );
	}

	$lead = [
		'service' => sanitize_key( $p['service'] ?? '' ),
		'timing'  => sanitize_key( $p['timing'] ?? '' ),
		'zip'     => preg_replace( '/\D/', '', (string) ( $p['zip'] ?? '' ) ),
		'name'    => sanitize_text_field( (string) ( $p['name'] ?? '' ) ),
		'phone'   => sanitize_text_field( (string) ( $p['phone'] ?? '' ) ),
	];
	$services = nl_service_labels();
	$timings  = nl_timing_labels();
	$errors   = [];
	if ( ! isset( $services[ $lead['service'] ] ) ) {
		$errors['service'] = true;
	}
	if ( ! isset( $timings[ $lead['timing'] ] ) ) {
		$errors['timing'] = true;
	}
	if ( ! preg_match( '/^\d{5}$/', $lead['zip'] ) ) {
		$errors['zip'] = true;
	}
	if ( mb_strlen( trim( $lead['name'] ) ) < 2 ) {
		$errors['name'] = true;
	}
	if ( 10 !== strlen( preg_replace( '/\D/', '', $lead['phone'] ) ) ) {
		$errors['phone'] = true;
	}
	if ( $errors ) {
		return new WP_REST_Response( [ 'ok' => false, 'error' => 'invalid', 'fields' => array_keys( $errors ) ], 400 );
	}

	$attr = is_array( $p['attribution'] ?? null ) ? $p['attribution'] : [];
	foreach ( NL_ATTR_KEYS as $k ) {
		$lead[ $k ] = isset( $attr[ $k ] ) ? mb_substr( sanitize_text_field( (string) $attr[ $k ] ), 0, 500 ) : '';
	}
	$lead['source']        = sanitize_key( $p['source'] ?? '' );
	$lead['service_label'] = $services[ $lead['service'] ];
	$lead['timing_label']  = $timings[ $lead['timing'] ];

	$id = wp_insert_post( [
		'post_type'   => 'nl_lead',
		'post_status' => 'publish',
		'post_title'  => $lead['name'] . ' – ' . $lead['service_label'],
	], true );
	if ( is_wp_error( $id ) ) {
		return new WP_REST_Response( [ 'ok' => false, 'error' => 'server' ], 500 );
	}
	foreach ( $lead as $k => $v ) {
		update_post_meta( $id, "_nl_$k", $v );
	}
	update_post_meta( $id, '_nl_status', 'new' );

	nl_send_lead_email( $id, $lead );

	return new WP_REST_Response( [ 'ok' => true ], 200 );
}

function nl_lead_recipients(): array {
	$raw  = (string) nl_opt( 'lead_emails' );
	$list = array_filter( array_map( 'sanitize_email', array_map( 'trim', explode( ',', $raw ) ) ), 'is_email' );
	return $list ?: [ get_option( 'admin_email' ) ];
}

function nl_send_lead_email( int $id, array $lead ): bool {
	$subject = sprintf( 'New quote request: %s, %s, %s', $lead['service_label'], $lead['timing_label'], $lead['zip'] );
	$rows    = [
		'Name'    => $lead['name'],
		'Phone'   => $lead['phone'],
		'Service' => $lead['service_label'],
		'Timing'  => $lead['timing_label'],
		'ZIP'     => $lead['zip'],
	];
	foreach ( NL_ATTR_KEYS as $k ) {
		if ( ! empty( $lead[ $k ] ) ) {
			$rows[ $k ] = $lead[ $k ];
		}
	}
	if ( $lead['source'] ) {
		$rows['Button clicked'] = $lead['source'];
	}
	$body = "A new quote request came in from the website.\n\n";
	foreach ( $rows as $k => $v ) {
		$body .= str_pad( $k . ':', 16 ) . $v . "\n";
	}
	$body .= "\nCall them: " . nl_phone_href( $lead['phone'] ) . "\nOpen the lead: " . admin_url( 'post.php?post=' . $id . '&action=edit' ) . "\n";
	return wp_mail( nl_lead_recipients(), $subject, $body );
}

/* ---------- Admin: list columns, detail box, status ---------- */

add_filter( 'manage_nl_lead_posts_columns', function () {
	return [
		'cb'      => '<input type="checkbox">',
		'title'   => 'Name',
		'phone'   => 'Phone',
		'service' => 'Service',
		'timing'  => 'Timing',
		'zip'     => 'ZIP',
		'source'  => 'Source',
		'status'  => 'Status',
		'date'    => 'Received',
	];
} );

add_action( 'manage_nl_lead_posts_custom_column', function ( $col, $id ) {
	$m = fn( $k ) => (string) get_post_meta( $id, "_nl_$k", true );
	switch ( $col ) {
		case 'phone':
			echo '<a href="' . esc_attr( nl_phone_href( $m( 'phone' ) ) ) . '">' . esc_html( $m( 'phone' ) ) . '</a>';
			break;
		case 'service':
			echo esc_html( $m( 'service_label' ) );
			break;
		case 'timing':
			echo esc_html( $m( 'timing_label' ) );
			break;
		case 'zip':
			echo esc_html( $m( 'zip' ) );
			break;
		case 'source':
			$src = $m( 'gclid' ) ? 'Google Ads' : ( $m( 'fbclid' ) ? 'Meta' : trim( $m( 'utm_source' ) . ' / ' . $m( 'utm_medium' ), ' /' ) );
			echo esc_html( $src ?: ( $m( 'referrer' ) ? wp_parse_url( $m( 'referrer' ), PHP_URL_HOST ) : 'Direct' ) );
			break;
		case 'status':
			echo esc_html( NL_LEAD_STATUSES[ $m( 'status' ) ] ?? 'New' );
			break;
	}
}, 10, 2 );

add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'nl_lead' === $post->post_type ) {
		unset( $actions['inline hide-if-no-js'], $actions['view'] );
		$actions['edit'] = '<a href="' . esc_url( get_edit_post_link( $post->ID ) ) . '">Open</a>';
	}
	return $actions;
}, 10, 2 );

add_action( 'add_meta_boxes_nl_lead', function () {
	remove_meta_box( 'submitdiv', 'nl_lead', 'side' );
	remove_meta_box( 'slugdiv', 'nl_lead', 'normal' );
	add_meta_box( 'nl_lead_details', 'Lead details', 'nl_lead_box', 'nl_lead', 'normal', 'high' );
	add_meta_box( 'nl_lead_status', 'Status', 'nl_lead_status_box', 'nl_lead', 'side', 'high' );
} );

function nl_lead_box( WP_Post $post ): void {
	$labels = [
		'name' => 'Name', 'phone' => 'Phone', 'service_label' => 'Service', 'timing_label' => 'Timing', 'zip' => 'ZIP',
		'source' => 'Button clicked', 'utm_source' => 'UTM source', 'utm_medium' => 'UTM medium', 'utm_campaign' => 'UTM campaign',
		'utm_term' => 'UTM term', 'utm_content' => 'UTM content', 'gclid' => 'gclid', 'fbclid' => 'fbclid',
		'landing' => 'Landing page', 'referrer' => 'Referrer',
	];
	echo '<table class="widefat striped"><tbody>';
	echo '<tr><th style="width:160px">Received</th><td>' . esc_html( get_the_date( 'M j, Y g:i a', $post ) ) . '</td></tr>';
	foreach ( $labels as $k => $label ) {
		$v = (string) get_post_meta( $post->ID, "_nl_$k", true );
		if ( '' === $v ) {
			continue;
		}
		$cell = 'phone' === $k ? '<a href="' . esc_attr( nl_phone_href( $v ) ) . '">' . esc_html( $v ) . '</a>' : esc_html( $v );
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . $cell . '</td></tr>';
	}
	echo '</tbody></table>';
}

function nl_lead_status_box( WP_Post $post ): void {
	$cur = get_post_meta( $post->ID, '_nl_status', true ) ?: 'new';
	wp_nonce_field( 'nl_lead_status', 'nl_lead_status_nonce' );
	echo '<select name="nl_status" style="width:100%">';
	foreach ( NL_LEAD_STATUSES as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $cur, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><p><button class="button button-primary" style="width:100%">Save status</button></p>';
	echo '<p><a href="' . esc_url( admin_url( 'edit.php?post_type=nl_lead' ) ) . '">← All leads</a></p>';
}

add_action( 'save_post_nl_lead', function ( $id ) {
	if ( isset( $_POST['nl_status'], $_POST['nl_lead_status_nonce'] )
		&& wp_verify_nonce( sanitize_key( $_POST['nl_lead_status_nonce'] ), 'nl_lead_status' )
		&& current_user_can( 'edit_post', $id )
		&& isset( NL_LEAD_STATUSES[ $_POST['nl_status'] ] ) ) {
		update_post_meta( $id, '_nl_status', sanitize_key( $_POST['nl_status'] ) );
	}
} );

// The edit form needs the post status kept as publish when saving the status.
add_filter( 'wp_insert_post_data', function ( $data, $arr ) {
	if ( 'nl_lead' === $data['post_type'] && ! empty( $arr['ID'] ) ) {
		$data['post_status'] = 'publish';
	}
	return $data;
}, 10, 2 );

/* ---------- CSV export ---------- */

add_action( 'manage_posts_extra_tablenav', function ( $which ) {
	if ( 'top' === $which && 'nl_lead' === get_current_screen()->post_type ) {
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=nl_export_leads' ), 'nl_export_leads' );
		echo '<div class="alignleft actions"><a class="button" href="' . esc_url( $url ) . '">Export CSV</a></div>';
	}
} );

add_action( 'admin_post_nl_export_leads', function () {
	check_admin_referer( 'nl_export_leads' );
	if ( ! current_user_can( 'edit_nl_leads' ) ) {
		wp_die( 'Not allowed.' );
	}
	$cols = [ 'date', 'status', 'name', 'phone', 'service_label', 'timing_label', 'zip', 'source', ...NL_ATTR_KEYS ];
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=leads-' . wp_date( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, $cols );
	$ids = get_posts( [ 'post_type' => 'nl_lead', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ] );
	foreach ( $ids as $id ) {
		$row = [];
		foreach ( $cols as $c ) {
			$v     = 'date' === $c ? get_the_date( 'Y-m-d H:i', $id ) : (string) get_post_meta( $id, "_nl_$c", true );
			$row[] = preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v; // Spreadsheet formula guard.
		}
		fputcsv( $out, $row );
	}
	exit;
} );

/* ---------- Retention ---------- */

add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'nl_lead_retention' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'nl_lead_retention' );
	}
} );

add_action( 'nl_lead_retention', function () {
	$months = (int) nl_opt( 'lead_retention' );
	if ( $months < 1 ) {
		return; // Keep forever.
	}
	$ids = get_posts( [
		'post_type'   => 'nl_lead',
		'post_status' => 'any',
		'numberposts' => 200,
		'fields'      => 'ids',
		'date_query'  => [ [ 'before' => "-$months months" ] ],
	] );
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
} );

add_action( 'switch_theme', function () {
	wp_clear_scheduled_hook( 'nl_lead_retention' );
} );
