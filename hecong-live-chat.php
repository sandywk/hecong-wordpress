<?php
/**
 * Plugin Name: Hecong Live Chat
 * Plugin URI: https://docs.aihecong.com/channels/web/platforms/wordpress
 * Description: Add Hecong live chat to your website with a web channel ID.
 * Version: 0.1.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: Hecong
 * Author URI: https://aihecong.com/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: hecong-live-chat
 * Domain Path: /languages
 *
 * @package HecongLiveChat
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'hecong_live_chat_load_translations' );
add_action( 'admin_init', 'hecong_live_chat_register_settings' );
add_action( 'admin_init', 'hecong_live_chat_add_privacy_policy_content' );
add_action( 'admin_menu', 'hecong_live_chat_add_settings_page' );
add_action( 'wp_enqueue_scripts', 'hecong_live_chat_enqueue_loader' );
add_filter( 'script_loader_tag', 'hecong_live_chat_add_channel_attribute', 10, 2 );

function hecong_live_chat_load_translations() {
	load_plugin_textdomain( 'hecong-live-chat', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

function hecong_live_chat_register_settings() {
	register_setting(
		'hecong_live_chat',
		'hecong_live_chat_channel_id',
		array(
			'type'              => 'string',
			'default'           => '',
			'sanitize_callback' => 'hecong_live_chat_sanitize_channel_id',
		)
	);
}

function hecong_live_chat_sanitize_channel_id( $value ) {
	if ( is_string( $value ) ) {
		$value = trim( $value );

		if ( '' === $value || preg_match( '/\A[A-Za-z0-9_-]{1,128}\z/', $value ) ) {
			return $value;
		}
	}

	add_settings_error(
		'hecong_live_chat_channel_id',
		'hecong_live_chat_invalid_channel_id',
		__( 'Enter only the web channel ID from your Hecong installation code.', 'hecong-live-chat' )
	);

	return get_option( 'hecong_live_chat_channel_id', '' );
}

function hecong_live_chat_add_privacy_policy_content() {
	wp_add_privacy_policy_content(
		__( 'Hecong Live Chat', 'hecong-live-chat' ),
		wpautop(
			esc_html__( 'When live chat is enabled, your browser connects to Hecong to load the chat. Hecong processes visit and device information to provide the service. If you start a chat, Hecong receives your messages and any information you choose to share so the support team for this site can respond.', 'hecong-live-chat' )
		) . '<p><a href="https://aihecong.com/private">' . esc_html__( 'Hecong Privacy Policy', 'hecong-live-chat' ) . '</a></p>'
	);
}

function hecong_live_chat_add_settings_page() {
	add_options_page(
		__( 'Hecong Live Chat', 'hecong-live-chat' ),
		__( 'Hecong Live Chat', 'hecong-live-chat' ),
		'manage_options',
		'hecong-live-chat',
		'hecong_live_chat_render_settings'
	);
}

function hecong_live_chat_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$channel_id = get_option( 'hecong_live_chat_channel_id', '' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hecong Live Chat', 'hecong-live-chat' ); ?></h1>
		<form action="options.php" method="post">
			<?php settings_fields( 'hecong_live_chat' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="hecong-live-chat-channel-id"><?php esc_html_e( 'Web channel ID', 'hecong-live-chat' ); ?></label>
					</th>
					<td>
						<input type="text" class="regular-text code" id="hecong-live-chat-channel-id" name="hecong_live_chat_channel_id" value="<?php echo esc_attr( $channel_id ); ?>" maxlength="128" spellcheck="false" aria-describedby="hecong-live-chat-help">
						<p class="description" id="hecong-live-chat-help"><?php esc_html_e( 'Copy the value of data-channel-id from your Hecong installation code. Clear this field to stop loading chat.', 'hecong-live-chat' ); ?></p>
						<p><?php esc_html_e( 'Saving a channel ID allows browsers to connect to Hecong on supported pages. Remove any old Hecong installation code before saving, then clear the page cache.', 'hecong-live-chat' ); ?></p>
						<p>
							<a href="https://docs.aihecong.com/channels/web/install-code#snippet"><?php esc_html_e( 'Find your channel ID', 'hecong-live-chat' ); ?></a>
							· <a href="https://aihecong.com/private"><?php esc_html_e( 'Hecong Privacy Policy', 'hecong-live-chat' ); ?></a>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

function hecong_live_chat_enqueue_loader() {
	if ( is_feed() || is_embed() || is_preview() ) {
		return;
	}

	if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_account_page() || is_wc_endpoint_url( 'order-pay' ) || is_wc_endpoint_url( 'order-received' ) ) ) {
		return;
	}

	$channel_id = get_option( 'hecong_live_chat_channel_id', '' );

	if ( '' === $channel_id ) {
		return;
	}

	wp_enqueue_script( 'hecong-live-chat-loader', plugins_url( 'assets/loader.js', __FILE__ ), array(), '0.1.0', true );
	wp_script_add_data( 'hecong-live-chat-loader', 'hecong_channel_id', $channel_id );
}

function hecong_live_chat_add_channel_attribute( $tag, $handle ) {
	if ( 'hecong-live-chat-loader' !== $handle ) {
		return $tag;
	}

	$attributes = new WP_HTML_Tag_Processor( $tag );

	if ( $attributes->next_tag( 'SCRIPT' ) ) {
		$attributes->set_attribute( 'data-hecong-channel-id', wp_scripts()->get_data( $handle, 'hecong_channel_id' ) );
	}

	return $attributes->get_updated_html();
}
