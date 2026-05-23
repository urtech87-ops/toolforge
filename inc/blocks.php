<?php
/**
 * Renders the ACF Flexible Content blocks for the current post.
 * Each block type maps to a partial in /template-parts/blocks/{name}.php
 *
 * @package ToolForge
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function toolforge_render_blocks( $post_id = null ) {

	$post_id = $post_id ?: get_the_ID();

	if ( ! function_exists( 'have_rows' ) || ! have_rows( 'page_blocks', $post_id ) ) {
		// Graceful fallback: if no blocks defined, show the standard content.
		echo '<div class="tf-container tf-section"><div class="tf-prose">';
		the_content();
		echo '</div></div>';
		return;
	}

	while ( have_rows( 'page_blocks', $post_id ) ) {
		the_row();
		$layout  = get_row_layout();
		$partial = TOOLFORGE_DIR . '/template-parts/blocks/' . $layout . '.php';

		if ( file_exists( $partial ) ) {
			include $partial; // each partial uses get_sub_field()
		}
	}
}

/**
 * Reusable helper: render a single tool card.
 */
function toolforge_tool_card( $tool_id ) {
	$icon    = toolforge_field( 'tool_icon', $tool_id, '🔧' );
	$tagline = toolforge_field( 'tool_tagline', $tool_id, get_the_excerpt( $tool_id ) );
	?>
	<a class="tf-tool-card tf-rise" href="<?php echo esc_url( get_permalink( $tool_id ) ); ?>">
		<span class="tf-tool-card__icon"><?php echo esc_html( $icon ); ?></span>
		<h3><?php echo esc_html( get_the_title( $tool_id ) ); ?></h3>
		<?php if ( $tagline ) : ?><p><?php echo esc_html( wp_trim_words( $tagline, 12 ) ); ?></p><?php endif; ?>
	</a>
	<?php
}
