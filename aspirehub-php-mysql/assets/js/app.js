(function () {
  var BASE = window.ASPIREHUB_BASE || '';

  function apiUrl(path) {
    return BASE + '/' + path.replace(/^\/+/, '');
  }

  function showToast(message, variant) {
    var container = document.getElementById('ahToastContainer');
    if (!container || typeof bootstrap === 'undefined') return;
    var el = document.createElement('div');
    var bgClass = variant === 'error' ? 'text-bg-danger' : 'text-bg-dark';
    el.className = 'toast align-items-center border-0 ' + bgClass;
    el.setAttribute('role', 'status');
    el.setAttribute('aria-live', 'polite');

    var row = document.createElement('div');
    row.className = 'd-flex';
    var body = document.createElement('div');
    body.className = 'toast-body small fw-medium';
    body.textContent = message;
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'btn-close btn-close-white me-2 m-auto';
    btn.setAttribute('data-bs-dismiss', 'toast');
    btn.setAttribute('aria-label', 'Close');

    row.appendChild(body);
    row.appendChild(btn);
    el.appendChild(row);
    container.appendChild(el);

    var toast = new bootstrap.Toast(el, { delay: 2600 });
    el.addEventListener('hidden.bs.toast', function () {
      el.remove();
    });
    toast.show();
  }

  window.aspireToast = showToast;

  // Theme Toggle
  function updateThemeIcon() {
    var icon = document.getElementById('themeToggleIcon');
    if (!icon) return;
    var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    icon.className = isDark ? 'bi bi-sun text-warning' : 'bi bi-moon';
  }

  updateThemeIcon();
  var themeBtn = document.getElementById('themeToggleBtn');
  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      var current = document.documentElement.getAttribute('data-theme') || 'light';
      var next = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      try {
        localStorage.setItem('aspirehub_theme', next);
      } catch (e) {}
      updateThemeIcon();
    });
  }

  // Bookmarks Manager (localStorage)
  var STORAGE_KEY = 'aspirehub_php_bookmarks';

  function loadBookmarks() {
    try {
      var raw = localStorage.getItem(STORAGE_KEY);
      var parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  }

  function saveBookmarks(list) {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
    } catch (e) {}
    renderBookmarks();
    syncBookmarkButtons();
  }

  function renderBookmarks() {
    var list = loadBookmarks();
    var badge = document.getElementById('bookmarkCountBadge');
    var container = document.getElementById('bookmarksListContainer');
    var clearBtn = document.getElementById('clearBookmarksBtn');

    if (badge) {
      if (list.length > 0) {
        badge.textContent = String(list.length);
        badge.classList.remove('d-none');
      } else {
        badge.classList.add('d-none');
      }
    }

    if (clearBtn) {
      clearBtn.classList.toggle('d-none', list.length === 0);
    }

    if (!container) return;
    container.innerHTML = '';

    if (list.length === 0) {
      var empty = document.createElement('div');
      empty.className = 'ah-subcard p-4 text-center small ah-text-muted';
      empty.textContent = 'No saved items yet. Click "Save" on any scholarship, guide, AI tool, or article.';
      container.appendChild(empty);
      return;
    }

    list.forEach(function (item) {
      var card = document.createElement('div');
      card.className = 'ah-subcard p-3 d-flex justify-content-between align-items-start gap-2';

      var link = document.createElement('a');
      link.href = item.url;
      link.className = 'text-decoration-none flex-grow-1';
      link.style.color = 'inherit';

      var typeSpan = document.createElement('span');
      typeSpan.className = 'badge-ah-pill mb-1';
      typeSpan.textContent = item.type;

      var titleDiv = document.createElement('div');
      titleDiv.className = 'fw-bold small';
      titleDiv.textContent = item.title;

      var subDiv = document.createElement('div');
      subDiv.className = 'ah-text-muted';
      subDiv.style.fontSize = '0.75rem';
      subDiv.textContent = item.subtitle || '';

      link.appendChild(typeSpan);
      link.appendChild(titleDiv);
      link.appendChild(subDiv);

      var delBtn = document.createElement('button');
      delBtn.type = 'button';
      delBtn.className = 'btn btn-sm btn-outline-secondary border-0';
      delBtn.setAttribute('aria-label', 'Remove bookmark');
      delBtn.innerHTML = '<i class="bi bi-x-lg"></i>';
      delBtn.addEventListener('click', function () {
        saveBookmarks(loadBookmarks().filter(function (b) { return b.id !== item.id; }));
        showToast('Removed from saved bookmarks');
      });

      card.appendChild(link);
      card.appendChild(delBtn);
      container.appendChild(card);
    });
  }

  function syncBookmarkButtons() {
    var list = loadBookmarks();
    var savedIds = {};
    list.forEach(function (b) { savedIds[b.id] = true; });
    document.querySelectorAll('[data-bookmark-btn]').forEach(function (btn) {
      var id = btn.getAttribute('data-id');
      var isSaved = Boolean(savedIds[id]);
      btn.setAttribute('aria-pressed', isSaved ? 'true' : 'false');
      var label = btn.querySelector('[data-bookmark-label]');
      var icon = btn.querySelector('i');
      if (label) label.textContent = isSaved ? 'Saved' : 'Save';
      if (icon) icon.className = isSaved ? 'bi bi-bookmark-fill ah-text-accent' : 'bi bi-bookmark';
    });
  }

  document.addEventListener('click', function (ev) {
    var btn = ev.target.closest('[data-bookmark-btn]');
    if (!btn) return;
    var item = {
      id: btn.getAttribute('data-id'),
      type: btn.getAttribute('data-type') || 'Saved',
      title: btn.getAttribute('data-title') || '',
      subtitle: btn.getAttribute('data-subtitle') || '',
      url: btn.getAttribute('data-url') || window.location.href
    };
    var list = loadBookmarks();
    var exists = list.some(function (b) { return b.id === item.id; });
    if (exists) {
      saveBookmarks(list.filter(function (b) { return b.id !== item.id; }));
      showToast('Removed from bookmarks');
    } else {
      list.unshift(item);
      saveBookmarks(list);
      showToast('Saved to bookmarks');
    }
  });

  var clearBtn = document.getElementById('clearBookmarksBtn');
  if (clearBtn) {
    clearBtn.addEventListener('click', function () {
      saveBookmarks([]);
      showToast('Cleared all bookmarks');
    });
  }

  renderBookmarks();
  syncBookmarkButtons();

  // Global Search Modal (Ctrl+K & live MySQL query)
  var searchModalEl = document.getElementById('globalSearchModal');
  var searchInput = document.getElementById('globalSearchInput');
  var searchResults = document.getElementById('globalSearchResults');
  var searchTimer = null;

  document.addEventListener('keydown', function (e) {
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (searchModalEl && typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(searchModalEl).show();
      }
    }
  });

  if (searchModalEl && searchInput) {
    searchModalEl.addEventListener('shown.bs.modal', function () {
      searchInput.focus();
    });

    searchInput.addEventListener('input', function () {
      var q = searchInput.value.trim();
      clearTimeout(searchTimer);
      if (q.length < 2) {
        searchResults.textContent = 'Start typing at least 2 characters to search across the MySQL database.';
        return;
      }
      searchTimer = setTimeout(function () {
        searchResults.textContent = 'Searching...';
        fetch(apiUrl('api/search.php?q=' + encodeURIComponent(q)))
          .then(function (r) { return r.json(); })
          .then(function (payload) {
            searchResults.innerHTML = '';
            var items = payload.results || [];
            if (items.length === 0) {
              var none = document.createElement('div');
              none.className = 'ah-subcard p-3 small ah-text-muted';
              none.textContent = 'No matching results found for "' + q + '".';
              searchResults.appendChild(none);
              return;
            }
            items.forEach(function (item) {
              var a = document.createElement('a');
              a.href = item.url;
              a.className = 'ah-subcard p-3 text-decoration-none d-flex justify-content-between align-items-center gap-3';
              a.style.color = 'inherit';

              var left = document.createElement('div');
              var badge = document.createElement('span');
              badge.className = 'badge-ah-pill me-2';
              badge.textContent = item.section;
              var title = document.createElement('span');
              title.className = 'fw-bold small';
              title.textContent = item.title;
              var meta = document.createElement('div');
              meta.className = 'ah-text-muted mt-1';
              meta.style.fontSize = '0.75rem';
              meta.textContent = item.subtitle;

              left.appendChild(badge);
              left.appendChild(title);
              left.appendChild(meta);

              var arrow = document.createElement('i');
              arrow.className = 'bi bi-arrow-right ah-text-accent flex-shrink-0';

              a.appendChild(left);
              a.appendChild(arrow);
              searchResults.appendChild(a);
            });
          })
          .catch(function () {
            searchResults.textContent = 'Search unavailable right now.';
          });
      }, 220);
    });
  }

  // Copy Buttons
  document.addEventListener('click', function (ev) {
    var btn = ev.target.closest('[data-copy-text]');
    if (!btn) return;
    var text = btn.getAttribute('data-copy-text') || '';
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () {
        showToast('Copied to clipboard');
      }).catch(function () {
        showToast('Copy unavailable in this browser', 'error');
      });
    }
  });

  // Newsletter Forms (AJAX -> api/newsletter.php -> MySQL)
  document.querySelectorAll('.ah-newsletter-form').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var input = form.querySelector('input[type="email"]');
      var feedback = form.querySelector('.ah-newsletter-feedback');
      var email = input ? input.value.trim() : '';
      if (!email) return;

      fetch(apiUrl('api/newsletter.php'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email: email })
      })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
          if (feedback) {
            feedback.textContent = res.data.message || 'Subscribed!';
            feedback.className = res.ok
              ? 'ah-newsletter-feedback small mt-2 text-success fw-semibold'
              : 'ah-newsletter-feedback small mt-2 text-danger fw-semibold';
          }
          if (res.ok && input) input.value = '';
          showToast(res.data.message || 'Subscribed', res.ok ? 'success' : 'error');
        })
        .catch(function () {
          showToast('Unable to save subscription right now.', 'error');
        });
    });
  });
})();
