<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="tf-tool-widget" data-tool="word-counter">
  <textarea id="wc-input" placeholder="Start typing or paste your text here…" aria-label="Text to analyze"></textarea>
  <div class="tf-statline">
    <div class="tf-stat-chip"><b id="wc-words">0</b><span>Words</span></div>
    <div class="tf-stat-chip"><b id="wc-chars">0</b><span>Characters</span></div>
    <div class="tf-stat-chip"><b id="wc-chars-ns">0</b><span>No spaces</span></div>
    <div class="tf-stat-chip"><b id="wc-sentences">0</b><span>Sentences</span></div>
    <div class="tf-stat-chip"><b id="wc-paragraphs">0</b><span>Paragraphs</span></div>
    <div class="tf-stat-chip"><b id="wc-readtime">0s</b><span>Read time</span></div>
  </div>
  <div class="tf-tool-actions">
    <button class="tf-btn tf-btn--ghost" type="button" id="wc-copy">Copy text</button>
    <button class="tf-btn tf-btn--ghost" type="button" id="wc-clear">Clear</button>
  </div>
</div>
