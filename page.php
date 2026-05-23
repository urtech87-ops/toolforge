<?php
/** Generic page — renders ACF blocks or standard content. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
while ( have_posts() ) : the_post();
  if ( function_exists('have_rows') && have_rows('page_blocks') ) {
    toolforge_render_blocks();
  } else { ?>
    <section class="tf-section"><div class="tf-container"><div class="tf-prose">
      <h1><?php the_title(); ?></h1>
      <?php the_content(); ?>
    </div></div></section>
  <?php }
endwhile;
get_footer();
