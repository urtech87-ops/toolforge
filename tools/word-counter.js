(function () {
  var input = document.getElementById('wc-input');
  if (!input) return;
  var $ = function (id) { return document.getElementById(id); };

  function update() {
    var t = input.value;
    var words = (t.trim().match(/\S+/g) || []).length;
    var chars = t.length;
    var charsNs = t.replace(/\s/g, '').length;
    var sentences = (t.match(/[.!?]+(\s|$)/g) || []).length;
    var paragraphs = (t.split(/\n+/).filter(function (p) { return p.trim() !== ''; })).length;
    var secs = Math.ceil(words / (200 / 60)); // ~200 wpm
    $('wc-words').textContent = words.toLocaleString();
    $('wc-chars').textContent = chars.toLocaleString();
    $('wc-chars-ns').textContent = charsNs.toLocaleString();
    $('wc-sentences').textContent = sentences.toLocaleString();
    $('wc-paragraphs').textContent = paragraphs.toLocaleString();
    $('wc-readtime').textContent = secs < 60 ? secs + 's' : Math.floor(secs / 60) + 'm ' + (secs % 60) + 's';
  }
  input.addEventListener('input', update);
  $('wc-clear').addEventListener('click', function () { input.value = ''; update(); input.focus(); });
  $('wc-copy').addEventListener('click', function () {
    navigator.clipboard.writeText(input.value).then(function () {
      var b = document.getElementById('wc-copy'); var o = b.textContent;
      b.textContent = 'Copied!'; setTimeout(function () { b.textContent = o; }, 1200);
    });
  });
  update();
})();
