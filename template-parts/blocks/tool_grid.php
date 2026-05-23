<?php
/** Manually selected tool grid */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$heading = get_sub_field( 'heading' );
$desc    = get_sub_field( 'description' );
$tools   = get_sub_field( 'tools' );
if ( empty( $tools ) ) return;
?>
<section class="tf-section">
  <div class="tf-container">
    <?php if ( $heading ) : ?><div class="tf-section__head"><h2><?php echo esc_html( $heading ); ?></h2></div><?php endif; ?>
    <?php if ( $desc ) : ?><p class="tf-section__desc"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
    <div class="tf-grid">
      <?php foreach ( $tools as $id ) toolforge_tool_card( $id ); ?>
    </div>
  </div>
</section>
