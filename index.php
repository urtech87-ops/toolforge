<?php
/** Fallback template (blog, search, 404-ish listings). */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<section class="tf-section">
  <div class="tf-container">
    <?php if ( have_posts() ) : ?>
      <div class="tf-prose">
      <?php while ( have_posts() ) : the_post(); ?>
        <article style="margin-bottom:32px;">
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <?php the_excerpt(); ?>
        </article>
      <?php endwhile; ?>
      </div>
      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <div class="tf-prose"><h1>Nothing here yet</h1><p>Try searching for a tool from the homepage.</p></div>
    <?php endif; ?>
  </div>
</section>
<?php get_footer(); ?>
