<?php
/**
 * Site Editor role and the theme's custom capabilities.
 */

defined( 'ABSPATH' ) || exit;

function nl_lead_caps(): array {
	return [ 'edit_nl_lead', 'read_nl_lead', 'delete_nl_lead', 'edit_nl_leads', 'edit_others_nl_leads', 'edit_published_nl_leads', 'delete_nl_leads', 'delete_others_nl_leads', 'delete_published_nl_leads', 'publish_nl_leads', 'read_private_nl_leads' ];
}

function nl_install_roles(): void {
	$admin = get_role( 'administrator' );
	if ( $admin ) {
		foreach ( array_merge( nl_lead_caps(), [ 'nl_edit_settings' ] ) as $cap ) {
			$admin->add_cap( $cap );
		}
	}
	$caps = [ 'read' => true, 'upload_files' => true, 'edit_pages' => true, 'edit_others_pages' => true, 'edit_published_pages' => true, 'nl_edit_settings' => true ];
	foreach ( nl_lead_caps() as $cap ) {
		$caps[ $cap ] = true;
	}
	remove_role( 'nl_site_editor' );
	add_role( 'nl_site_editor', 'Site Editor', $caps );
	update_option( 'nl_roles_version', NL_VERSION );
}

add_action( 'after_switch_theme', 'nl_install_roles' );
add_action( 'admin_init', function () {
	if ( get_option( 'nl_roles_version' ) !== NL_VERSION ) {
		nl_install_roles();
	}
} );

// Site Editors only need the landing page, leads, media and settings.
add_action( 'admin_menu', function () {
	if ( current_user_can( 'manage_options' ) || ! current_user_can( 'nl_edit_settings' ) ) {
		return;
	}
	remove_menu_page( 'edit-comments.php' );
	remove_menu_page( 'tools.php' );
}, 99 );
