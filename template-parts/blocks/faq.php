<?php
/** FAQ accordion + JSON-LD FAQ schema */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$heading = get_sub_field( 'heading' );
$items   = get_sub_field( 'items' );
if ( empty( $items ) ) return;
$schema = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
foreach ( $items as $it ) {
  $schema['mainEntity'][] = array(
    '@type' => 'Question', 'name' => $it['question'],
    'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $it['answer'] ),
  );
}
?>
<section class="tf-section">
  <div class="tf-container">
    <div class="tf-prose tf-faq">
      <?php if ( $heading ) : ?><h2><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
      <?php foreach ( $items as $it ) : ?>
        <details>
          <summary><?php echo esc_html( $it['question'] ); ?></summary>
          <div><?php echo wp_kses_post( wpautop( $it['answer'] ) ); ?></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<script type="application/ld+json"><?php echo wp_json_encode( $schema ); ?></script>
