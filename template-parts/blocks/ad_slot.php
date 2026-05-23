<?php
/** Ad slot block — places a chosen ad position anywhere in the builder. */
if ( ! defined( 'ABSPATH' ) ) exit;
$pos = get_sub_field( 'position' ) ?: 'in_content';
?>
<div class="tf-container"><?php toolforge_ad( $pos ); ?></div>
