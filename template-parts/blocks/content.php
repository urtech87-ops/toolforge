<?php
/** Rich SEO content block */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$body = get_sub_field( 'body' );
if ( ! $body ) return;
?>
<section class="tf-section">
  <div class="tf-container">
    <div class="tf-prose"><?php echo wp_kses_post( $body ); ?></div>
  </div>
</section>
