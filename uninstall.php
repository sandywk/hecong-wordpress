<?php
/**
 * Remove the saved channel ID when the plugin is deleted.
 *
 * @package HecongLiveChat
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( ! is_multisite() ) {
	delete_option( 'hecong_live_chat_channel_id' );
	return;
}

$hecong_live_chat_offset = 0;
do {
	$hecong_live_chat_site_ids = get_sites(
		array(
			'fields'  => 'ids',
			'number'  => 100,
			'offset'  => $hecong_live_chat_offset,
			'orderby' => 'id',
			'order'   => 'ASC',
		)
	);

	foreach ( $hecong_live_chat_site_ids as $hecong_live_chat_site_id ) {
		switch_to_blog( $hecong_live_chat_site_id );
		delete_option( 'hecong_live_chat_channel_id' );
		restore_current_blog();
	}

	$hecong_live_chat_offset += count( $hecong_live_chat_site_ids );
} while ( count( $hecong_live_chat_site_ids ) === 100 );
