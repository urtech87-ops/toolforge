(function () {
  var input = document.getElementById('tr-input');
  var output = document.getElementById('tr-output');
  if (!input || !output) return;

  var ops = {
    chars: function (t) { return Array.from(t).reverse().join(''); },
    words: function (t) { return t.split(/(\s+)/).reverse().join(''); },
    lines: function (t) { return t.split('\n').reverse().join('\n'); }
  };

  document.querySelectorAll('[data-rev]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var fn = ops[btn.getAttribute('data-rev')];
      if (fn) output.value = fn(input.value);
    });
  });
  document.getElementById('tr-clear').addEventListener('click', function () { input.value = output.value = ''; input.focus(); });
  document.getElementById('tr-copy').addEventListener('click', function () {
    navigator.clipboard.writeText(output.value).then(function () {
      var b = document.getElementById('tr-copy'); var o = b.textContent;
      b.textContent = 'Copied!'; setTimeout(function () { b.textContent = o; }, 1200);
    });
  });
})();
