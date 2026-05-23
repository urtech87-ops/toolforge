<?php
/** Homepage. Uses ACF blocks if the front page has them; otherwise auto-builds. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$front_id = get_option( 'page_on_front' );

if ( $front_id && function_exists( 'have_rows' ) && have_rows( 'page_blocks', $front_id ) ) {
    toolforge_render_blocks( $front_id );
} else {
    // Zero-config default homepage so the site looks complete on day one.
    ?>
    <section class="tf-hero">
      <div class="tf-container">
        <span class="tf-cat-eyebrow">100% free &middot; no sign-up</span>
        <h1 class="tf-rise">Every tool you need, <span class="accent">in one place.</span></h1>
        <p class="tf-rise">Fast, free, privacy-friendly online tools for writing, images, SEO and more. Right in your browser.</p>
        <div class="tf-hero__search tf-rise">
          <input type="text" id="tf-tool-search" placeholder="Search tools…" aria-label="Search tools">
          <button class="tf-btn tf-btn--primary" type="button">Search</button>
        </div>
        <div class="tf-stats tf-rise">
          <div><b><?php echo (int) wp_count_posts('tool')->publish; ?>+</b><span>Free tools</span></div>
          <div><b>0</b><span>Sign-ups needed</span></div>
          <div><b>&infin;</b><span>Uses, always free</span></div>
        </div>
      </div>
    </section>
    <?php
    // Auto-list every category and its tools.
    set_query_var( 'tf_auto_cats', true );
    include locate_template( 'template-parts/blocks/all_categories.php' );
}

get_footer();
