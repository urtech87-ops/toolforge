<?php
/** Category archive: all tools in this category. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
$term = get_queried_object();
?>
<section class="tf-hero" style="padding-bottom:24px;">
  <div class="tf-container">
    <?php toolforge_breadcrumb(); ?>
    <h1 class="tf-rise"><?php echo esc_html( $term->name ); ?></h1>
    <?php if ( $term->description ) : ?><p class="tf-rise"><?php echo esc_html( $term->description ); ?></p><?php endif; ?>
  </div>
</section>

<section class="tf-section" style="padding-top:8px;">
  <div class="tf-container">
    <div class="tf-grid">
      <?php
      while ( have_posts() ) : the_post();
        toolforge_tool_card( get_the_ID() );
      endwhile;
      ?>
    </div>
    <?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
  </div>
</section>
<?php get_footer(); ?>
