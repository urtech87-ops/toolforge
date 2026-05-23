<?php
/** Renders the interactive tool engine for the current tool post */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$handle = toolforge_field( 'tool_handle', get_the_ID() );
if ( ! $handle ) { $handle = get_post_field( 'post_name', get_the_ID() ); }
?>
<section class="tf-toolpage">
  <div class="tf-container">
    <?php toolforge_render_tool_widget( $handle ); ?>
  </div>
</section>
