<?php
/** Auto-render every tool category + its tools */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$cats = get_terms( array( 'taxonomy' => 'tool_category', 'hide_empty' => true ) );
if ( is_wp_error( $cats ) || empty( $cats ) ) return;
foreach ( $cats as $cat ) :
  $tools = get_posts( array(
    'post_type'      => 'tool',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order title',
    'order'          => 'ASC',
    'tax_query'      => array( array( 'taxonomy' => 'tool_category', 'field' => 'term_id', 'terms' => $cat->term_id ) ),
  ) );
  if ( empty( $tools ) ) continue;
?>
<section class="tf-section">
  <div class="tf-container">
    <div class="tf-section__head">
      <div>
        <span class="tf-cat-eyebrow"><?php echo esc_html( $cat->count ); ?> tools</span>
        <h2><a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></h2>
      </div>
      <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>">View all →</a>
    </div>
    <?php if ( $cat->description ) : ?><p class="tf-section__desc"><?php echo esc_html( $cat->description ); ?></p><?php endif; ?>
    <div class="tf-grid">
      <?php foreach ( $tools as $t ) toolforge_tool_card( $t->ID ); ?>
    </div>
  </div>
</section>
<?php endforeach; ?>
