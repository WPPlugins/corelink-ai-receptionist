<?php
/**
 * Plugin Name:       CoreLink AI Receptionist
 * Plugin URI:        https://ai.usecorelink.com/
 * Description:       Adds your CoreLink AI receptionist to every page: it answers visitor questions, captures leads and books appointments. Needs a CoreLink AI account.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Tech Blend Consulting
 * Author URI:        https://techblendconsult.io/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       corelink-ai-receptionist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CORELINK_AI_WIDGET_URL', 'https://ai.usecorelink.com/widget.js' );
define( 'CORELINK_AI_SIGNUP_URL', 'https://ai.usecorelink.com/?utm_source=wordpress&utm_medium=plugin' );
define( 'CORELINK_AI_OPTION', 'corelink_ai_business_id' );

/**
 * A business ID is the slug CoreLink AI shows in its embed code:
 * lowercase letters, digits and hyphens.
 */
function corelink_ai_sanitize_business_id( $value ) {
	$value = strtolower( trim( (string) $value ) );
	// Accept the whole embed snippet pasted by mistake and pull the ID out of it.
	if ( preg_match( '/data-client=["\']([a-z0-9-]+)["\']/', $value, $m ) ) {
		$value = $m[1];
	}
	if ( '' === $value || preg_match( '/^[a-z0-9][a-z0-9-]{0,63}$/', $value ) ) {
		return $value;
	}
	add_settings_error(
		CORELINK_AI_OPTION,
		'corelink_ai_invalid_id',
		__( 'That business ID is not valid. Copy it from the embed code in your CoreLink AI dashboard: lowercase letters, numbers and hyphens.', 'corelink-ai-receptionist' )
	);
	return get_option( CORELINK_AI_OPTION, '' );
}

function corelink_ai_business_id() {
	return (string) get_option( CORELINK_AI_OPTION, '' );
}

/* Front end: load the widget on every public page once an ID is set. */
function corelink_ai_enqueue_widget() {
	if ( is_admin() || '' === corelink_ai_business_id() ) {
		return;
	}
	wp_enqueue_script(
		'corelink-ai-widget',
		CORELINK_AI_WIDGET_URL,
		array(),
		null, // The service versions its own script.
		array(
			'in_footer' => true,
			'strategy'  => 'async',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'corelink_ai_enqueue_widget' );

function corelink_ai_script_tag( $tag, $handle ) {
	if ( 'corelink-ai-widget' !== $handle ) {
		return $tag;
	}
	$attr = ' data-client="' . esc_attr( corelink_ai_business_id() ) . '"';
	return preg_replace( '/<script\b/', '<script' . $attr, $tag, 1 );
}
add_filter( 'script_loader_tag', 'corelink_ai_script_tag', 10, 2 );

/* Settings page under Settings > CoreLink AI. */
function corelink_ai_register_settings() {
	register_setting(
		'corelink_ai',
		CORELINK_AI_OPTION,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'corelink_ai_sanitize_business_id',
			'default'           => '',
		)
	);
}
add_action( 'admin_init', 'corelink_ai_register_settings' );

function corelink_ai_add_menu() {
	add_options_page(
		__( 'CoreLink AI receptionist', 'corelink-ai-receptionist' ),
		__( 'CoreLink AI', 'corelink-ai-receptionist' ),
		'manage_options',
		'corelink-ai',
		'corelink_ai_render_settings'
	);
}
add_action( 'admin_menu', 'corelink_ai_add_menu' );

function corelink_ai_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$id = corelink_ai_business_id();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'CoreLink AI receptionist', 'corelink-ai-receptionist' ); ?></h1>
		<p>
			<?php esc_html_e( 'Your receptionist answers visitor questions, captures leads and books appointments on every page of this site.', 'corelink-ai-receptionist' ); ?>
		</p>
		<?php if ( '' === $id ) : ?>
			<p>
				<?php esc_html_e( 'No account yet?', 'corelink-ai-receptionist' ); ?>
				<a href="<?php echo esc_url( CORELINK_AI_SIGNUP_URL ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Start a free trial of CoreLink AI', 'corelink-ai-receptionist' ); ?></a>
			</p>
		<?php endif; ?>
		<form action="options.php" method="post">
			<?php settings_fields( 'corelink_ai' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="corelink-ai-business-id"><?php esc_html_e( 'Business ID', 'corelink-ai-receptionist' ); ?></label></th>
					<td>
						<input type="text" id="corelink-ai-business-id" name="<?php echo esc_attr( CORELINK_AI_OPTION ); ?>" value="<?php echo esc_attr( $id ); ?>" class="regular-text" autocomplete="off" />
						<p class="description"><?php esc_html_e( 'In your CoreLink AI dashboard, open the website assistant and copy the data-client value from the embed code. Pasting the whole embed code also works.', 'corelink-ai-receptionist' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Save', 'corelink-ai-receptionist' ) ); ?>
		</form>
		<?php if ( '' !== $id ) : ?>
			<p><?php esc_html_e( 'The receptionist is live. Open any page of your site to see it in the corner.', 'corelink-ai-receptionist' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

function corelink_ai_settings_link( $links ) {
	$url = admin_url( 'options-general.php?page=corelink-ai' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'corelink-ai-receptionist' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'corelink_ai_settings_link' );
