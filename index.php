<?php
/**
 * index.php — Streamline Portfolio Website
 * Main HTML page. No framework needed — plain PHP, HTML, CSS, JS.
 * PHP is used here for: page meta, any future dynamic content,
 * and clean includes. The contact form is handled by contact.php.
 */

$site_name = 'Streamline';
$site_desc = 'Software Solution';
$site_url  = 'https://streamline.ph';
$year      = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= htmlspecialchars($site_desc) ?>" />
  <meta name="theme-color" content="#040D1F" />

  <!-- Open Graph -->
  <meta property="og:title"       content="<?= htmlspecialchars($site_name) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($site_desc) ?>" />
  <meta property="og:type"        content="website" />
  <meta property="og:url"         content="<?= htmlspecialchars($site_url) ?>" />

  <title><?= htmlspecialchars($site_name) ?> — Software Solution</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<!-- ══════════════════════════════════════════════════════
     NAVBAR
══════════════════════════════════════════════════════ -->
<nav id="navbar">
  <div class="nav-inner">

    <!-- Logo -->
    <div class="nav-logo">
      <div class="logo-icon" aria-hidden="true">
        <img src="team_logo/team_icon.png" alt="Streamline logo" />
      </div>
      <span class="logo-text">Stream<span>line</span></span>
    </div>

    <!-- Desktop Nav Links -->
    <div class="nav-links">
      <button class="nav-link" data-target="services">Services</button>
      <button class="nav-link" data-target="portfolio">Portfolio</button>
      <button class="nav-link" data-target="process">Process</button>
      <!-- <button class="nav-link" data-target="pricing">Pricing</button> -->
      <button class="nav-link" data-target="team">Team</button>
      <button class="nav-link" data-target="contact">Contact</button>
      <button class="nav-cta" data-scroll="contact">Get Started</button>
    </div>

    <!-- Hamburger (mobile) -->
    <button id="hamburger" class="nav-hamburger" aria-label="Menu">
      <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
    </button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="nav-mobile">
    <button class="nav-link mobile-nav-link" data-target="services">Services</button>
    <button class="nav-link mobile-nav-link" data-target="portfolio">Portfolio</button>
    <button class="nav-link mobile-nav-link" data-target="process">Process</button>
    <button class="nav-link mobile-nav-link" data-target="pricing">Pricing</button>
    <button class="nav-link mobile-nav-link" data-target="team">Team</button>
    <button class="nav-link mobile-nav-link" data-target="contact">Contact</button>
    <button class="nav-cta mobile-nav-link" data-target="contact">Get Started →</button>
  </div>
</nav>


<!-- ══════════════════════════════════════════════════════
     HERO
══════════════════════════════════════════════════════ -->
<section id="hero">
  <div class="grid-bg"></div>
  <div class="hero-glow"></div>

  <div class="hero-inner">
    <div class="badge" style="border-color:rgba(139,92,246,0.3); background:rgba(139,92,246,0.12); color:#C4B5FD;">
      ✦ Custom Software for Businesses
    </div>

    <h1>
      Streamline Your<br>
      <span class="gradient-text">Business Processes</span>
    </h1>

    <p>Custom software solutions built for SMEs, and cooperatives. We turn your workflows into powerful digital systems.</p>

    <div class="hero-btns">
      <button class="btn-primary" data-scroll="portfolio">
        View Our Work
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </button>
      <button class="btn-secondary" data-scroll="contact">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C4B5FD" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
        Book a Free Consultation
      </button>
    </div>

    <div class="hero-stats">
      <div>
        <div class="stat-val">4</div>
        <div class="stat-lbl">Team Members</div>
      </div>
      <div>
        <div class="stat-val">30 Days</div>
        <div class="stat-lbl">Post-Launch Support</div>
      </div>
      <div>
        <div class="stat-val">3</div>
        <div class="stat-lbl">Platforms</div>
      </div>
    </div>

    <button class="scroll-hint" data-scroll="services" aria-label="Scroll down">
      <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     SERVICES
══════════════════════════════════════════════════════ -->
<section id="services" class="section" style="background:var(--bg2);">
  <div class="max-w center">
    <div class="badge" style="border-color:rgba(139,92,246,0.3); background:rgba(139,92,246,0.12); color:#C4B5FD;">What We Build</div>
    <h2>Our Capabilities</h2>
    <p style="max-width:440px; margin:0 auto;">Three platforms. One team. Infinite possibilities for your business.</p>

    <div class="services-grid" style="margin-top:48px;">

      <div class="card service-card">
        <div class="icon-box" style="background:rgba(139,92,246,0.15); border:1px solid rgba(139,92,246,0.3); margin-bottom:18px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        </div>
        <h3>Web Applications</h3>
        <p>Scalable, responsive web platforms built for performance and usability—from websites to full-stack business systems.</p>
      </div>

      <div class="card service-card">
        <div class="icon-box" style="background:rgba(167,139,250,0.15); border:1px solid rgba(167,139,250,0.3); margin-bottom:18px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#A78BFA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        </div>
        <h3>Desktop Applications</h3>
        <p>Robust desktop software tailored to your workflow. Runs reliably on-site with or without internet—perfect for POS and payroll.</p>
      </div>

      <div class="card service-card">
        <div class="icon-box" style="background:rgba(167,139,250,0.12); border:1px solid rgba(167,139,250,0.25); margin-bottom:18px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#C4B5FD" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
        </div>
        <h3>Mobile Apps</h3>
        <p>Native and cross-platform iOS &amp; Android apps that keep your business in your customers' pockets, 24/7.</p>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     PORTFOLIO
══════════════════════════════════════════════════════ -->
<section id="portfolio" class="section" style="background:var(--bg1);">
  <div class="max-w center">
    <div class="badge" style="border-color:rgba(139,92,246,0.3); background:rgba(139,92,246,0.12); color:#C4B5FD;">Our Software</div>
    <h2>We Offer</h2>
    <p style="max-width:440px; margin:0 auto 28px;">Systems we design, build, and deploy for businesses.</p>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
      <button class="filter-tab active" data-cat="All">All</button>
      <button class="filter-tab" data-cat="Web">Web</button>
      <button class="filter-tab" data-cat="Desktop">Desktop</button>
      <button class="filter-tab" data-cat="Mobile">Mobile</button>
    </div>

    <!-- Portfolio Grid -->
    <div class="portfolio-grid">

      <div class="card port-item" data-cat="Desktop">
        <div class="port-card-header">
          <div class="icon-box" style="width:44px;height:44px;background:rgba(139,92,246,0.15);border:1px solid rgba(139,92,246,0.3);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
          </div>
          <span class="port-badge" style="background:rgba(139,92,246,0.15);color:#8B5CF6;">Desktop</span>
        </div>
        <h3>POS System</h3>
        <p>Full-featured point-of-sale: real-time inventory, receipt printing, daily sales reports, and cashier management.</p>
        <div class="port-tags">
          <span class="port-tag">Sales</span>
          <span class="port-tag">Inventory</span>
          <span class="port-tag">Receipts</span>
        </div>
      </div>

      <div class="card port-item" data-cat="Web">
        <div class="port-card-header">
          <div class="icon-box" style="width:44px;height:44px;background:rgba(139,92,246,0.15);border:1px solid rgba(139,92,246,0.3);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
          </div>
          <span class="port-badge" style="background:rgba(139,92,246,0.15);color:#8B5CF6;">Web</span>
        </div>
        <h3>Inventory Management</h3>
        <p>Smart stock monitoring with low-stock alerts, supplier tracking, and automated PDF/Excel reports.</p>
        <div class="port-tags">
          <span class="port-tag">Stock Tracking</span>
          <span class="port-tag">Auto Reports</span>
        </div>
      </div>

      <div class="card port-item" data-cat="Desktop">
        <div class="port-card-header">
          <div class="icon-box" style="width:44px;height:44px;background:rgba(139,92,246,0.15);border:1px solid rgba(139,92,246,0.3);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <span class="port-badge" style="background:rgba(139,92,246,0.15);color:#8B5CF6;">Desktop</span>
        </div>
        <h3>Payroll System</h3>
        <p>Automated salary computation, SSS/PhilHealth/Pag-IBIG deductions, payslip generation, and DTR integration.</p>
        <div class="port-tags">
          <span class="port-tag">Employee Records</span>
          <span class="port-tag">Payslip</span>
        </div>
      </div>

      <div class="card port-item" data-cat="Mobile">
        <div class="port-card-header">
          <div class="icon-box" style="width:44px;height:44px;background:rgba(167,139,250,0.15);border:1px solid rgba(167,139,250,0.3);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#C4B5FD" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          </div>
          <span class="port-badge" style="background:rgba(167,139,250,0.15);color:#C4B5FD;">Mobile</span>
        </div>
        <h3>Booking &amp; Appointment App</h3>
        <p>Patient or client scheduling with SMS/email reminders. Ideal for clinics, salons, and service businesses.</p>
        <div class="port-tags">
          <span class="port-tag">Calendar</span>
          <span class="port-tag">Notifications</span>
        </div>
      </div>

      <div class="card port-item" data-cat="Web">
        <div class="port-card-header">
          <div class="icon-box" style="width:44px;height:44px;background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          </div>
          <span class="port-badge" style="background:rgba(16,185,129,0.15);color:#10B981;">Web</span>
        </div>
        <h3>E-Commerce Website</h3>
        <p>Full online store with GCash/PayMongo integration, product catalog, and order management dashboard.</p>
        <div class="port-tags">
          <span class="port-tag">Products</span>
          <span class="port-tag">Cart</span>
          <span class="port-tag">Payment Gateway</span>
        </div>
      </div>

      <div class="card port-item" data-cat="Web">
        <div class="port-card-header">
          <div class="icon-box" style="width:44px;height:44px;background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.3);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          </div>
          <span class="port-badge" style="background:rgba(245,158,11,0.15);color:#F59E0B;">Web</span>
        </div>
        <h3>Custom ERP Systems</h3>
        <p>End-to-end enterprise: HR, finance, operations, and reporting all in one platform tailored to your business.</p>
        <div class="port-tags">
          <span class="port-tag">Multi-Module</span>
          <span class="port-tag">Custom Business</span>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     PROCESS
══════════════════════════════════════════════════════ -->
<section id="process" class="section" style="background:var(--bg2);">
  <div class="max-w center">
    <div class="badge" style="border-color:rgba(167,139,250,0.3); background:rgba(167,139,250,0.12); color:#38BDF8;">How We Work</div>
    <h2>Our Process</h2>
    <p style="max-width:480px; margin:0 auto;">Six transparent steps from idea to deployed product—with you at every stage.</p>

    <div class="process-grid">

      <div class="card" style="text-align:left;">
        <div class="proc-header">
          <span class="proc-num">01</span>
          <div class="icon-box" style="width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          </div>
        </div>
        <h3>Discovery</h3>
        <p>Deep-dive requirements gathering. We listen first and map your entire workflow before writing a single line of code.</p>
      </div>

      <div class="card" style="text-align:left;">
        <div class="proc-header">
          <span class="proc-num">02</span>
          <div class="icon-box" style="width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
          </div>
        </div>
        <h3>Proposal &amp; Contract</h3>
        <p>Clear scope, timeline, and pricing—no surprises. You'll know exactly what you're getting and when.</p>
      </div>

      <div class="card" style="text-align:left;">
        <div class="proc-header">
          <span class="proc-num">03</span>
          <div class="icon-box" style="width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
          </div>
        </div>
        <h3>Wireframe &amp; Mockup</h3>
        <p>We design UI/UX first and get your approval before development begins. What you approve is what gets built.</p>
      </div>

      <div class="card" style="text-align:left;">
        <div class="proc-header">
          <span class="proc-num">04</span>
          <div class="icon-box" style="width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/></svg>
          </div>
        </div>
        <h3>Development</h3>
        <p>Agile sprints with weekly check-ins and live progress demos. You're never left in the dark.</p>
      </div>

      <div class="card" style="text-align:left;">
        <div class="proc-header">
          <span class="proc-num">05</span>
          <div class="icon-box" style="width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
        </div>
        <h3>Testing &amp; UAT</h3>
        <p>Rigorous QA followed by your User Acceptance Testing. We don't deploy until you sign off.</p>
      </div>

      <div class="card card-highlight" style="text-align:left;">
        <div class="proc-header">
          <span class="proc-num" style="color:#8B5CF6;">06</span>
          <div class="icon-box" style="width:38px;height:38px;border-radius:10px;background:rgba(139,92,246,0.15);border:1px solid rgba(139,92,246,0.3);">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#C4B5FD" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
          </div>
        </div>
        <h3 style="color:#C4B5FD;">Deployment</h3>
        <p>Smooth launch with full handover docs and 30 days of post-launch support—at no extra cost.</p>
        <div style="margin-top:12px;font-size:12px;color:#C4B5FD;font-weight:700;">★ Includes 30-day post-launch support</div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════
     TEAM
══════════════════════════════════════════════════════ -->
<section id="team" class="section" style="background:var(--bg2);">
  <div class="max-w center">
    <div class="badge" style="border-color:rgba(139,92,246,0.3); background:rgba(139,92,246,0.12); color:#A78BFA;">The Team</div>
    <h2>4 People. Fully Dedicated.</h2>
    <p style="max-width:480px; margin:0 auto 48px;">A lean, agile team where every member knows your project by name—not by ticket number.</p>

    <div class="team-grid">

      <div class="card team-card">
        <div class="icon-box" style="width:56px;height:56px;border-radius:16px;background:rgba(139,92,246,0.15);border:1px solid rgba(139,92,246,0.3);margin:0 auto 14px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/></svg>
        </div>
        <div class="team-count" style="color:#8B5CF6;">×2</div>
        <div class="team-role">Lead Developer</div>
        <p class="team-desc">Architects the system and leads all technical decisions across the project.</p>
      </div>

      <div class="card team-card">
        <div class="icon-box" style="width:56px;height:56px;border-radius:16px;background:rgba(167,139,250,0.15);border:1px solid rgba(167,139,250,0.3);margin:0 auto 14px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#A78BFA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
        </div>
        <div class="team-count" style="color:#A78BFA;">×4</div>
        <div class="team-role">UI/UX Programmer</div>
        <p class="team-desc">Translates mockups into pixel-perfect interfaces and handles frontend logic.</p>
      </div>

      <div class="card team-card">
        <div class="icon-box" style="width:56px;height:56px;border-radius:16px;background:rgba(167,139,250,0.15);border:1px solid rgba(167,139,250,0.3);margin:0 auto 14px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#C4B5FD" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        </div>
        <div class="team-count" style="color:#C4B5FD;">×4</div>
        <div class="team-role">Client Success Manager</div>
        <p class="team-desc">Your main contact—manages timelines, approvals, and communication.</p>
      </div>

      <div class="card team-card">
        <div class="icon-box" style="width:56px;height:56px;border-radius:16px;background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);margin:0 auto 14px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        </div>
        <div class="team-count" style="color:#10B981;">×2</div>
        <div class="team-role">Marketing &amp; Growth</div>
        <p class="team-desc">Handles outreach, demos, and your digital marketing launch.</p>
      </div>

    </div>

    <div class="card team-values">
      <div class="value-item"><div class="value-dot"></div> Agile Sprints</div>
      <div class="value-item"><div class="value-dot"></div> Weekly Check-ins</div>
      <div class="value-item"><div class="value-dot"></div> Fast Turnarounds</div>
      <div class="value-item"><div class="value-dot"></div> Direct Communication</div>
      <div class="value-item"><div class="value-dot"></div> No Middlemen</div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════
     CONTACT
══════════════════════════════════════════════════════ -->
<section id="contact">
  <div class="grid-bg"></div>
  <div class="contact-glow"></div>

  <div class="contact-inner">
    <div class="badge" style="border-color:rgba(139,92,246,0.3); background:rgba(139,92,246,0.12); color:#C4B5FD;">Get In Touch</div>
    <h2>Ready to Digitalize<br>Your Business?</h2>
    <p style="max-width:500px; margin:0 auto 8px;">
      Free 30-minute consultation and live demos for clients local or international.
    </p>
    <p class="text-blue fw-700" style="margin-bottom:36px; font-size:15px;">No commitment. Just clarity.</p>

    <!-- Quick CTA Buttons -->
    <div class="contact-btns">
      <a href="mailto:streamlinexx009@gmail.com" class="btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        streamlinexx009@gmail.com
      </a>
      <button class="btn-secondary" onclick="document.getElementById('contact-form').scrollIntoView({behavior:'smooth'})">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#C4B5FD" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
        Book Free Consultation
      </button>
    </div>

    <!-- ── CONTACT FORM ── -->
    <div class="contact-form-wrap">
      <h3>Send Us a Message</h3>
      <p class="form-sub">Fill in your details and we'll get back to you within 24 hours.</p>

      <div id="alert-success" class="alert alert-success"></div>
      <div id="alert-error"   class="alert alert-error"></div>

      <form id="contact-form" novalidate>
        <!-- Honeypot (hidden from humans, visible to bots) -->
        <div style="display:none;">
          <input type="text" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" placeholder="Juan dela Cruz" required>
          </div>
          <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" placeholder="juan@business.ph" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" placeholder="+63 9XX XXX XXXX">
          </div>
          <div class="form-group">
            <label for="service">Service Interested In</label>
            <select id="service" name="service">
              <option value="">— Select a service —</option>
              <option value="Basic Company Website">Basic Company Website</option>
              <option value="Business Website + CMS">Business Website + CMS</option>
              <option value="Inventory / Booking System">Inventory / Booking System</option>
              <option value="POS System">POS System</option>
              <option value="Payroll System">Payroll System</option>
              <option value="Mobile App">Mobile App</option>
              <option value="Custom ERP System">Custom ERP System</option>
              <option value="Monthly Maintenance">Monthly Maintenance</option>
              <option value="Other">Other / Not sure yet</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="message">Message *</label>
          <textarea id="message" name="message" placeholder="Tell us about your business and what you'd like to build..." required></textarea>
        </div>

        <button type="submit" id="form-submit" class="form-submit">Send Message →</button>
      </form>
    </div>

    <!-- Contact Info -->
    <div class="contact-info">
      <div class="contact-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#C4B5FD" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        streamlinexx009@gmail.com
      </div>
      <div class="contact-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#C4B5FD" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.15 9.79 19.79 19.79 0 0 1 1.07 1.16 2 2 0 0 1 3.05 1h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.71 2.81a2 2 0 0 1-.45 2.11L7.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.58 2.81.71A2 2 0 0 1 21 16h1z"/></svg>   
      +63 916 685 2944
      </div>
      <div class="contact-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#C4B5FD" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        General Santos City, Philippines
      </div>
    </div>

    <!-- Footer Bar -->
    <div class="footer-bar">
      <div class="footer-logo">
        <div class="logo-icon" style="width:22px;height:22px;border-radius:6px;">
          <!-- <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg> -->
        </div>
        <span style="font-weight:800;font-size:14px;color:var(--slate3);">Streamline</span>
      </div>
      <span class="footer-copy">© <?= $year ?> Streamline - All rights reserved.</span>
      <div class="footer-links">
        <span>Privacy</span>
        <span>Terms</span>
      </div>
    </div>
  </div>
</section>

<script src="main.js"></script>
</body>
</html>

