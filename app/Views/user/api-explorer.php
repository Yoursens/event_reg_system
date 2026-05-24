<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>API Explorer | Event Reg</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&family=DM+Mono:wght@300;400;500&display=swap">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --ink:       #1a1a18;
      --ink-mid:   #4a4a45;
      --ink-faint: #9a9a90;
      --paper:     #faf9f5;
      --paper-2:   #f3f1ea;
      --rule:      #e2ded4;
      --accent:    #C0392B;
      --teal:      #1A6E6E;
      --gold:      #B08D3A;
      --blue:      #185FA5;
      --green:     #27500A;
      --mono:      'DM Mono', 'Fira Mono', monospace;
      --sans:      'DM Sans', sans-serif;
      --serif:     'Playfair Display', Georgia, serif;
    }
    html, body { height: 100%; }
    body { font-family: var(--sans); background: var(--paper); color: var(--ink); min-height: 100vh; display: flex; flex-direction: column; }

    /* ── MASTHEAD ── */
    .er-masthead {
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 2rem; height: 56px; background: var(--ink); color: #fff;
      position: sticky; top: 0; z-index: 100; border-bottom: 3px solid var(--accent);
    }
    .er-masthead-left { display: flex; align-items: center; gap: 12px; }
    .er-logo-mark { width: 32px; height: 32px; background: var(--accent); display: flex; align-items: center; justify-content: center; border-radius: 4px; font-size: 16px; color: #fff; }
    .er-pub-name  { font-family: var(--serif); font-size: 15px; font-weight: 700; color: #fff; line-height: 1.1; }
    .er-pub-edition { font-size: 9px; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(255,255,255,0.5); }
    .er-masthead-nav { display: flex; align-items: center; gap: 4px; }
    .er-nav-item { display: flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: 400; color: rgba(255,255,255,0.75); text-decoration: none; transition: background 0.15s, color 0.15s; }
    .er-nav-item:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .er-nav-item.active { background: rgba(255,255,255,0.15); color: #fff; }
    .er-nav-item.logout { color: rgba(255,255,255,0.5); }
    .er-nav-item.logout:hover { color: var(--accent); background: rgba(192,57,43,0.15); }
    .er-nav-item i { font-size: 15px; }

    /* ── PAGE HEADER ── */
    .er-page-header { display: flex; align-items: flex-end; justify-content: space-between; padding: 2rem 2rem 1.5rem; border-bottom: 1px solid var(--rule); background: var(--paper); }
    .er-issue-label { font-size: 10px; letter-spacing: 0.14em; text-transform: uppercase; color: var(--accent); margin-bottom: 4px; }
    .er-headline { font-family: var(--serif); font-size: clamp(28px,4vw,42px); font-weight: 900; line-height: 1.05; color: var(--ink); }
    .er-headline em { font-style: italic; color: var(--accent); }
    .er-dateline { font-size: 11px; color: var(--ink-faint); text-align: right; line-height: 1.6; }

    /* ── EXPLORER LAYOUT ── */
    .explorer-wrap { display: flex; flex: 1; gap: 0; padding: 1.5rem 2rem; min-height: 0; }

    /* ── SIDEBAR ── */
    .api-sidebar { width: 230px; min-width: 230px; background: #fff; border: 1px solid var(--rule); border-radius: 6px 0 0 6px; overflow-y: auto; max-height: calc(100vh - 180px); position: sticky; top: 72px; }
    .sidebar-section { padding: 6px 0; border-bottom: 1px solid var(--rule); }
    .sidebar-section:last-child { border-bottom: none; }
    .sidebar-heading { font-size: 9px; font-weight: 500; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ink-faint); padding: 8px 14px 4px; font-family: var(--sans); }
    .ep-item { display: flex; align-items: center; gap: 8px; padding: 6px 14px; cursor: pointer; border-left: 2px solid transparent; transition: background 0.1s; }
    .ep-item:hover { background: var(--paper-2); }
    .ep-item.active { background: var(--paper-2); border-left-color: var(--blue); }
    .ep-item.active .ep-label { color: var(--ink); font-weight: 500; }
    .method-pill { font-size: 8px; font-weight: 500; padding: 2px 5px; border-radius: 3px; min-width: 30px; text-align: center; letter-spacing: 0.04em; font-family: var(--mono); }
    .m-get  { background: #E6F1FB; color: #0C447C; }
    .m-post { background: #EAF3DE; color: #27500A; }
    .m-put  { background: #FAEEDA; color: #633806; }
    .m-del  { background: #FCEBEB; color: #791F1F; }
    .ep-label { font-size: 11px; color: var(--ink-mid); font-family: var(--mono); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    /* ── MAIN PANEL ── */
    .api-main { flex: 1; background: #fff; border: 1px solid var(--rule); border-left: none; border-radius: 0 6px 6px 0; display: flex; flex-direction: column; min-height: 600px; overflow: hidden; }

    /* ── URL BAR ── */
    .req-area { padding: 14px 18px 0; border-bottom: 1px solid var(--rule); flex-shrink: 0; }
    .ep-desc-banner { font-size: 11px; color: var(--ink-faint); margin-bottom: 10px; display: flex; align-items: center; gap: 6px; }
    .url-row { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
    .method-badge { font-size: 10px; font-weight: 500; padding: 6px 10px; border-radius: 4px; font-family: var(--mono); min-width: 54px; text-align: center; white-space: nowrap; }

    /* Editable URL bar with segment highlighting */
    .url-bar-wrap { flex: 1; display: flex; align-items: center; border: 1px solid var(--rule); border-radius: 4px; background: var(--paper); overflow: hidden; transition: border-color 0.15s; }
    .url-bar-wrap:focus-within { border-color: var(--blue); }
    .url-base-prefix { font-family: var(--mono); font-size: 11px; color: var(--ink-faint); padding: 7px 0 7px 10px; white-space: nowrap; user-select: none; flex-shrink: 0; }
    .url-path-input { flex: 1; font-family: var(--mono); font-size: 12px; padding: 7px 10px; border: none; background: transparent; color: var(--ink); outline: none; min-width: 0; }

    /* Path param inputs inline */
    .path-params-strip { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; margin-bottom: 8px; min-height: 0; }
    .path-param-group { display: flex; align-items: center; gap: 4px; background: var(--paper-2); border: 1px solid var(--rule); border-radius: 4px; padding: 2px 6px 2px 8px; }
    .path-param-name { font-family: var(--mono); font-size: 10px; color: var(--gold); white-space: nowrap; }
    .path-param-input { font-family: var(--mono); font-size: 11px; width: 64px; border: none; background: transparent; outline: none; color: var(--ink); padding: 2px 0; }
    .path-param-input::placeholder { color: var(--rule); }
    .path-param-input:focus { border-bottom: 1px solid var(--blue); }

    .send-btn { background: var(--blue); color: #fff; border: none; padding: 7px 18px; border-radius: 4px; font-size: 12px; font-weight: 500; cursor: pointer; font-family: var(--sans); display: flex; align-items: center; gap: 6px; transition: background 0.15s; white-space: nowrap; }
    .send-btn:hover:not(:disabled) { background: #0C447C; }
    .send-btn:disabled { background: var(--rule); color: var(--ink-faint); cursor: not-allowed; }
    .send-btn.loading { background: #0C447C; }

    /* ── TABS ── */
    .req-tabs { display: flex; border-bottom: 1px solid var(--rule); }
    .req-tab { font-size: 11px; font-family: var(--sans); padding: 8px 14px; cursor: pointer; border-bottom: 2px solid transparent; color: var(--ink-faint); background: none; border-top: none; border-left: none; border-right: none; transition: color 0.1s; margin-bottom: -1px; }
    .req-tab:hover { color: var(--ink); }
    .req-tab.active { color: var(--blue); border-bottom-color: var(--blue); }
    .req-tab .tab-badge { font-size: 8px; background: var(--blue); color: #fff; border-radius: 8px; padding: 1px 5px; margin-left: 4px; vertical-align: middle; display: none; }
    .req-tab .tab-badge.show { display: inline; }
    .tab-pane { display: none; padding: 10px 18px; }
    .tab-pane.active { display: block; }

    /* ── PARAMS ── */
    .param-row { display: flex; gap: 6px; margin-bottom: 6px; align-items: center; }
    .param-key, .param-val { font-size: 11px; padding: 5px 8px; font-family: var(--mono); border: 1px solid var(--rule); border-radius: 4px; background: var(--paper); color: var(--ink); outline: none; }
    .param-key { width: 120px; }
    .param-val { flex: 1; }
    .param-key:focus, .param-val:focus { border-color: var(--blue); }
    .param-rm-btn { background: none; border: none; cursor: pointer; color: var(--ink-faint); font-size: 14px; padding: 2px 4px; border-radius: 3px; transition: color 0.1s; }
    .param-rm-btn:hover { color: var(--accent); }
    .add-param-btn { font-size: 11px; color: var(--blue); background: none; border: none; cursor: pointer; font-family: var(--sans); display: flex; align-items: center; gap: 4px; padding: 2px 0; }
    .add-param-btn:hover { color: #0C447C; }
    .param-empty { font-size: 11px; color: var(--ink-faint); font-style: italic; margin-bottom: 6px; }

    /* ── BODY ── */
    .body-toolbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
    .body-format-btn { font-size: 10px; background: none; border: 1px solid var(--rule); border-radius: 3px; padding: 2px 8px; cursor: pointer; color: var(--ink-mid); font-family: var(--sans); }
    .body-format-btn:hover { border-color: var(--blue); color: var(--blue); }
    .body-editor { width: 100%; font-family: var(--mono); font-size: 11px; min-height: 100px; padding: 10px; border: 1px solid var(--rule); border-radius: 4px; background: var(--paper); color: var(--ink); resize: vertical; outline: none; line-height: 1.6; }
    .body-editor:focus { border-color: var(--blue); }
    .body-error { font-size: 10px; color: var(--accent); margin-top: 4px; min-height: 14px; }

    /* ── AUTH ── */
    .token-row { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }
    .token-label { font-size: 10px; color: var(--ink-faint); white-space: nowrap; }
    .token-input { flex: 1; font-family: var(--mono); font-size: 11px; padding: 6px 10px; border: 1px solid var(--rule); border-radius: 4px; background: var(--paper); color: var(--ink); outline: none; }
    .token-input:focus { border-color: var(--blue); }
    .token-toggle { background: none; border: 1px solid var(--rule); border-radius: 4px; padding: 5px 8px; cursor: pointer; color: var(--ink-faint); font-size: 14px; transition: border-color 0.15s; }
    .token-toggle:hover { border-color: var(--blue); color: var(--blue); }
    .token-actions { display: flex; gap: 8px; margin-top: 4px; }
    .token-clear-btn { font-size: 10px; background: none; border: 1px solid var(--rule); border-radius: 3px; padding: 2px 8px; cursor: pointer; color: var(--ink-faint); font-family: var(--sans); }
    .token-clear-btn:hover { color: var(--accent); border-color: var(--accent); }
    .token-hint { font-size: 10px; color: var(--ink-faint); line-height: 1.6; margin-top: 8px; padding: 8px 10px; background: var(--paper-2); border-radius: 4px; border-left: 2px solid var(--gold); }
    .token-set-indicator { display: none; font-size: 10px; color: var(--green); align-items: center; gap: 4px; }
    .token-set-indicator.show { display: flex; }

    /* ── RESPONSE ── */
    .resp-area { flex: 1; display: flex; flex-direction: column; overflow: hidden; min-height: 0; }
    .resp-header { display: flex; align-items: center; gap: 10px; padding: 8px 18px; border-bottom: 1px solid var(--rule); font-size: 11px; background: var(--paper-2); flex-shrink: 0; flex-wrap: wrap; }
    .resp-label { font-size: 10px; letter-spacing: 0.08em; text-transform: uppercase; color: var(--ink-faint); }
    .status-badge { font-size: 10px; font-weight: 500; padding: 2px 8px; border-radius: 3px; font-family: var(--mono); }
    .s-2xx { background: #EAF3DE; color: #27500A; }
    .s-4xx { background: #FAEEDA; color: #633806; }
    .s-5xx { background: #FCEBEB; color: #791F1F; }
    .resp-meta { display: flex; align-items: center; gap: 8px; margin-left: auto; }
    .resp-time, .resp-size { color: var(--ink-faint); font-size: 10px; }
    .resp-view-tabs { display: flex; gap: 2px; }
    .resp-view-btn { font-size: 10px; background: none; border: 1px solid var(--rule); border-radius: 3px; padding: 2px 8px; cursor: pointer; color: var(--ink-faint); font-family: var(--sans); transition: all 0.1s; }
    .resp-view-btn.active { background: var(--blue); color: #fff; border-color: var(--blue); }
    .copy-resp-btn { background: none; border: 1px solid var(--rule); border-radius: 3px; padding: 2px 8px; cursor: pointer; font-size: 10px; color: var(--ink-faint); font-family: var(--sans); display: flex; align-items: center; gap: 4px; transition: all 0.1s; }
    .copy-resp-btn:hover { color: var(--ink); border-color: var(--ink-mid); }
    .resp-body-wrap { flex: 1; overflow-y: auto; padding: 14px 18px; }
    .resp-pre { font-family: var(--mono); font-size: 11px; line-height: 1.7; color: var(--ink); white-space: pre-wrap; word-break: break-all; }
    .json-key  { color: #185FA5; }
    .json-str  { color: #3B6D11; }
    .json-num  { color: #BA7517; }
    .json-bool { color: #993556; }
    .json-null { color: var(--ink-faint); }

    /* Placeholder */
    .resp-placeholder { flex: 1; display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 10px; color: var(--ink-faint); font-family: var(--sans); }
    .resp-placeholder i { font-size: 36px; color: var(--rule); }
    .resp-placeholder p { font-size: 12px; color: var(--ink-faint); }
    .resp-placeholder kbd { font-size: 10px; background: var(--paper-2); border: 1px solid var(--rule); border-radius: 3px; padding: 1px 5px; color: var(--ink-mid); font-family: var(--mono); }

    /* ── HISTORY ── */
    .history-panel { border-top: 1px solid var(--rule); flex-shrink: 0; background: var(--paper-2); }
    .history-toggle { display: flex; align-items: center; gap: 6px; padding: 6px 18px; cursor: pointer; font-size: 10px; letter-spacing: 0.08em; text-transform: uppercase; color: var(--ink-faint); user-select: none; border: none; background: none; width: 100%; text-align: left; }
    .history-toggle:hover { color: var(--ink); }
    .history-list { display: none; max-height: 140px; overflow-y: auto; border-top: 1px solid var(--rule); }
    .history-list.open { display: block; }
    .history-item { display: flex; align-items: center; gap: 8px; padding: 5px 18px; cursor: pointer; font-size: 11px; border-bottom: 1px solid var(--rule); transition: background 0.1s; }
    .history-item:last-child { border-bottom: none; }
    .history-item:hover { background: #fff; }
    .history-item .h-method { font-family: var(--mono); font-size: 9px; font-weight: 500; padding: 1px 5px; border-radius: 2px; flex-shrink: 0; }
    .history-item .h-path { font-family: var(--mono); font-size: 11px; color: var(--ink); flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .history-item .h-status { font-family: var(--mono); font-size: 9px; padding: 1px 5px; border-radius: 2px; flex-shrink: 0; }
    .history-item .h-time { font-size: 9px; color: var(--ink-faint); flex-shrink: 0; }
    .history-clear { font-size: 10px; background: none; border: none; color: var(--ink-faint); cursor: pointer; padding: 4px 18px; display: block; width: 100%; text-align: right; }
    .history-clear:hover { color: var(--accent); }
    .history-empty { font-size: 11px; color: var(--ink-faint); padding: 10px 18px; font-style: italic; }

    /* Footer */
    .er-footer { text-align: center; padding: 1rem 2rem; border-top: 1px solid var(--rule); font-size: 11px; color: var(--ink-faint); }

    /* Scrollbars */
    .api-sidebar::-webkit-scrollbar,
    .resp-body-wrap::-webkit-scrollbar,
    .history-list::-webkit-scrollbar { width: 4px; }
    .api-sidebar::-webkit-scrollbar-thumb,
    .resp-body-wrap::-webkit-scrollbar-thumb,
    .history-list::-webkit-scrollbar-thumb { background: var(--rule); border-radius: 2px; }

    @media (max-width: 768px) {
      .explorer-wrap { flex-direction: column; padding: 1rem; }
      .api-sidebar { width: 100%; min-width: 100%; border-radius: 6px; max-height: 240px; position: static; }
      .api-main { border-left: 1px solid var(--rule); border-radius: 6px; margin-top: 12px; }
      .er-masthead-nav span { display: none; }
    }
  </style>
</head>
<body>

<!-- ══ MASTHEAD ══ -->
<nav class="er-masthead" role="navigation" aria-label="Main navigation">
  <div class="er-masthead-left">
    <div class="er-logo-mark"><i class="ti ti-api" aria-hidden="true"></i></div>
    <div>
      <div class="er-pub-name">Event Reg</div>
      <div class="er-pub-edition">API Explorer</div>
    </div>
  </div>
  <div class="er-masthead-nav">
    <a href="<?= site_url('user/dashboard') ?>" class="er-nav-item"><i class="ti ti-layout-grid"></i><span>Dashboard</span></a>
    <a href="<?= site_url('user/events') ?>" class="er-nav-item"><i class="ti ti-calendar-event"></i><span>Browse</span></a>
    <a href="<?= site_url('user/registrations') ?>" class="er-nav-item"><i class="ti ti-ticket"></i><span>My Registrations</span></a>
    <a href="<?= site_url('user/api-explorer') ?>" class="er-nav-item active"><i class="ti ti-api"></i><span>API Explorer</span></a>
    <a href="<?= site_url('auth/logout') ?>" class="er-nav-item logout"><i class="ti ti-logout"></i><span>Logout</span></a>
  </div>
</nav>

<!-- ══ PAGE HEADER ══ -->
<header class="er-page-header">
  <div>
    <div class="er-issue-label">Developer Tools</div>
    <h1 class="er-headline">REST API<br><em>Explorer</em></h1>
  </div>
  <div class="er-dateline">
    <?= date('l, F j, Y') ?><br>
    Logged in as <?= esc(session()->get('user_name') ?? 'User') ?>
  </div>
</header>

<!-- ══ FLASH ══ -->
<div class="er-flash-zone" style="padding:0 2rem">
  <?php if (session()->getFlashdata('success')): ?>
    <div class="er-flash success" role="alert" style="display:flex;align-items:center;gap:10px;padding:10px 16px;margin-top:12px;border-radius:4px;font-size:13px;background:#EAF3DE;color:#27500A;border-left:3px solid #3B6D11;">
      <i class="ti ti-circle-check"></i><?= esc(session()->getFlashdata('success')) ?>
    </div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="er-flash error" role="alert" style="display:flex;align-items:center;gap:10px;padding:10px 16px;margin-top:12px;border-radius:4px;font-size:13px;background:#FCEBEB;color:#791F1F;border-left:3px solid #C0392B;">
      <i class="ti ti-alert-circle"></i><?= esc(session()->getFlashdata('error')) ?>
    </div>
  <?php endif; ?>
</div>

<!-- ══ EXPLORER ══ -->
<div class="explorer-wrap">

  <!-- ── SIDEBAR ── -->
  <nav class="api-sidebar" aria-label="API Endpoints">

    <div class="sidebar-section">
      <div class="sidebar-heading">Auth</div>
      <div class="ep-item" tabindex="0"
           data-method="POST" data-path="/api/v1/auth/login"
           data-body='{"email":"student@test.com","password":"password"}'
           data-desc="Authenticate and receive a Bearer token. Token is auto-saved on success.">
        <span class="method-pill m-post">POST</span><span class="ep-label">/auth/login</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="POST" data-path="/api/v1/auth/register"
           data-body='{"name":"Juan dela Cruz","email":"juan@example.com","password":"password123","confirm_password":"password123"}'
           data-desc="Register a new user account. Role defaults to user.">
        <span class="method-pill m-post">POST</span><span class="ep-label">/auth/register</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/auth/me"
           data-auth="true"
           data-desc="Return the currently authenticated user's profile from the Bearer token.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/auth/me</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="POST" data-path="/api/v1/auth/logout"
           data-auth="true" data-body='{}'
           data-desc="Invalidate the current session and Bearer token.">
        <span class="method-pill m-post">POST</span><span class="ep-label">/auth/logout</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">User — Profile</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/user/dashboard"
           data-auth="true"
           data-desc="Return summary stats for the authenticated user's dashboard.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/user/dashboard</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/user/profile"
           data-auth="true"
           data-desc="Return the authenticated user's full profile. Password hash is stripped.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/user/profile</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="PUT" data-path="/api/v1/user/profile"
           data-auth="true"
           data-body='{"full_name":"John Doe","email":"student@test.com"}'
           data-desc="Update the authenticated user's name and/or email address.">
        <span class="method-pill m-put">PUT</span><span class="ep-label">/user/profile</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="PUT" data-path="/api/v1/user/password"
           data-auth="true"
           data-body='{"current_password":"password","new_password":"newpass123","confirm_password":"newpass123"}'
           data-desc="Change the authenticated user's password. Requires current password for verification.">
        <span class="method-pill m-put">PUT</span><span class="ep-label">/user/password</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">User — Events</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/user/events"
           data-auth="true"
           data-params='[["status","scheduled"],["q",""],["page","1"],["per_page","10"]]'
           data-desc="List all available events. Filter by status or keyword. Includes slot availability.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/user/events</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/user/events/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-desc="Get full details for a single event including slot availability and your registration status.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/user/events/{id}</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">User — Registrations</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/user/registrations"
           data-auth="true"
           data-params='[["page","1"],["per_page","10"],["status",""]]'
           data-desc="List all registrations belonging to the authenticated user, newest first.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/user/registrations</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="POST" data-path="/api/v1/user/registrations"
           data-auth="true"
           data-body='{"event_id":1}'
           data-desc="Register the authenticated user for an event. Returns 409 if full or already registered.">
        <span class="method-pill m-post">POST</span><span class="ep-label">/user/registrations</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/user/registrations/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-desc="Get full details of a single registration. Users can only view their own.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/user/registrations/{id}</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="DELETE" data-path="/api/v1/user/registrations/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-desc="Cancel and permanently remove a registration. Only the owning user can delete.">
        <span class="method-pill m-del">DEL</span><span class="ep-label">/user/registrations/{id}</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">Public</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/events"
           data-params='[["status","scheduled"],["q",""],["page","1"],["per_page","15"]]'
           data-desc="List all events — public endpoint, no authentication required.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/events</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/events/{id}"
           data-path-params='["id"]'
           data-desc="Get a single event with slot stats — public, no auth required.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/events/{id}</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/categories"
           data-desc="List all event categories — public, no auth required.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/categories</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">Admin — Dashboard</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/dashboard"
           data-auth="true"
           data-desc="System-wide summary metrics. Requires admin role.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/dashboard</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/stats"
           data-auth="true"
           data-desc="Global event and registration statistics. Requires admin role.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/stats</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">Admin — Users</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/users"
           data-auth="true"
           data-params='[["q",""],["role",""],["page","1"],["per_page","15"]]'
           data-desc="List all users. Filter by name/email or role. Admin only.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/users</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/users/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-desc="Get a single user record with registration count. Admin only.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/users/{id}</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="POST" data-path="/api/v1/admin/users"
           data-auth="true"
           data-body='{"name":"New User","email":"newuser@example.com","password":"password123","role":"user"}'
           data-desc="Create a new user. Role must be user or admin.">
        <span class="method-pill m-post">POST</span><span class="ep-label">/admin/users</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="PUT" data-path="/api/v1/admin/users/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-body='{"name":"Updated Name","email":"updated@example.com","role":"user"}'
           data-desc="Update a user's name, email, or role. Admin only.">
        <span class="method-pill m-put">PUT</span><span class="ep-label">/admin/users/{id}</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="DELETE" data-path="/api/v1/admin/users/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-desc="Delete a user account. Cannot delete your own account.">
        <span class="method-pill m-del">DEL</span><span class="ep-label">/admin/users/{id}</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">Admin — Events</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/events"
           data-auth="true"
           data-params='[["q",""],["status",""],["category_id",""],["page","1"]]'
           data-desc="List all events with registration counts. Full admin view.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/events</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/events/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-desc="Get full event details with attendee registration count. Admin only.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/events/{id}</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="POST" data-path="/api/v1/admin/events"
           data-auth="true"
           data-body='{"title":"Tech Conference 2025","description":"Annual tech event","category_id":1,"event_date":"2025-08-15","start_time":"09:00","end_time":"17:00","location":"Manila, Philippines","capacity":200,"status":"scheduled"}'
           data-desc="Create a new event. Requires admin role.">
        <span class="method-pill m-post">POST</span><span class="ep-label">/admin/events</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="PUT" data-path="/api/v1/admin/events/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-body='{"title":"Updated Title","capacity":250,"status":"scheduled"}'
           data-desc="Update an existing event. Partial updates are supported. Admin only.">
        <span class="method-pill m-put">PUT</span><span class="ep-label">/admin/events/{id}</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="DELETE" data-path="/api/v1/admin/events/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-desc="Permanently delete an event. Admin only.">
        <span class="method-pill m-del">DEL</span><span class="ep-label">/admin/events/{id}</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">Admin — Registrations</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/registrations"
           data-auth="true"
           data-params='[["q",""],["event_id",""],["status",""],["page","1"]]'
           data-desc="List all registrations across all users with event details. Admin only.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/registrations</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/registrations/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-desc="Get a single registration with full user and event details. Admin only.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/registrations/{id}</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="PUT" data-path="/api/v1/admin/registrations/{id}/status"
           data-auth="true"
           data-path-params='["id"]'
           data-body='{"status":"confirmed"}'
           data-desc="Update registration status. Values: confirmed, pending, cancelled, attended.">
        <span class="method-pill m-put">PUT</span><span class="ep-label">/admin/registrations/{id}/status</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="DELETE" data-path="/api/v1/admin/registrations/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-desc="Delete a registration record permanently. Admin only.">
        <span class="method-pill m-del">DEL</span><span class="ep-label">/admin/registrations/{id}</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">Admin — Categories</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/categories"
           data-auth="true"
           data-desc="List all categories with event count per category.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/categories</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="POST" data-path="/api/v1/admin/categories"
           data-auth="true"
           data-body='{"name":"Technology","description":"Tech conferences and meetups"}'
           data-desc="Create a new category. Name must be unique across all categories.">
        <span class="method-pill m-post">POST</span><span class="ep-label">/admin/categories</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="PUT" data-path="/api/v1/admin/categories/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-body='{"name":"Updated Name","description":"Updated description"}'
           data-desc="Update a category's name or description. Admin only.">
        <span class="method-pill m-put">PUT</span><span class="ep-label">/admin/categories/{id}</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="DELETE" data-path="/api/v1/admin/categories/{id}"
           data-auth="true"
           data-path-params='["id"]'
           data-desc="Delete a category. Fails with 409 if events are still using it.">
        <span class="method-pill m-del">DEL</span><span class="ep-label">/admin/categories/{id}</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">Admin — Attendance</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/attendance"
           data-auth="true"
           data-params='[["event_id",""],["page","1"]]'
           data-desc="List all attendance records. Filter by event. Admin only.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/attendance</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="POST" data-path="/api/v1/admin/attendance/checkIn"
           data-auth="true"
           data-body='{"registration_id":1}'
           data-desc="Check in a registered attendee. Records check-in timestamp.">
        <span class="method-pill m-post">POST</span><span class="ep-label">/admin/attendance/checkIn</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="POST" data-path="/api/v1/admin/attendance/checkOut"
           data-auth="true"
           data-body='{"registration_id":1}'
           data-desc="Check out an attendee. Records check-out timestamp.">
        <span class="method-pill m-post">POST</span><span class="ep-label">/admin/attendance/checkOut</span>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-heading">Admin — Reports &amp; Export</div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/reports/events"
           data-auth="true"
           data-params='[["date_from",""],["date_to",""],["status",""]]'
           data-desc="Per-event breakdown with fill rates and registration status counts.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/reports/events</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/reports/registrations"
           data-auth="true"
           data-params='[["date_from",""],["date_to",""],["status",""],["event_id",""]]'
           data-desc="Flat registration list with all fields, suitable for export.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/reports/registrations</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/reports/attendance"
           data-auth="true"
           data-params='[["event_id",""],["date_from",""],["date_to",""]]'
           data-desc="Attendance report across all events with check-in/check-out data.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/reports/attendance</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/reports/summary"
           data-auth="true"
           data-desc="High-level system summary report for admin dashboard.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/reports/summary</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/export/events"
           data-auth="true"
           data-desc="Export all event data as JSON for external use.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/export/events</span>
      </div>
      <div class="ep-item" tabindex="0"
           data-method="GET" data-path="/api/v1/admin/export/registrations"
           data-auth="true"
           data-desc="Export all registration data as JSON.">
        <span class="method-pill m-get">GET</span><span class="ep-label">/admin/export/registrations</span>
      </div>
    </div>

  </nav><!-- /.api-sidebar -->

  <!-- ── MAIN PANEL ── -->
  <div class="api-main" id="api-main">

    <!-- Request Area -->
    <div class="req-area">

      <!-- Description -->
      <div class="ep-desc-banner" id="ep-desc">
        <i class="ti ti-info-circle"></i>
        <span id="ep-desc-text">Select an endpoint from the left panel to get started.</span>
      </div>

      <!-- URL row -->
      <div class="url-row">
        <span class="method-badge m-get" id="method-display">GET</span>
        <div class="url-bar-wrap">
          <span class="url-base-prefix" id="url-base-prefix">http://localhost:8080</span>
          <input class="url-path-input" id="url-path-input"
                 value="/api/v1/events"
                 aria-label="Request path"
                 spellcheck="false" />
        </div>
        <button class="send-btn" id="send-btn" aria-label="Send request (Ctrl+Enter)">
          <i class="ti ti-player-play"></i> Send
        </button>
      </div>

      <!-- Path param inputs (shown when endpoint has {id} etc.) -->
      <div class="path-params-strip" id="path-params-strip" style="display:none"></div>

      <!-- Tabs -->
      <div class="req-tabs" role="tablist">
        <button class="req-tab active" data-tab="params" role="tab">Params<span class="tab-badge" id="badge-params"></span></button>
        <button class="req-tab" data-tab="body" role="tab">Body<span class="tab-badge" id="badge-body"></span></button>
        <button class="req-tab" data-tab="auth" role="tab">Auth<span class="tab-badge" id="badge-auth"></span></button>
        <button class="req-tab" data-tab="headers" role="tab">Headers<span class="tab-badge" id="badge-headers"></span></button>
      </div>

      <!-- Params pane -->
      <div class="tab-pane active" id="tab-params">
        <div id="params-container"></div>
        <button class="add-param-btn" id="add-param-btn"><i class="ti ti-plus"></i> Add parameter</button>
      </div>

      <!-- Body pane -->
      <div class="tab-pane" id="tab-body">
        <div class="body-toolbar">
          <span style="font-size:10px;color:var(--ink-faint)">Content-Type: application/json</span>
          <button class="body-format-btn" id="format-btn"><i class="ti ti-braces"></i> Format JSON</button>
        </div>
        <textarea class="body-editor" id="body-editor" placeholder='{"key": "value"}' aria-label="Request body JSON" spellcheck="false"></textarea>
        <div class="body-error" id="body-error"></div>
      </div>

      <!-- Auth pane -->
      <div class="tab-pane" id="tab-auth">
        <div class="token-row">
          <span class="token-label">Bearer Token</span>
          <input class="token-input" id="token-input" type="password"
                 placeholder="Paste your token or login via POST /auth/login to auto-fill"
                 aria-label="Bearer token" />
          <button class="token-toggle" id="token-toggle" title="Show/hide token"><i class="ti ti-eye"></i></button>
        </div>
        <div class="token-actions">
          <button class="token-clear-btn" id="token-clear-btn"><i class="ti ti-trash" style="font-size:11px"></i> Clear token</button>
          <span class="token-set-indicator" id="token-set-indicator"><i class="ti ti-circle-check" style="font-size:11px"></i> Token set</span>
        </div>
        <p class="token-hint">
          Token is persisted in <code style="font-size:10px;background:var(--rule);padding:1px 4px;border-radius:2px">sessionStorage</code> and sent automatically on protected endpoints.<br>
          Login via <strong>POST /auth/login</strong> — the token will be extracted and saved automatically on success.
        </p>
      </div>

      <!-- Headers pane -->
      <div class="tab-pane" id="tab-headers">
        <div style="margin-bottom:6px;font-size:10px;color:var(--ink-faint)">
          <code style="background:var(--paper-2);padding:1px 5px;border-radius:3px;border:1px solid var(--rule)">Content-Type: application/json</code>
          and
          <code style="background:var(--paper-2);padding:1px 5px;border-radius:3px;border:1px solid var(--rule)">Accept: application/json</code>
          are always included.
        </div>
        <div id="headers-container"></div>
        <button class="add-param-btn" id="add-header-btn"><i class="ti ti-plus"></i> Add header</button>
      </div>

    </div><!-- /.req-area -->

    <!-- Response Area -->
    <div class="resp-area" id="resp-area">

      <!-- Placeholder -->
      <div class="resp-placeholder" id="placeholder">
        <i class="ti ti-api"></i>
        <strong>No request sent yet</strong>
        <p>Select an endpoint and press Send, or use <kbd>Ctrl</kbd>+<kbd>Enter</kbd></p>
      </div>

      <!-- Response content -->
      <div id="resp-wrap" style="display:none; flex:1; flex-direction:column; overflow:hidden;">
        <div class="resp-header">
          <span class="resp-label">Response</span>
          <span class="status-badge" id="status-badge"></span>
          <div class="resp-meta">
            <span id="resp-time" class="resp-time"></span>
            <span id="resp-size" class="resp-size"></span>
            <div class="resp-view-tabs">
              <button class="resp-view-btn active" data-view="pretty">Pretty</button>
              <button class="resp-view-btn" data-view="raw">Raw</button>
            </div>
            <button class="copy-resp-btn" id="copy-resp-btn"><i class="ti ti-copy"></i> Copy</button>
          </div>
        </div>
        <div class="resp-body-wrap">
          <pre class="resp-pre" id="resp-pre" aria-live="polite"></pre>
        </div>
      </div>

    </div><!-- /.resp-area -->

    <!-- History -->
    <div class="history-panel">
      <button class="history-toggle" id="history-toggle">
        <i class="ti ti-history" style="font-size:12px"></i>
        Request History
        <span id="history-count" style="margin-left:4px;font-size:9px;background:var(--rule);padding:1px 5px;border-radius:8px;color:var(--ink-mid)">0</span>
        <i class="ti ti-chevron-down" style="margin-left:auto;font-size:12px" id="history-chev"></i>
      </button>
      <div class="history-list" id="history-list">
        <div class="history-empty" id="history-empty">No requests sent yet.</div>
        <button class="history-clear" id="history-clear-btn" style="display:none">Clear history</button>
      </div>
    </div>

  </div><!-- /.api-main -->

</div><!-- /.explorer-wrap -->

<footer class="er-footer">
  Event Registration System &mdash; REST API Explorer &mdash; Base URL: <code>/api/v1</code>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
  'use strict';

  // ── State ─────────────────────────────────────────────────────────────
  let currentMethod    = 'GET';
  let currentTemplate  = '/api/v1/events';   // template with {id} placeholders
  let paramsData       = [];
  let headersData      = [];
  let pathParamValues  = {};                  // { id: '1', ... }
  let lastRawResp      = '';
  let lastPrettyResp   = '';
  let history          = [];
  const MAX_HISTORY    = 30;

  // ── DOM ───────────────────────────────────────────────────────────────
  const urlPathInput     = document.getElementById('url-path-input');
  const methodDisplay    = document.getElementById('method-display');
  const sendBtn          = document.getElementById('send-btn');
  const bodyEditor       = document.getElementById('body-editor');
  const bodyError        = document.getElementById('body-error');
  const tokenInput       = document.getElementById('token-input');
  const tokenToggle      = document.getElementById('token-toggle');
  const tokenClearBtn    = document.getElementById('token-clear-btn');
  const tokenIndicator   = document.getElementById('token-set-indicator');
  const paramsContainer  = document.getElementById('params-container');
  const headersContainer = document.getElementById('headers-container');
  const placeholder      = document.getElementById('placeholder');
  const respWrap         = document.getElementById('resp-wrap');
  const respPre          = document.getElementById('resp-pre');
  const statusBadge      = document.getElementById('status-badge');
  const respTime         = document.getElementById('resp-time');
  const respSize         = document.getElementById('resp-size');
  const copyRespBtn      = document.getElementById('copy-resp-btn');
  const epDescText       = document.getElementById('ep-desc-text');
  const pathParamsStrip  = document.getElementById('path-params-strip');
  const formatBtn        = document.getElementById('format-btn');
  const historyToggle    = document.getElementById('history-toggle');
  const historyList      = document.getElementById('history-list');
  const historyCount     = document.getElementById('history-count');
  const historyChev      = document.getElementById('history-chev');
  const historyEmpty     = document.getElementById('history-empty');
  const historyClearBtn  = document.getElementById('history-clear-btn');

  // ── Restore token from sessionStorage ─────────────────────────────────
  const savedToken = sessionStorage.getItem('api_explorer_token') || '';
  if (savedToken) {
    tokenInput.value = savedToken;
    updateTokenIndicator();
  }

  // ── Tab switching ─────────────────────────────────────────────────────
  document.querySelectorAll('.req-tab').forEach(tab => {
    tab.addEventListener('click', () => switchTab(tab.dataset.tab));
  });

  function switchTab(name) {
    document.querySelectorAll('.req-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    const tab = document.querySelector('.req-tab[data-tab="' + name + '"]');
    if (tab) tab.classList.add('active');
    const pane = document.getElementById('tab-' + name);
    if (pane) pane.classList.add('active');
  }

  // ── Response view toggle (Pretty / Raw) ───────────────────────────────
  document.querySelectorAll('.resp-view-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.resp-view-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      if (btn.dataset.view === 'pretty') {
        respPre.innerHTML = lastPrettyResp;
      } else {
        respPre.textContent = lastRawResp;
      }
    });
  });

  // ── Token ─────────────────────────────────────────────────────────────
  tokenToggle.addEventListener('click', () => {
    const isPass = tokenInput.type === 'password';
    tokenInput.type = isPass ? 'text' : 'password';
    tokenToggle.querySelector('i').className = isPass ? 'ti ti-eye-off' : 'ti ti-eye';
  });

  tokenInput.addEventListener('input', () => {
    const val = tokenInput.value.trim();
    if (val) sessionStorage.setItem('api_explorer_token', val);
    else sessionStorage.removeItem('api_explorer_token');
    updateTokenIndicator();
  });

  tokenClearBtn.addEventListener('click', () => {
    tokenInput.value = '';
    sessionStorage.removeItem('api_explorer_token');
    updateTokenIndicator();
  });

  function updateTokenIndicator() {
    const has = !!tokenInput.value.trim();
    tokenIndicator.classList.toggle('show', has);
    document.getElementById('badge-auth').classList.toggle('show', has);
    document.getElementById('badge-auth').textContent = has ? '✓' : '';
  }

  // ── Format JSON button ────────────────────────────────────────────────
  formatBtn.addEventListener('click', () => {
    const v = bodyEditor.value.trim();
    if (!v) return;
    try {
      bodyEditor.value = JSON.stringify(JSON.parse(v), null, 2);
      bodyError.textContent = '';
    } catch (e) {
      bodyError.textContent = '⚠ Invalid JSON: ' + e.message;
    }
  });

  bodyEditor.addEventListener('input', () => {
    const v = bodyEditor.value.trim();
    if (!v) { bodyError.textContent = ''; return; }
    try { JSON.parse(v); bodyError.textContent = ''; }
    catch (e) { bodyError.textContent = '⚠ ' + e.message; }
    document.getElementById('badge-body').classList.toggle('show', !!v);
    document.getElementById('badge-body').textContent = v ? '•' : '';
  });

  // ── Param/header rows ─────────────────────────────────────────────────
  function renderRows(container, data, onUpdate) {
    container.innerHTML = '';
    if (data.length === 0) return;
    data.forEach((pair, i) => {
      const row  = document.createElement('div');
      row.className = 'param-row';

      const kIn  = document.createElement('input');
      kIn.className = 'param-key'; kIn.placeholder = 'key'; kIn.value = pair[0];
      kIn.addEventListener('input', e => { data[i][0] = e.target.value; onUpdate(); });

      const vIn  = document.createElement('input');
      vIn.className = 'param-val'; vIn.placeholder = 'value'; vIn.value = pair[1];
      vIn.addEventListener('input', e => { data[i][1] = e.target.value; onUpdate(); });

      const rm   = document.createElement('button');
      rm.className = 'param-rm-btn'; rm.setAttribute('aria-label','Remove');
      rm.innerHTML = '<i class="ti ti-x"></i>';
      rm.addEventListener('click', () => { data.splice(i, 1); renderRows(container, data, onUpdate); onUpdate(); });

      row.appendChild(kIn); row.appendChild(vIn); row.appendChild(rm);
      container.appendChild(row);
    });
  }

  document.getElementById('add-param-btn').addEventListener('click', () => {
    paramsData.push(['','']); renderRows(paramsContainer, paramsData, buildUrl);
  });
  document.getElementById('add-header-btn').addEventListener('click', () => {
    headersData.push(['','']); renderRows(headersContainer, headersData, () => {
      const active = headersData.filter(h => h[0].trim()).length;
      document.getElementById('badge-headers').classList.toggle('show', active > 0);
      document.getElementById('badge-headers').textContent = active > 0 ? active : '';
    });
  });

  // ── Build URL from template + path params + query params ──────────────
  function buildUrl() {
    // resolve path params
    let resolved = currentTemplate;
    for (const [k, v] of Object.entries(pathParamValues)) {
      resolved = resolved.replace('{' + k + '}', encodeURIComponent(v) || ('{' + k + '}'));
    }
    // attach query params
    const q = paramsData
      .filter(p => p[0].trim())
      .map(p => encodeURIComponent(p[0]) + '=' + encodeURIComponent(p[1]))
      .join('&');
    urlPathInput.value = q ? resolved + '?' + q : resolved;
    updateParamBadge();
  }

  function updateParamBadge() {
    const active = paramsData.filter(p => p[0].trim()).length;
    document.getElementById('badge-params').classList.toggle('show', active > 0);
    document.getElementById('badge-params').textContent = active > 0 ? active : '';
  }

  // ── Path param strip ──────────────────────────────────────────────────
  function buildPathParamStrip(paramNames) {
    pathParamsStrip.innerHTML = '';
    pathParamValues = {};
    if (!paramNames || paramNames.length === 0) {
      pathParamsStrip.style.display = 'none';
      return;
    }
    pathParamsStrip.style.display = 'flex';
    paramNames.forEach(name => {
      pathParamValues[name] = '';
      const group = document.createElement('div');
      group.className = 'path-param-group';

      const label = document.createElement('span');
      label.className = 'path-param-name';
      label.textContent = '{' + name + '}';

      const input = document.createElement('input');
      input.className = 'path-param-input';
      input.placeholder = 'enter ' + name;
      input.setAttribute('aria-label', name + ' path parameter');
      input.addEventListener('input', e => {
        pathParamValues[name] = e.target.value.trim();
        buildUrl();
      });

      group.appendChild(label);
      group.appendChild(input);
      pathParamsStrip.appendChild(group);
    });
  }

  // ── Method class helper ───────────────────────────────────────────────
  function methodClass(m) {
    const map = { GET:'m-get', POST:'m-post', PUT:'m-put', PATCH:'m-put', DELETE:'m-del' };
    return map[m] || 'm-get';
  }

  // ── Endpoint select ───────────────────────────────────────────────────
  document.querySelectorAll('.ep-item').forEach(item => {
    item.addEventListener('click', () => selectEndpoint(item));
    item.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); selectEndpoint(item); }});
  });

  function selectEndpoint(item) {
    document.querySelectorAll('.ep-item').forEach(i => i.classList.remove('active'));
    item.classList.add('active');

    currentMethod   = item.dataset.method || 'GET';
    currentTemplate = item.dataset.path   || '/api/v1';

    methodDisplay.textContent = currentMethod;
    methodDisplay.className   = 'method-badge ' + methodClass(currentMethod);

    // Path params
    const pathParamNames = item.dataset.pathParams ? JSON.parse(item.dataset.pathParams) : [];
    buildPathParamStrip(pathParamNames);

    // Query params
    paramsData = item.dataset.params ? JSON.parse(item.dataset.params) : [];
    renderRows(paramsContainer, paramsData, buildUrl);
    buildUrl();

    // Body
    const rawBody = item.dataset.body || '';
    if (rawBody) {
      try { bodyEditor.value = JSON.stringify(JSON.parse(rawBody), null, 2); }
      catch (e) { bodyEditor.value = rawBody; }
    } else {
      bodyEditor.value = '';
    }
    bodyError.textContent = '';

    // Body badge
    document.getElementById('badge-body').classList.toggle('show', !!rawBody);
    document.getElementById('badge-body').textContent = rawBody ? '•' : '';

    // Description
    epDescText.textContent = item.dataset.desc || '';

    // Auto-switch tab: auth prompt if token missing and endpoint needs it,
    // body if POST/PUT, else params
    const needsAuth = item.dataset.auth === 'true';
    const hasToken  = !!tokenInput.value.trim();
    if (needsAuth && !hasToken) {
      switchTab('auth');
    } else if (rawBody && ['POST','PUT','PATCH'].includes(currentMethod)) {
      switchTab('body');
    } else {
      switchTab('params');
    }

    updateParamBadge();
  }

  // ── URL path input manual editing ─────────────────────────────────────
  urlPathInput.addEventListener('input', () => {
    // Allow manual edits; don't override currentTemplate while typing
    currentTemplate = urlPathInput.value.split('?')[0];
  });

  // ── Syntax highlight ──────────────────────────────────────────────────
  function highlight(json) {
    const str = typeof json === 'string' ? json : JSON.stringify(json, null, 2);
    return escapeHtml(str).replace(
      /("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+\.?\d*(?:[eE][+\-]?\d+)?)/g,
      match => {
        if (/^"/.test(match)) {
          if (/:$/.test(match)) return '<span class="json-key">' + match + '</span>';
          return '<span class="json-str">' + match + '</span>';
        }
        if (/true|false/.test(match)) return '<span class="json-bool">' + match + '</span>';
        if (/null/.test(match))       return '<span class="json-null">' + match + '</span>';
        return '<span class="json-num">' + match + '</span>';
      }
    );
  }

  // ── Send request ──────────────────────────────────────────────────────
  sendBtn.addEventListener('click', sendRequest);

  document.addEventListener('keydown', e => {
    if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') { e.preventDefault(); sendRequest(); }
  });

  async function sendRequest() {
    const url    = urlPathInput.value.trim();
    const token  = tokenInput.value.trim();
    const method = currentMethod;

    if (!url) return;

    // Check for unresolved path params
    if (url.includes('{') && url.includes('}')) {
      const missing = (url.match(/\{[^}]+\}/g) || []).map(s => s.slice(1,-1)).join(', ');
      epDescText.textContent = '⚠ Fill in path parameter(s): ' + missing;
      switchTab('params');
      // Focus first path param input
      const firstInput = pathParamsStrip.querySelector('input');
      if (firstInput) firstInput.focus();
      return;
    }

    sendBtn.disabled = true;
    sendBtn.classList.add('loading');
    sendBtn.innerHTML = '<i class="ti ti-loader-2" style="animation:spin 0.8s linear infinite"></i> Sending…';

    const reqHeaders = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    };
    if (token) reqHeaders['Authorization'] = 'Bearer ' + token;
    headersData.filter(h => h[0].trim()).forEach(h => { reqHeaders[h[0]] = h[1]; });

    const options = { method, headers: reqHeaders };

    if (['POST','PUT','PATCH'].includes(method)) {
      const bodyVal = bodyEditor.value.trim();
      if (bodyVal) {
        try { options.body = JSON.stringify(JSON.parse(bodyVal)); }
        catch (e) { options.body = bodyVal; }
      } else {
        options.body = '{}';
      }
    }

    const start = performance.now();
    let status = 0, statusText = '';

    try {
      const res   = await fetch(url, options);
      const ms    = Math.round(performance.now() - start);
      const text  = await res.text();
      status      = res.status;
      statusText  = res.statusText;
      lastRawResp = text;

      let parsed = null;
      try { parsed = JSON.parse(text); } catch (e) {}

      showResponse(status, statusText, ms, text, parsed);

      // Auto-extract token from login response
      if (parsed) {
        const tok = parsed.token || (parsed.data && parsed.data.token);
        if (tok && typeof tok === 'string') {
          tokenInput.value = tok;
          sessionStorage.setItem('api_explorer_token', tok);
          updateTokenIndicator();
        }
      }

    } catch (err) {
      const ms    = Math.round(performance.now() - start);
      lastRawResp = err.message;
      showResponse(0, 'Network Error', ms, err.message, null);
    }

    addToHistory(method, url, status, statusText);

    sendBtn.disabled = false;
    sendBtn.classList.remove('loading');
    sendBtn.innerHTML = '<i class="ti ti-player-play"></i> Send';
  }

  function showResponse(status, statusText, ms, rawText, parsed) {
    placeholder.style.display = 'none';
    respWrap.style.display    = 'flex';
    respWrap.style.flexDirection = 'column';
    respWrap.style.flex       = '1';
    respWrap.style.overflow   = 'hidden';

    const label = status === 0 ? 'Network Error' : status + ' ' + statusText;
    statusBadge.textContent = label;
    statusBadge.className   = 'status-badge ' + (status >= 200 && status < 300 ? 's-2xx' : status >= 400 && status < 500 ? 's-4xx' : 's-5xx');
    respTime.textContent    = ms + ' ms';
    respSize.textContent    = (new Blob([rawText]).size / 1024).toFixed(1) + ' KB';

    // Pretty view (default)
    if (parsed !== null) {
      lastPrettyResp = highlight(parsed);
    } else {
      lastPrettyResp = escapeHtml(rawText);
    }
    lastRawResp = rawText;

    // Reset to pretty view
    document.querySelectorAll('.resp-view-btn').forEach(b => b.classList.remove('active'));
    document.querySelector('.resp-view-btn[data-view="pretty"]').classList.add('active');
    respPre.innerHTML = lastPrettyResp;
  }

  // ── Copy response ─────────────────────────────────────────────────────
  copyRespBtn.addEventListener('click', () => {
    if (!lastRawResp) return;
    navigator.clipboard.writeText(lastRawResp).then(() => {
      copyRespBtn.innerHTML = '<i class="ti ti-check"></i> Copied!';
      setTimeout(() => { copyRespBtn.innerHTML = '<i class="ti ti-copy"></i> Copy'; }, 1500);
    });
  });

  // ── History ───────────────────────────────────────────────────────────
  historyToggle.addEventListener('click', () => {
    const open = historyList.classList.toggle('open');
    historyChev.style.transform = open ? 'rotate(180deg)' : '';
  });

  historyClearBtn.addEventListener('click', () => {
    history = [];
    renderHistory();
  });

  function addToHistory(method, url, status, statusText) {
    const entry = { method, url, status, statusText, time: new Date().toLocaleTimeString() };
    history.unshift(entry);
    if (history.length > MAX_HISTORY) history.pop();
    renderHistory();
  }

  function renderHistory() {
    historyCount.textContent = history.length;
    if (history.length === 0) {
      historyEmpty.style.display = 'block';
      historyClearBtn.style.display = 'none';
      // Remove all items
      historyList.querySelectorAll('.history-item').forEach(el => el.remove());
      return;
    }
    historyEmpty.style.display = 'none';
    historyClearBtn.style.display = 'block';
    // Rebuild
    historyList.querySelectorAll('.history-item').forEach(el => el.remove());
    history.forEach((entry, idx) => {
      const item = document.createElement('div');
      item.className = 'history-item';
      const sc = entry.status >= 200 && entry.status < 300 ? 's-2xx' : entry.status >= 400 && entry.status < 500 ? 's-4xx' : 's-5xx';
      item.innerHTML =
        '<span class="h-method method-pill ' + methodClass(entry.method) + '">' + entry.method + '</span>' +
        '<span class="h-path">' + escapeHtml(entry.url) + '</span>' +
        (entry.status ? '<span class="h-status status-badge ' + sc + '">' + entry.status + '</span>' : '') +
        '<span class="h-time">' + entry.time + '</span>';
      item.addEventListener('click', () => {
        // Re-populate URL
        urlPathInput.value   = entry.url;
        currentMethod        = entry.method;
        currentTemplate      = entry.url.split('?')[0];
        methodDisplay.textContent = entry.method;
        methodDisplay.className   = 'method-badge ' + methodClass(entry.method);
        buildUrl();
      });
      // Insert before the clear button
      historyList.insertBefore(item, historyClearBtn);
    });
  }

  // ── Helpers ───────────────────────────────────────────────────────────
  function escapeHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  // ── CSS spin keyframe ─────────────────────────────────────────────────
  const style = document.createElement('style');
  style.textContent = '@keyframes spin { to { transform: rotate(360deg); } }';
  document.head.appendChild(style);

  // ── Init ──────────────────────────────────────────────────────────────
  renderRows(paramsContainer, paramsData, buildUrl);
  renderRows(headersContainer, headersData, () => {});
  renderHistory();

})();
</script>
</body>
</html>