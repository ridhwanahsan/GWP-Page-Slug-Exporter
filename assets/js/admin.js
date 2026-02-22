// Scoped admin interactions for GWP Page URL Exporter
document.addEventListener('DOMContentLoaded', function () {
  function copyText(text) {
    return new Promise(function (resolve) {
      if (!text) { resolve(false); return; }
      var canClipboard = !!(navigator.clipboard && navigator.clipboard.writeText && window.isSecureContext);
      if (canClipboard) {
        navigator.clipboard.writeText(text).then(function () {
          resolve(true);
        }).catch(function () {
          try {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.setAttribute('readonly', '');
            ta.style.position = 'absolute';
            ta.style.left = '-9999px';
            document.body.appendChild(ta);
            ta.select();
            var ok = document.execCommand('copy');
            document.body.removeChild(ta);
            resolve(!!ok);
          } catch (e) {
            resolve(false);
          }
        });
      } else {
        try {
          var ta2 = document.createElement('textarea');
          ta2.value = text;
          ta2.setAttribute('readonly', '');
          ta2.style.position = 'absolute';
          ta2.style.left = '-9999px';
          document.body.appendChild(ta2);
          ta2.select();
          var ok2 = document.execCommand('copy');
          document.body.removeChild(ta2);
          resolve(!!ok2);
        } catch (e2) {
          resolve(false);
        }
      }
    });
  }

  document.querySelectorAll('.gwp-copy').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var code = btn.getAttribute('data-code');
      copyText(code).then(function (ok) {
        if (ok) {
          btn.classList.add('gwp-copied');
          var prev = btn.textContent;
          btn.textContent = 'Copied';
          setTimeout(function () {
            btn.classList.remove('gwp-copied');
            btn.textContent = prev;
          }, 1500);
        }
      });
    });
  });

  document.querySelectorAll('.gwp-copy-all').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var sel = btn.getAttribute('data-target');
      var area = sel ? document.querySelector(sel) : null;
      var text = area ? area.value : '';
      copyText(text).then(function (ok) {
        if (ok) {
          btn.classList.add('gwp-copied');
          var prev = btn.textContent;
          btn.textContent = 'Copied';
          setTimeout(function () {
            btn.classList.remove('gwp-copied');
            btn.textContent = prev;
          }, 1500);
        }
      });
    });
  });
  document.querySelectorAll('.gwp-copy-slug').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var slug = btn.getAttribute('data-slug');
      copyText(slug).then(function (ok) {
        if (ok) {
          btn.classList.add('gwp-copied');
          var prev = btn.textContent;
          btn.textContent = 'Copied';
          setTimeout(function () {
            btn.classList.remove('gwp-copied');
            btn.textContent = prev;
          }, 1500);
        }
      });
    });
  });

  document.querySelectorAll('.gwp-slug').forEach(function (el) {
    el.addEventListener('click', function () {
      var slug = el.getAttribute('data-slug');
      copyText(slug);
    });
  });
  document.querySelectorAll('.gwp-copy-title').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var title = btn.getAttribute('data-title');
      copyText(title).then(function (ok) {
        if (ok) {
          btn.classList.add('gwp-copied');
          var prev = btn.textContent;
          btn.textContent = 'Copied';
          setTimeout(function () {
            btn.classList.remove('gwp-copied');
            btn.textContent = prev;
          }, 1500);
        }
      });
    });
  });
  var selectAll = document.querySelector('.gwp-select-all');
  if (selectAll) {
    selectAll.addEventListener('change', function () {
      var checks = document.querySelectorAll('.gwp-select');
      checks.forEach(function (c) { c.checked = selectAll.checked; });
    });
  }

  document.querySelectorAll('.gwp-copy-selected').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var checks = document.querySelectorAll('.gwp-select:checked');
      var lines = [];
      checks.forEach(function (c) {
        var code = c.getAttribute('data-code');
        if (code) lines.push(code);
      });
      var text = lines.join('\n');
      copyText(text).then(function (ok) {
        if (ok) {
          btn.classList.add('gwp-copied');
          var prev = btn.textContent;
          btn.textContent = 'Copied';
          setTimeout(function () {
            btn.classList.remove('gwp-copied');
            btn.textContent = prev;
          }, 1500);
        }
      });
    });
  });

  document.querySelectorAll('.gwp-copy-selected-titles').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var checks = document.querySelectorAll('.gwp-select:checked');
      var lines = [];
      checks.forEach(function (c) {
        var title = c.getAttribute('data-title');
        if (title) lines.push(title);
      });
      var text = lines.join('\n');
      copyText(text).then(function (ok) {
        if (ok) {
          btn.classList.add('gwp-copied');
          var prev = btn.textContent;
          btn.textContent = 'Copied';
          setTimeout(function () {
            btn.classList.remove('gwp-copied');
            btn.textContent = prev;
          }, 1500);
        }
      });
    });
  });
});

  document.querySelectorAll('.gwp-copy-selected-titles').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var checks = document.querySelectorAll('.gwp-select:checked');
      var lines = [];
      checks.forEach(function (c) {
        var title = c.getAttribute('data-title');
        if (title) lines.push(title);
      });
      var text = lines.join('\n');
      var ok = copyText(text);
      if (ok) {
        btn.classList.add('gwp-copied');
        var prev = btn.textContent;
        btn.textContent = 'Copied';
        setTimeout(function () {
          btn.classList.remove('gwp-copied');
          btn.textContent = prev;
        }, 1500);
      }
    });
  }); 
