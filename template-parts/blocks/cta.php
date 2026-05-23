<?php
/** Call-to-action block */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );
$label   = get_sub_field( 'btn_label' );
$url     = get_sub_field( 'btn_url' );
?>
<section class="tf-section">
  <div class="tf-container">
    <div class="tf-cta">
      <?php if ( $heading ) : ?><h2><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
      <?php if ( $text ) : ?><p><?php echo esc_html( $text ); ?></p><?php endif; ?>
      <?php if ( $label && $url ) : ?><a class="tf-btn tf-btn--primary" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a><?php endif; ?>
    </div>
  </div>
</section>
