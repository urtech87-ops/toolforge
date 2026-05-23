<?php
/** Single tool page: widget + SEO content + sidebar of related tools. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
while ( have_posts() ) : the_post();
  $id     = get_the_ID();
  $icon   = toolforge_field( 'tool_icon', $id, '🔧' );
  $tag    = toolforge_field( 'tool_tagline', $id );
  $handle = toolforge_field( 'tool_handle', $id ) ?: get_post_field( 'post_name', $id );
  $terms  = get_the_terms( $id, 'tool_category' );
?>
<div class="tf-toolpage">
  <div class="tf-container">
    <?php toolforge_breadcrumb(); ?>

    <div style="display:flex;align-items:center;gap:16px;margin-bottom:6px;">
      <span class="tf-tool-card__icon" style="width:54px;height:54px;font-size:1.6rem;"><?php echo esc_html($icon); ?></span>
      <div>
        <h1 style="margin:0;"><?php the_title(); ?></h1>
        <?php if ( $tag ) : ?><p style="margin:4px 0 0;color:var(--tf-text-soft);"><?php echo esc_html($tag); ?></p><?php endif; ?>
      </div>
    </div>

    <div class="tf-toolpage__layout" style="margin-top:24px;">
      <div>
        <?php
        // The interactive engine.
        toolforge_render_tool_widget( $handle );

        // High-value ad slot directly below the tool.
        if ( function_exists( 'toolforge_ad' ) ) { toolforge_ad( 'below_tool' ); }

        // Any extra ACF blocks (rich content, FAQ, CTA…) defined on this tool.
        if ( function_exists('have_rows') && have_rows('page_blocks', $id) ) {
          echo '<div style="margin-top:8px">';
          toolforge_render_blocks( $id );
          echo '</div>';
        } else {
          // Fall back to the post body as SEO content.
          if ( trim( get_the_content() ) ) {
            echo '<div class="tf-section"><div class="tf-prose">'; the_content(); echo '</div></div>';
          }
        }
        ?>
      </div>

      <aside>
        <?php if ( $terms && ! is_wp_error( $terms ) ) :
          $term = $terms[0];
          $related = get_posts( array(
            'post_type' => 'tool', 'posts_per_page' => 8, 'post__not_in' => array( $id ),
            'tax_query' => array( array( 'taxonomy' => 'tool_category', 'field' => 'term_id', 'terms' => $term->term_id ) ),
          ) );
          if ( $related ) : ?>
          <div class="tf-sidebar-card">
            <h4>More <?php echo esc_html( $term->name ); ?></h4>
            <div class="tf-sidebar-list">
              <?php foreach ( $related as $r ) : ?>
                <a href="<?php echo esc_url( get_permalink( $r ) ); ?>">
                  <?php echo esc_html( toolforge_field('tool_icon', $r->ID, '•') ); ?>
                  <?php echo esc_html( $r->post_title ); ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; endif; ?>

        <?php if ( function_exists( 'toolforge_ad' ) ) { toolforge_ad( 'sidebar' ); } ?>
      </aside>
    </div>
  </div>
</div>
<?php
endwhile;
get_footer();
