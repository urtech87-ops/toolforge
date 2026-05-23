<?php
/** Hero block */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$eyebrow = get_sub_field( 'eyebrow' );
$heading = get_sub_field( 'heading' );
$sub     = get_sub_field( 'subheading' );
$search  = get_sub_field( 'show_search' );
$stats   = get_sub_field( 'stats' );
?>
<section class="tf-hero">
  <div class="tf-container">
    <?php if ( $eyebrow ) : ?><span class="tf-cat-eyebrow"><?php echo esc_html( $eyebrow ); ?></span><?php endif; ?>
    <h1 class="tf-rise"><?php echo wp_kses_post( $heading ); ?></h1>
    <?php if ( $sub ) : ?><p class="tf-rise"><?php echo esc_html( $sub ); ?></p><?php endif; ?>

    <?php if ( $search ) : ?>
    <div class="tf-hero__search tf-rise">
      <input type="text" id="tf-tool-search" placeholder="Search 200+ free tools…" aria-label="Search tools">
      <button class="tf-btn tf-btn--primary" type="button">Search</button>
    </div>
    <?php endif; ?>

    <?php if ( $stats ) : ?>
    <div class="tf-stats tf-rise">
      <?php foreach ( $stats as $s ) : ?>
        <div><b><?php echo esc_html( $s['number'] ); ?></b><span><?php echo esc_html( $s['label'] ); ?></span></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
