<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
</main>

<?php if ( function_exists( 'toolforge_ad' ) ) : ?>
  <div class="tf-container"><?php toolforge_ad( 'footer' ); ?></div>
<?php endif; ?>

<footer class="tf-footer">
  <div class="tf-container">
    <div class="tf-footer__grid">
      <div>
        <a class="tf-logo" href="<?php echo esc_url( home_url('/') ); ?>"><span class="tf-logo__mark">&#9874;</span>Tool<b>Forge</b></a>
        <p style="color:var(--tf-text-soft);margin-top:14px;max-width:34ch;font-size:.92rem;">
          <?php echo esc_html( get_bloginfo( 'description' ) ?: 'Fast, free online tools for everyday tasks. No sign-up, no fuss.' ); ?>
        </p>
      </div>
      <div>
        <h4>Categories</h4>
        <?php
        $cats = get_terms( array( 'taxonomy' => 'tool_category', 'hide_empty' => true, 'number' => 6 ) );
        if ( ! is_wp_error( $cats ) ) foreach ( $cats as $c ) {
          echo '<a href="' . esc_url( get_term_link( $c ) ) . '">' . esc_html( $c->name ) . '</a>';
        }
        ?>
      </div>
      <div>
        <h4>Popular tools</h4>
        <?php
        $pop = get_posts( array( 'post_type' => 'tool', 'posts_per_page' => 5 ) );
        foreach ( $pop as $p ) echo '<a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $p->post_title ) . '</a>';
        ?>
      </div>
      <div>
        <h4>Company</h4>
        <?php
        if ( has_nav_menu( 'footer' ) ) {
          wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'items_wrap' => '%3$s', 'fallback_cb' => false ) );
        } else {
          echo '<a href="#">About</a><a href="#">Contact</a><a href="#">Privacy</a><a href="#">Terms</a>';
        }
        ?>
      </div>
    </div>
    <div class="tf-footer__bottom">
      <span>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</span>
      <span>Built with care &middot; <?php echo (int) wp_count_posts('tool')->publish; ?> tools live</span>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
