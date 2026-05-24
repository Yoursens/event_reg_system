<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EventReg</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/landing.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
</head>
<body>

<nav id="navbar">
  <a href="#" class="logo">Event<span>Reg</span></a>
  <div class="nav-links">
    <a href="#features">Features</a>
    <a href="#roles">Roles</a>
    <a href="/auth/login" class="btn-nav">Login →</a>
  </div>
</nav>

<div class="master">
  <div class="sticky" id="stickyScene">

    <div class="bg-word" id="bgWord">AUTH</div>

    <div class="img-wrap" id="imgWrap">
      <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=1600&q=80" alt="Event registration system" id="mainImg">
      <div class="img-overlay" id="imgOverlay"></div>
    </div>

    <div class="fullscreen-text" id="phase1">
      <div class="tag">Event Registration System</div>
      <h1>Manage. <em>Register.</em><br>Track.</h1>
      <p>Intuitive event management platform with seamless attendee registration, real-time check-in capabilities, and powerful analytics for event organizers.</p>
      <div class="scroll-hint">
        <div class="scroll-dot"></div>
        Scroll to explore
      </div>
    </div>

    <div class="card-phase" id="phase2">
      <div class="card-img-container">
        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=700&q=80" alt="Event registration showcase">
        <span class="card-badge">Events · Registration</span>
      </div>
      <div class="card-text" id="cardText">
        <div class="label">Comprehensive Solution</div>
        <h2>All-In-One <em>Event Management</em></h2>
        <p>Create and manage unlimited events, allow attendees to self-register, perform real-time check-ins, and generate detailed attendance reports. Admins control everything while users enjoy a frictionless registration experience.</p>
        <div class="stats-row">
          <div class="stat">
            <div class="stat-num">Full CRUD</div>
            <div class="stat-label">Event Control</div>
          </div>
          <div class="stat">
            <div class="stat-num">Live Check-In</div>
            <div class="stat-label">Tracking</div>
          </div>
          <div class="stat">
            <div class="stat-num">RBAC</div>
            <div class="stat-label">Security</div>
          </div>
        </div>
        <a href="#features" class="btn-cta">Explore Features <span class="btn-cta-arrow">→</span></a>
      </div>
    </div>

</div>
</div>

<div class="details" id="features">

  <div class="section-label">Platform</div>
  <h2 class="section-title">Built for <em>Event Organizers</em></h2>
  <p class="section-sub">A comprehensive platform designed to simplify event management, from creation to attendance tracking with robust reporting capabilities.</p>

  <div class="tech-strip">
    <span class="tech-pill active">Event CRUD</span>
    <span class="tech-pill active">User Registration</span>
    <span class="tech-pill active">Check-In System</span>
    <span class="tech-pill active">RBAC</span>
    <span class="tech-pill">MySQL Database</span>
    <span class="tech-pill">Role-Based Access</span>
    <span class="tech-pill">Data Validation</span>
    <span class="tech-pill">Security Filters</span>
  </div>

  <div class="grid-cards" id="featureCards">
    <div class="gc">
      <div class="gc-icon">�</div>
      <h3>Event Creation</h3>
      <p>Easily create and manage events with detailed information, schedules, and capacities. Set event details, pricing, and custom fields for attendee data collection.</p>
    </div>
    <div class="gc">
      <div class="gc-icon">✍️</div>
      <h3>User Registration</h3>
      <p>Seamless self-service registration allowing attendees to quickly sign up for events. Collect essential information with customizable registration fields and confirmations.</p>
    </div>
    <div class="gc">
      <div class="gc-icon">✅</div>
      <h3>Check-In System</h3>
      <p>Real-time attendee check-in at events with instant status updates. Track who attended and generate attendance records for reporting and analytics.</p>
    </div>
    <div class="gc">
      <div class="gc-icon">📊</div>
      <h3>Analytics & Reports</h3>
      <p>Comprehensive event analytics and attendance reports. Gain insights into registration trends, attendance rates, and attendee demographics.</p>
    </div>
    <div class="gc">
      <div class="gc-icon">👥</div>
      <h3>User Management</h3>
      <p>Full control over user accounts and roles. Manage organizers, assign permissions, and oversee all system users from one centralized admin panel.</p>
    </div>
    <div class="gc">
      <div class="gc-icon">🔐</div>
      <h3>Secure Access</h3>
      <p>Role-based access control with encrypted sessions and secure authentication. Protect sensitive event and attendee data with industry-standard security practices.</p>
    </div>
  </div>

  <!-- ROLE COMPARE -->
  <div class="section-label" id="roles">User Roles</div>
  <h2 class="section-title" style="margin-bottom:0.5rem">Two User Types. <em>Different Experience.</em></h2>
  <p class="section-sub">Admin organizers manage events while regular users register and attend. Complete separation of concerns for secure operations.</p>

  <div class="role-compare">
    <div class="role-card admin">
      <div class="role-header">
        <div class="role-icon admin">👑</div>
        <div class="role-name">Admin</div>
        <div class="role-badge admin">Full Access</div>
      </div>
      <ul class="role-list">
        <li>Create and manage events</li>
        <li>View event analytics</li>
        <li>Manage user accounts</li>
        <li>Track attendance</li>
        <li>Generate reports</li>
        <li>Export event data</li>
      </ul>
    </div>
    <div class="role-card user">
      <div class="role-header">
        <div class="role-icon user">👤</div>
        <div class="role-name">User</div>
        <div class="role-badge user">Scoped Access</div>
      </div>
      <ul class="role-list">
        <li>Browse available events</li>
        <li>Register for events</li>
        <li>View registrations</li>
        <li>Check-in to events</li>
        <li>View attendance history</li>
        <li>Update profile</li>
      </ul>
    </div>
  </div>

  <!-- CTA -->
  <div class="cta-band" id="ctaBand">
    <h3>Ready to Deploy?</h3>
    <p>Clone the repo, run migrations, and have a fully authenticated app running in under 5 minutes.</p>
    <div class="cta-buttons">
      <a href="#" class="btn-solid">Get Started →</a>
      <a href="#" class="btn-ghost">View Docs</a>
    </div>
  </div>

</div>

<footer>
  &copy; 2025 · Designed for Application Development · CodeIgniter Lab
</footer>

<script src="/assets/js/landing.js"></script>
</body>
</html>
