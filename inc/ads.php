<?php
/**
 * Ad slot system for future Google AdSense approval.
 *
 * - One settings page (Appearance > Ad Slots) to paste AdSense code.
 * - A reusable renderer with labelled, responsive ad containers.
 * - A [tf_ad] shortcode + an ACF "Ad Slot" block (registered in acf-fields.php).
 * - Until real ad code is added, a clean placeholder is shown so you can see
 *   where ads will appear during design/review.
 *
 * AdSense note: Google requires real content + privacy policy before approval.
 * Leave the placeholder visible during development; paste your AdSense snippet
 * and your ca-pub ID here once you apply.
 *
 * @package ToolForge
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/* -----------------------------------------------------------
 * Settings: store AdSense publisher ID + per-position snippets.
 * --------------------------------------------------------- */
function toolforge_ad_positions() {
	return array(
		'header'      => __( 'Below header (leaderboard)', 'toolforge' ),
		'below_tool'  => __( 'Below the tool widget (best earner)', 'toolforge' ),
		'in_content'  => __( 'Inside content / between sections', 'toolforge' ),
		'sidebar'     => __( 'Sidebar (tool pages)', 'toolforge' ),
		'footer'      => __( 'Above footer', 'toolforge' ),
	);
}

function toolforge_register_ad_settings() {
	register_setting( 'toolforge_ads', 'toolforge_adsense_pub' );
	register_setting( 'toolforge_ads', 'toolforge_ads_enabled' );
	foreach ( array_keys( toolforge_ad_positions() ) as $pos ) {
		register_setting( 'toolforge_ads', 'toolforge_ad_' . $pos );
	}
}
add_action( 'admin_init', 'toolforge_register_ad_settings' );

function toolforge_ad_settings_page() {
	add_theme_page( __( 'Ad Slots', 'toolforge' ), __( 'Ad Slots', 'toolforge' ), 'manage_options', 'toolforge-ads', 'toolforge_render_ad_settings' );
}
add_action( 'admin_menu', 'toolforge_ad_settings_page' );

function toolforge_render_ad_settings() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Ad Slots', 'toolforge' ); ?></h1>
		<p><?php esc_html_e( 'Paste your Google AdSense code for each position. Leave blank to show a placeholder while designing. Toggle ads off entirely during AdSense review if you wish.', 'toolforge' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'toolforge_ads' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'AdSense Publisher ID', 'toolforge' ); ?></th>
					<td><input type="text" name="toolforge_adsense_pub" value="<?php echo esc_attr( get_option( 'toolforge_adsense_pub' ) ); ?>" placeholder="ca-pub-XXXXXXXXXXXXXXXX" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Enable ads', 'toolforge' ); ?></th>
					<td><label><input type="checkbox" name="toolforge_ads_enabled" value="1" <?php checked( get_option( 'toolforge_ads_enabled' ), 1 ); ?>> <?php esc_html_e( 'Show ad units on the front end', 'toolforge' ); ?></label></td>
				</tr>
				<?php foreach ( toolforge_ad_positions() as $key => $label ) : ?>
				<tr>
					<th scope="row"><?php echo esc_html( $label ); ?></th>
					<td><textarea name="toolforge_ad_<?php echo esc_attr( $key ); ?>" rows="4" class="large-text code" placeholder="<?php esc_attr_e( 'Paste the AdSense <ins> snippet for this slot…', 'toolforge' ); ?>"><?php echo esc_textarea( get_option( 'toolforge_ad_' . $key ) ); ?></textarea></td>
				</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* -----------------------------------------------------------
 * Load the AdSense library script once (only if pub ID set + enabled).
 * --------------------------------------------------------- */
function toolforge_adsense_loader() {
	$pub = get_option( 'toolforge_adsense_pub' );
	if ( get_option( 'toolforge_ads_enabled' ) && $pub ) {
		echo '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . esc_attr( $pub ) . '" crossorigin="anonymous"></script>' . "\n";
	}
}
add_action( 'wp_head', 'toolforge_adsense_loader' );

/* -----------------------------------------------------------
 * The renderer: echo an ad slot by position key.
 * --------------------------------------------------------- */
function toolforge_ad( $position ) {
	$enabled = get_option( 'toolforge_ads_enabled' );
	$code    = get_option( 'toolforge_ad_' . $position );

	echo '<div class="tf-ad tf-ad--' . esc_attr( $position ) . '" aria-label="Advertisement">';
	echo '<span class="tf-ad__label">' . esc_html__( 'Advertisement', 'toolforge' ) . '</span>';

	if ( $enabled && $code ) {
		// Trusted admin-entered markup (AdSense snippet).
		echo $code; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		echo '<div class="tf-ad__placeholder">' . esc_html__( 'Ad space', 'toolforge' ) . '</div>';
	}
	echo '</div>';
}

/* Shortcode: [tf_ad position="in_content"] for use inside content. */
function toolforge_ad_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'position' => 'in_content' ), $atts );
	ob_start();
	toolforge_ad( $atts['position'] );
	return ob_get_clean();
}
add_shortcode( 'tf_ad', 'toolforge_ad_shortcode' );
