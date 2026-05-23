<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="tf-tool-widget" data-tool="case-converter">
  <textarea id="cc-input" placeholder="Type or paste text, then pick a case below…" aria-label="Text to convert"></textarea>
  <div class="tf-tool-actions">
    <button class="tf-btn tf-btn--ghost" type="button" data-case="upper">UPPERCASE</button>
    <button class="tf-btn tf-btn--ghost" type="button" data-case="lower">lowercase</button>
    <button class="tf-btn tf-btn--ghost" type="button" data-case="title">Title Case</button>
    <button class="tf-btn tf-btn--ghost" type="button" data-case="sentence">Sentence case</button>
    <button class="tf-btn tf-btn--ghost" type="button" data-case="capitalize">Capitalize Each</button>
    <button class="tf-btn tf-btn--ghost" type="button" data-case="alternate">aLtErNaTiNg</button>
  </div>
  <div class="tf-tool-actions">
    <button class="tf-btn tf-btn--primary" type="button" id="cc-copy">Copy result</button>
    <button class="tf-btn tf-btn--ghost" type="button" id="cc-clear">Clear</button>
  </div>
</div>
