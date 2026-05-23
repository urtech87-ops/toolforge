<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="tf-tool-widget" data-tool="text-reverser">
  <textarea id="tr-input" placeholder="Enter text to reverse…" aria-label="Text to reverse"></textarea>
  <div class="tf-tool-actions">
    <button class="tf-btn tf-btn--ghost" type="button" data-rev="chars">Reverse characters</button>
    <button class="tf-btn tf-btn--ghost" type="button" data-rev="words">Reverse word order</button>
    <button class="tf-btn tf-btn--ghost" type="button" data-rev="lines">Reverse lines</button>
  </div>
  <div class="tf-tool-result">
    <textarea id="tr-output" placeholder="Result appears here…" aria-label="Reversed text" readonly></textarea>
  </div>
  <div class="tf-tool-actions">
    <button class="tf-btn tf-btn--primary" type="button" id="tr-copy">Copy result</button>
    <button class="tf-btn tf-btn--ghost" type="button" id="tr-clear">Clear</button>
  </div>
</div>
