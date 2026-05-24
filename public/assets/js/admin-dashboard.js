/**
 * admin-dashboard.js
 * Dashboard enhancements — stat counters, alert auto-dismiss,
 * row animation, date highlight, and REST API Explorer.
 */
(function () {
  'use strict';

  /* ════════════════════════════════════════════════════════
     SECTION 1 — Dashboard UI helpers
  ════════════════════════════════════════════════════════ */

  /* ── Stat counter animation ──────────────────────────── */
  function animateCounter(el) {
    var target = parseInt(el.dataset.target, 10);
    if (isNaN(target)) return;
    var duration  = 900;
    var startTime = performance.now();
    function tick(now) {
      var elapsed  = now - startTime;
      var progress = Math.min(elapsed / duration, 1);
      var eased    = 1 - Math.pow(1 - progress, 3); // ease-out cubic
      el.textContent = Math.round(eased * target).toLocaleString();
      if (progress < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }

  function initCounters() {
    document.querySelectorAll('[data-target]').forEach(animateCounter);
  }

  /* ── Alert auto-dismiss ──────────────────────────────── */
  function initAlerts() {
    document.querySelectorAll('.er-alert[data-auto-dismiss]').forEach(function (alert) {
      var delay = parseInt(alert.dataset.autoDismiss, 10) || 4000;
      setTimeout(function () {
        alert.style.transition = 'opacity .4s ease, transform .4s ease';
        alert.style.opacity    = '0';
        alert.style.transform  = 'translateY(-6px)';
        setTimeout(function () { alert.remove(); }, 420);
      }, delay);
    });
  }

  /* ── Table row staggered entrance ────────────────────── */
  function initTableRows() {
    document.querySelectorAll('.er-table tbody tr').forEach(function (row, i) {
      row.style.opacity    = '0';
      row.style.transform  = 'translateX(-8px)';
      row.style.transition = 'opacity .25s ease, transform .25s ease';
      setTimeout(function () {
        row.style.opacity   = '1';
        row.style.transform = 'translateX(0)';
      }, 280 + i * 55);
    });
  }

  /* ── Highlight today's registrations ─────────────────── */
  function initDateHighlight() {
    var today = new Date().toISOString().slice(0, 10); // "YYYY-MM-DD"
    document.querySelectorAll('.er-table__date').forEach(function (el) {
      if (el.textContent.trim().startsWith(today)) {
        el.style.color      = 'var(--accent)';
        el.style.fontWeight = '800';
      }
    });
  }


  /* ════════════════════════════════════════════════════════
     SECTION 2 — REST API Explorer
  ════════════════════════════════════════════════════════ */

  /* ── Endpoint data ───────────────────────────────────── */
  var API_GROUPS = {
    Auth: [
      {
        m: 'POST', path: '/auth/login', desc: 'Login and get token', auth: 'public',
        body: '{\n  "username": "admin",\n  "password": "secret"\n}',
        response: '{\n  "status": "success",\n  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",\n  "user": {\n    "id": 1,\n    "username": "admin",\n    "role": "admin"\n  }\n}'
      },
      {
        m: 'POST', path: '/auth/register', desc: 'Register new user', auth: 'public',
        body: '{\n  "username": "jdoe",\n  "email": "j@doe.com",\n  "password": "pass123"\n}',
        response: '{\n  "status": "success",\n  "message": "User registered successfully",\n  "user_id": 5\n}'
      },
      {
        m: 'POST', path: '/auth/logout', desc: 'Logout current session', auth: 'token',
        body: '(no body required)',
        response: '{\n  "status": "success",\n  "message": "Logged out successfully"\n}'
      },
      {
        m: 'GET', path: '/auth/me', desc: 'Get current user info', auth: 'token',
        body: '(no body)',
        response: '{\n  "id": 1,\n  "username": "admin",\n  "email": "admin@site.com",\n  "role": "admin",\n  "created_at": "2025-01-01 00:00:00"\n}'
      }
    ],
    Users: [
      {
        m: 'GET', path: '/admin/users', desc: 'List all users', auth: 'admin',
        body: '(no body)\nOptional query params: ?page=1&limit=20&search=john',
        response: '{\n  "data": [\n    { "id": 1, "username": "jdoe", "email": "j@d.com", "role": "user", "created_at": "2025-01-10" }\n  ],\n  "total": 42,\n  "page": 1,\n  "limit": 20\n}'
      },
      {
        m: 'GET', path: '/admin/users/{id}', desc: 'Get user by ID', auth: 'admin',
        body: '(no body)',
        response: '{\n  "id": 3,\n  "username": "jdoe",\n  "email": "j@d.com",\n  "role": "user",\n  "created_at": "2025-01-10 08:32:00"\n}'
      },
      {
        m: 'POST', path: '/admin/users', desc: 'Create new user', auth: 'admin',
        body: '{\n  "username": "newuser",\n  "email": "n@site.com",\n  "password": "pass123",\n  "role": "user"\n}',
        response: '{\n  "status": "success",\n  "message": "User created successfully",\n  "id": 8\n}'
      },
      {
        m: 'PUT', path: '/admin/users/{id}', desc: 'Update user', auth: 'admin',
        body: '{\n  "email": "updated@site.com",\n  "role": "admin"\n}',
        response: '{\n  "status": "success",\n  "message": "User updated successfully"\n}'
      },
      {
        m: 'DELETE', path: '/admin/users/{id}', desc: 'Delete user', auth: 'admin',
        body: '(no body)',
        response: '{\n  "status": "success",\n  "message": "User deleted successfully"\n}'
      }
    ],
    Events: [
      {
        m: 'GET', path: '/admin/events', desc: 'List all events', auth: 'admin',
        body: '(no body)\nOptional: ?page=1&limit=20&status=active&category_id=2',
        response: '{\n  "data": [\n    {\n      "id": 1,\n      "title": "Tech Summit",\n      "event_date": "2025-06-10",\n      "capacity": 200,\n      "status": "active",\n      "category_name": "Technology"\n    }\n  ],\n  "total": 12\n}'
      },
      {
        m: 'GET', path: '/admin/events/{id}', desc: 'Get event by ID', auth: 'admin',
        body: '(no body)',
        response: '{\n  "id": 1,\n  "title": "Tech Summit",\n  "description": "Annual technology summit",\n  "event_date": "2025-06-10",\n  "location": "Manila",\n  "capacity": 200,\n  "category_id": 2,\n  "status": "active",\n  "created_at": "2025-04-01 10:00:00"\n}'
      },
      {
        m: 'POST', path: '/admin/events', desc: 'Create new event', auth: 'admin',
        body: '{\n  "title": "New Event",\n  "description": "Event description here",\n  "event_date": "2025-07-01",\n  "location": "BGC, Taguig",\n  "capacity": 100,\n  "category_id": 1,\n  "status": "active"\n}',
        response: '{\n  "status": "success",\n  "message": "Event created successfully",\n  "id": 13\n}'
      },
      {
        m: 'PUT', path: '/admin/events/{id}', desc: 'Update event', auth: 'admin',
        body: '{\n  "title": "Updated Event Title",\n  "capacity": 150,\n  "status": "active"\n}',
        response: '{\n  "status": "success",\n  "message": "Event updated successfully"\n}'
      },
      {
        m: 'DELETE', path: '/admin/events/{id}', desc: 'Delete event', auth: 'admin',
        body: '(no body)',
        response: '{\n  "status": "success",\n  "message": "Event deleted successfully"\n}'
      }
    ],
    Registrations: [
      {
        m: 'GET', path: '/admin/registrations', desc: 'List all registrations', auth: 'admin',
        body: '(no body)\nOptional: ?event_id=1&status=confirmed&page=1',
        response: '{\n  "data": [\n    {\n      "id": 1,\n      "user_id": 2,\n      "event_id": 1,\n      "username": "jdoe",\n      "event_title": "Tech Summit",\n      "status": "confirmed",\n      "registration_date": "2025-05-01"\n    }\n  ],\n  "total": 87\n}'
      },
      {
        m: 'GET', path: '/admin/registrations/{id}', desc: 'Get registration by ID', auth: 'admin',
        body: '(no body)',
        response: '{\n  "id": 5,\n  "user_id": 2,\n  "event_id": 1,\n  "username": "jdoe",\n  "event_title": "Tech Summit",\n  "status": "pending",\n  "registration_date": "2025-05-10 14:22:00"\n}'
      },
      {
        m: 'PUT', path: '/admin/registrations/{id}/status', desc: 'Update registration status', auth: 'admin',
        body: '{\n  "status": "confirmed"\n}\n// status: confirmed | pending | cancelled',
        response: '{\n  "status": "success",\n  "message": "Registration status updated"\n}'
      },
      {
        m: 'DELETE', path: '/admin/registrations/{id}', desc: 'Delete registration', auth: 'admin',
        body: '(no body)',
        response: '{\n  "status": "success",\n  "message": "Registration deleted successfully"\n}'
      }
    ],
    Categories: [
      {
        m: 'GET', path: '/admin/categories', desc: 'List all categories', auth: 'admin',
        body: '(no body)',
        response: '{\n  "data": [\n    { "id": 1, "name": "Technology", "events_count": 5 },\n    { "id": 2, "name": "Sports", "events_count": 3 }\n  ]\n}'
      },
      {
        m: 'POST', path: '/admin/categories', desc: 'Create category', auth: 'admin',
        body: '{\n  "name": "Music"\n}',
        response: '{\n  "status": "success",\n  "message": "Category created successfully",\n  "id": 6\n}'
      },
      {
        m: 'PUT', path: '/admin/categories/{id}', desc: 'Update category', auth: 'admin',
        body: '{\n  "name": "Updated Category Name"\n}',
        response: '{\n  "status": "success",\n  "message": "Category updated successfully"\n}'
      },
      {
        m: 'DELETE', path: '/admin/categories/{id}', desc: 'Delete category', auth: 'admin',
        body: '(no body)',
        response: '{\n  "status": "success",\n  "message": "Category deleted successfully"\n}'
      }
    ],
    Reports: [
      {
        m: 'GET', path: '/admin/reports/events', desc: 'Events summary report', auth: 'admin',
        body: '(no body)\nOptional: ?from=2025-01-01&to=2025-12-31&category_id=1',
        response: '{\n  "total_events": 12,\n  "active": 8,\n  "inactive": 3,\n  "cancelled": 1,\n  "by_category": [\n    { "category": "Technology", "count": 5 },\n    { "category": "Sports", "count": 3 }\n  ],\n  "by_month": [\n    { "month": "2025-05", "count": 2 }\n  ]\n}'
      },
      {
        m: 'GET', path: '/admin/reports/registrations', desc: 'Registrations summary report', auth: 'admin',
        body: '(no body)\nOptional: ?event_id=1&from=2025-01-01&to=2025-12-31',
        response: '{\n  "total": 87,\n  "confirmed": 60,\n  "pending": 20,\n  "cancelled": 7,\n  "conversion_rate": "68.97%",\n  "by_event": [\n    { "event_id": 1, "title": "Tech Summit", "registrations": 45, "confirmed": 38 }\n  ]\n}'
      }
    ]
  };

  /* ── Explorer state ──────────────────────────────────── */
  var activeGroup  = 'Auth';
  var openEpIndex  = null;
  var explorerOpen = false;

  /* ── Public API (called from PHP inline onclick) ─────── */
  window.apiExplorerOpen   = function () { if (!explorerOpen) _openExplorer(); };
  window.apiExplorerToggle = function () { explorerOpen ? _closeExplorer() : _openExplorer(); };
  window.apiSetGroup       = function (group) { activeGroup = group; openEpIndex = null; _render(); };
  window.apiToggleEp       = function (i) { openEpIndex = (openEpIndex === i) ? null : i; _renderList(); };
  window.apiCopy           = function (btn, i, field) {
    var text = API_GROUPS[activeGroup][i][field];
    navigator.clipboard.writeText(text).then(function () {
      btn.textContent = 'Copied!';
      setTimeout(function () { btn.textContent = 'Copy'; }, 1500);
    }).catch(function () {
      btn.textContent = 'Error';
      setTimeout(function () { btn.textContent = 'Copy'; }, 1500);
    });
  };

  /* ── Open / Close ────────────────────────────────────── */
  function _openExplorer() {
    explorerOpen = true;
    var body      = document.getElementById('apiExplorerBody');
    var label     = document.getElementById('apiToggleLabel');
    var icon      = document.getElementById('apiToggleIcon');
    if (body)  body.style.display  = 'block';
    if (label) label.textContent   = 'Hide Explorer';
    if (icon)  icon.style.transform = 'rotate(180deg)';
    _render();
  }

  function _closeExplorer() {
    explorerOpen = false;
    var body  = document.getElementById('apiExplorerBody');
    var label = document.getElementById('apiToggleLabel');
    var icon  = document.getElementById('apiToggleIcon');
    if (body)  body.style.display   = 'none';
    if (label) label.textContent    = 'Show Explorer';
    if (icon)  icon.style.transform = 'rotate(0deg)';
  }

  /* ── Render tabs + list ──────────────────────────────── */
  function _render() {
    _renderTabs();
    _renderList();
  }

  function _renderTabs() {
    var container = document.getElementById('apiTabs');
    if (!container) return;
    container.innerHTML = Object.keys(API_GROUPS).map(function (g) {
      var count    = API_GROUPS[g].length;
      var isActive = (g === activeGroup);
      return '<button class="api-tab' + (isActive ? ' active' : '') + '" onclick="apiSetGroup(\'' + g + '\')">' +
        g + ' <span style="opacity:.55;font-weight:700;">(' + count + ')</span></button>';
    }).join('');
  }

  function _renderList() {
    var container = document.getElementById('apiEpList');
    if (!container) return;
    var eps  = API_GROUPS[activeGroup];
    var html = '';

    eps.forEach(function (ep, i) {
      var mc        = 'api-method--' + ep.m.toLowerCase();
      var authClass = 'api-ep-auth--' + ep.auth;
      var authLabel = ep.auth === 'public' ? 'Public' : ep.auth === 'token' ? 'Token' : 'Admin';
      var isOpen    = (openEpIndex === i);

      html += '<div class="api-ep">';

      // ── Row ──
      html += '<div class="api-ep-row" onclick="apiToggleEp(' + i + ')">';
      html += '<span class="api-method ' + mc + '">' + ep.m + '</span>';
      html += '<span class="api-ep-path">/api/v1' + _esc(ep.path) + '</span>';
      html += '<span class="api-ep-desc">' + _esc(ep.desc) + '</span>';
      html += '<span class="api-ep-auth ' + authClass + '">' + authLabel + '</span>';
      html += '<svg class="api-ep-chevron' + (isOpen ? ' open' : '') +
        '" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">' +
        '<polyline points="9 18 15 12 9 6"/></svg>';
      html += '</div>';

      // ── Detail panel ──
      if (isOpen) {
        html += '<div class="api-ep-detail open">';
        html += '<div class="api-detail-grid">';

        // Request
        html += '<div class="api-detail-block">';
        html += '<div class="api-detail-label">Request body' +
          '<button class="api-copy-btn" onclick="apiCopy(this,' + i + ',\'body\')">Copy</button></div>';
        html += '<pre class="api-pre">' + _esc(ep.body) + '</pre>';
        html += '</div>';

        // Response
        html += '<div class="api-detail-block">';
        html += '<div class="api-detail-label">Response example' +
          '<button class="api-copy-btn" onclick="apiCopy(this,' + i + ',\'response\')">Copy</button></div>';
        html += '<pre class="api-pre">' + _esc(ep.response) + '</pre>';
        html += '</div>';

        html += '</div>'; // grid
        html += '</div>'; // detail
      }

      html += '</div>'; // ep
    });

    if (!html) {
      html = '<div class="api-empty">No endpoints in this group.</div>';
    }
    container.innerHTML = html;
  }

  /* ── HTML escape utility ─────────────────────────────── */
  function _esc(str) {
    return String(str)
      .replace(/&/g,  '&amp;')
      .replace(/</g,  '&lt;')
      .replace(/>/g,  '&gt;')
      .replace(/"/g,  '&quot;');
  }


  /* ════════════════════════════════════════════════════════
     Boot — run everything on DOMContentLoaded
  ════════════════════════════════════════════════════════ */
  document.addEventListener('DOMContentLoaded', function () {
    initCounters();
    initAlerts();
    initTableRows();
    initDateHighlight();
    /* Explorer renders lazily on first open — no init needed */
  });

})();