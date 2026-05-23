<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#FF6A1A">
  <script>
    /* Apply saved theme before paint to avoid flash */
    (function(){var t=localStorage.getItem('tf-theme');
      if(!t){t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}
      document.documentElement.setAttribute('data-theme',t);})();
  </script>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="tf-header">
  <div class="tf-container tf-header__inner">
    <a class="tf-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <span class="tf-logo__mark">&#9874;</span>Tool<b>Forge</b>
    </a>

    <nav class="tf-nav" id="tf-nav">
      <?php
      if ( has_nav_menu( 'primary' ) ) {
        wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'items_wrap' => '%3$s', 'fallback_cb' => false ) );
      } else {
        // Sensible default: link to each tool category.
        $cats = get_terms( array( 'taxonomy' => 'tool_category', 'hide_empty' => true, 'number' => 6 ) );
        if ( ! is_wp_error( $cats ) ) {
          foreach ( $cats as $c ) { echo '<a href="' . esc_url( get_term_link( $c ) ) . '">' . esc_html( $c->name ) . '</a>'; }
        }
      }
      ?>
    </nav>

    <button class="tf-themetoggle" id="tf-theme-toggle" aria-label="Toggle dark mode" title="Toggle theme">
      <span data-theme-icon>&#9728;</span>
    </button>
    <button class="tf-burger" id="tf-burger" aria-label="Menu" aria-expanded="false">&#9776;</button>
  </div>
</header>

<main id="tf-main">
<?php if ( function_exists( 'toolforge_ad' ) && ! is_front_page() ) : ?>
  <div class="tf-container" style="margin-top:18px;"><?php toolforge_ad( 'header' ); ?></div>
<?php endif; ?>

