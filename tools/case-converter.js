(function () {
  var input = document.getElementById('cc-input');
  if (!input) return;

  var transforms = {
    upper: function (t) { return t.toUpperCase(); },
    lower: function (t) { return t.toLowerCase(); },
    title: function (t) { return t.toLowerCase().replace(/\b\w/g, function (c) { return c.toUpperCase(); }); },
    capitalize: function (t) { return t.replace(/\b\w/g, function (c) { return c.toUpperCase(); }); },
    sentence: function (t) {
      return t.toLowerCase().replace(/(^\s*\w|[.!?]\s+\w)/g, function (c) { return c.toUpperCase(); });
    },
    alternate: function (t) {
      var out = '', up = false;
      for (var i = 0; i < t.length; i++) {
        var ch = t[i];
        if (/[a-z]/i.test(ch)) { out += up ? ch.toUpperCase() : ch.toLowerCase(); up = !up; }
        else { out += ch; }
      }
      return out;
    }
  };

  document.querySelectorAll('[data-case]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var fn = transforms[btn.getAttribute('data-case')];
      if (fn) input.value = fn(input.value);
      input.focus();
    });
  });
  document.getElementById('cc-clear').addEventListener('click', function () { input.value = ''; input.focus(); });
  document.getElementById('cc-copy').addEventListener('click', function () {
    navigator.clipboard.writeText(input.value).then(function () {
      var b = document.getElementById('cc-copy'); var o = b.textContent;
      b.textContent = 'Copied!'; setTimeout(function () { b.textContent = o; }, 1200);
    });
  });
})();
