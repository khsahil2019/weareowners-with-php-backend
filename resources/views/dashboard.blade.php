<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RestaurantOS | Enterprise White-Label SaaS Platform</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --bg-light: #faf8f6;
            --bg-panel: rgba(255, 255, 255, 0.8);
            --border-glow: rgba(0, 0, 0, 0.06);
            --accent-orange: #ff6b35;
            --accent-orange-hover: #e65c00;
            --accent-green: #2ecc71;
            --accent-purple: #9b59b6;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --primary-glow: rgba(255, 107, 53, 0.15);
            
            /* Dynamic White Label Variable Overrides */
            --tenant-primary: #ff6b35;
            --tenant-secondary: #2ecc71;
            --tenant-font: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-main);
            font-family: 'Outfit', sans-serif;
            overflow-x: hidden;
            background-image: 
                radial-gradient(at 0% 0%, rgba(255, 107, 53, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(243, 156, 18, 0.06) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(46, 204, 113, 0.04) 0px, transparent 50%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        /* Glassmorphic Container */
        .glass-panel {
            background: var(--bg-panel);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-glow);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-panel:hover {
            border-color: rgba(255, 107, 53, 0.2);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.07);
        }

        /* Top Header Glow Bar */
        .navbar-glow {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-glow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Navigation Pills */
        .nav-pills .nav-link {
            color: var(--text-muted);
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.2s;
            border: 1px solid transparent;
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--accent-orange), var(--accent-orange-hover));
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
        }
        .nav-pills .nav-link:hover:not(.active) {
            background: rgba(0, 0, 0, 0.03);
            color: var(--text-main);
            border-color: rgba(0, 0, 0, 0.02);
        }

        /* Custom Form Controls */
        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(0, 0, 0, 0.1);
            color: var(--text-main);
            border-radius: 10px;
            padding: 12px;
            transition: all 0.2s;
        }
        .form-control:focus, .form-select:focus {
            background-color: #fff;
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 3px var(--primary-glow);
            color: var(--text-main);
        }
        .form-control::placeholder {
            color: #94a3b8;
        }

        /* Dynamic Tenant Branding Sandbox style */
        .tenant-branded-preview {
            font-family: var(--tenant-font);
            background: #ffffff;
            border: 2px solid var(--tenant-primary);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            color: var(--text-main);
        }
        .tenant-bg-primary {
            background-color: var(--tenant-primary) !important;
            color: #fff;
        }
        .tenant-text-primary {
            color: var(--tenant-primary) !important;
        }
        .tenant-border-primary {
            border-color: var(--tenant-primary) !important;
        }
        .tenant-btn-primary {
            background: var(--tenant-primary);
            border: 1px solid var(--tenant-primary);
            color: #fff;
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.2s;
        }
        .tenant-btn-primary:hover {
            filter: brightness(1.1);
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.25);
            color: #fff;
        }

        /* Neon Indicators */
        .indicator-pulse {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 8px currentColor;
        }
        .pulse-active {
            color: var(--accent-green);
            background-color: var(--accent-green);
            animation: pulse-glow 1.5s infinite;
        }
        .pulse-suspended {
            color: #e74c3c;
            background-color: #e74c3c;
            animation: pulse-glow-red 1.5s infinite;
        }

        @keyframes pulse-glow {
            0% { box-shadow: 0 0 0 0 rgba(46, 204, 113, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(46, 204, 113, 0); }
            100% { box-shadow: 0 0 0 0 rgba(46, 204, 113, 0); }
        }
        @keyframes pulse-glow-red {
            0% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(231, 76, 60, 0); }
            100% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0); }
        }

        /* Spin Wheel Game canvas container */
        #spin-wheel-canvas {
            border: 5px solid #cbd5e1;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: transform 4s cubic-bezier(0.1, 0.8, 0.3, 1);
        }

        /* Floating Role Selector Badge */
        .floating-role-badge {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 2000;
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid var(--accent-orange);
            box-shadow: 0 8px 30px rgba(255, 107, 53, 0.2);
            border-radius: 30px;
            padding: 12px 24px;
            backdrop-filter: blur(10px);
            cursor: pointer;
            transition: all 0.3s;
            color: var(--text-main);
        }
        .floating-role-badge:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 40px rgba(255, 107, 53, 0.3);
        }

        /* Table Card Grid Status Styles */
        .table-card {
            cursor: pointer;
            transition: all 0.2s;
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .table-card:hover {
            border-color: rgba(255, 107, 53, 0.3);
            transform: translateY(-2px);
        }
        .table-card.available {
            border-left: 5px solid var(--accent-green);
        }
        .table-card.occupied {
            border-left: 5px solid #e74c3c;
        }
        .table-card.reserved {
            border-left: 5px solid #f39c12;
        }

        /* Interactive Ticket (KDS Card) */
        .kds-card {
            border-top: 4px solid var(--accent-orange);
            background: #ffffff !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            border-radius: 12px;
            min-height: 180px;
        }
        .kds-cooking {
            border-top-color: #f1c40f;
        }
        .kds-ready {
            border-top-color: var(--accent-green);
        }

        /* CSS for loyalty scratch card simulation */
        .scratch-container {
            position: relative;
            width: 200px;
            height: 80px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            display: inline-block;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.1);
            border: 1px solid #e2e8f0;
        }
        .scratch-base {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #0f172a;
            font-size: 1.1rem;
        }
        .scratch-cover {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #cbd5e1, #94a3b8);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.5s;
        }
        .scratch-cover.scratched {
            opacity: 0;
            pointer-events: none;
        }
        
        /* Custom Light Table Styling overrides */
        .table {
            color: var(--text-main) !important;
        }
        .table th {
            color: var(--text-muted) !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
        }
        .table td {
            color: var(--text-main) !important;
        }
        .table-striped>tbody>tr:nth-of-type(odd)>* {
            --bs-table-color-type: var(--text-main);
            --bs-table-bg-type: rgba(0, 0, 0, 0.015);
        }
        
        .card-custom-bg {
            background-color: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
        }
        
        /* Modal updates */
        .modal-content-light {
            background-color: #ffffff !important;
            color: var(--text-main) !important;
            border: 0 !important;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1) !important;
            border-radius: 16px;
        }
        .modal-header-light {
            border-bottom: 1px solid #f1f5f9 !important;
        }
    </style>
</head>
<body onload="initApp()">

    <!-- Unified Login Portal Overlay -->
    <div id="login-portal" class="d-flex align-items-center justify-content-center min-vh-100 p-3" style="background: radial-gradient(circle at 50% 50%, #fff7ed 0%, #ffffff 100%) !important;">
        <div class="card shadow border-0 p-4 w-100" style="max-width: 440px; border-radius: 16px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(8px);">
            <div class="text-center mb-4">
                <span class="fs-1">🛡️</span>
                <h3 class="fw-bold tracking-tight text-dark mt-2 mb-0">Restaurant<span class="text-warning">OS</span></h3>
                <p class="text-muted small">Enterprise White-Label Multi-Tenant SaaS Portal</p>
            </div>
            <div id="login-error-alert" class="alert alert-danger d-none py-2 px-3 small"></div>
            <form id="login-form" onsubmit="handleLoginSubmit(event)">
                <div class="mb-3">
                    <label class="form-label text-muted small fw-semibold">Email Address</label>
                    <input type="email" id="login-email" class="form-control py-2" placeholder="e.g. owner@pizzapalace.com" required style="border-radius: 8px;">
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-semibold">Password</label>
                    <input type="password" id="login-password" class="form-control py-2" placeholder="••••••••" required style="border-radius: 8px;">
                </div>
                <button type="submit" class="btn btn-warning text-white w-100 py-2 fw-semibold mb-3" style="border-radius: 8px;"><i class="fa-solid fa-right-to-bracket me-2"></i>Sign In</button>
            </form>
            
            <div class="border-top pt-3 text-center">
                <p class="small text-muted mb-2">Are you a guest customer at a restaurant table?</p>
                <button class="btn btn-sm btn-outline-secondary w-100 py-1.5" onclick="enterGuestCustomerSession()"><i class="fa-solid fa-qrcode me-2"></i>Access Table QR Ordering</button>
            </div>

            <!-- Quick Login Helpers -->
            <div class="mt-4 p-3 rounded border border-warning-subtle text-dark small" style="background-color: #fffaf0;">
                <strong class="d-block mb-1"><i class="fa-solid fa-circle-info me-1"></i>Sample Credentials:</strong>
                <ul class="mb-0 ps-3">
                    <li><strong>Super Admin:</strong> <code>admin@restaurantos.com</code> / <code>password</code></li>
                    <li><strong>Restaurant Owner:</strong> <code>owner@pizzapalace.com</code> / <code>password</code></li>
                    <li><strong>Restaurant Staff:</strong> <code>waiter@pizzapalace.com</code> / <code>password</code></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Main Workspace Container (Initially Hidden) -->
    <div id="main-workspace" class="d-none">
        <!-- Top Glow Header -->
        <nav class="navbar navbar-light navbar-glow py-3">
            <div class="container-fluid px-4">
                <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                    <span class="fs-3">🛡️</span>
                    <div>
                        <h5 class="m-0 font-monospace fw-bold tracking-tight text-dark">Restaurant<span class="text-warning">OS</span></h5>
                        <small class="text-muted fs-7">Enterprise White-Label Multi-Tenant SaaS</small>
                    </div>
                </a>
                <div class="d-flex align-items-center gap-4">
                    <div class="d-none d-md-flex align-items-center gap-3">
                        <div class="text-end" id="platform-commission-container">
                            <small class="text-muted block">Platform Commission</small>
                            <h6 class="m-0 text-success fw-bold" id="platform-commission-stat">$0.00 (5% Commission)</h6>
                        </div>
                        <div class="text-end border-start ps-3" id="platform-revenue-container">
                            <small class="text-muted block">Total SaaS Revenue</small>
                            <h6 class="m-0 text-warning fw-bold" id="total-saas-revenue-stat">$0.00</h6>
                        </div>
                    </div>
                    <span class="badge bg-light border border-warning py-2 px-3 text-dark" id="active-tenant-badge">
                        Super Admin Context
                    </span>
                    <button class="btn btn-sm btn-outline-danger" onclick="handleLogout()"><i class="fa-solid fa-sign-out me-1"></i>Log Out</button>
                </div>
            </div>
        </nav>

    <!-- Main Workspace Container -->
    <div class="container-fluid p-4">
        <!-- Dashboard Navigation Pills -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <ul class="nav nav-pills" id="role-nav-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-superadmin-tab" data-bs-toggle="pill" data-bs-target="#pills-superadmin" type="button" role="tab" aria-selected="true" onclick="changeContext('superadmin')">
                        <i class="fa-solid fa-server-security me-2"></i>Super Admin
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-owner-tab" data-bs-toggle="pill" data-bs-target="#pills-owner" type="button" role="tab" aria-selected="false" onclick="changeContext('owner')">
                        <i class="fa-solid fa-store me-2"></i>Restaurant Owner
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-staff-tab" data-bs-toggle="pill" data-bs-target="#pills-staff" type="button" role="tab" aria-selected="false" onclick="changeContext('staff')">
                        <i class="fa-solid fa-users-gear me-2"></i>Staff (KDS & Floor)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-customer-tab" data-bs-toggle="pill" data-bs-target="#pills-customer" type="button" role="tab" aria-selected="false" onclick="changeContext('customer')">
                        <i class="fa-solid fa-burger me-2"></i>Customer QR Ordering
                    </button>
                </li>
            </ul>

            <!-- Dynamic Tenant Selector (Affects Owner, Staff, and Customer panels) -->
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small">Select Tenant Restaurant:</span>
                <select class="form-select form-select-sm" style="width: 200px;" id="global-tenant-selector" onchange="onTenantChanged(this.value)">
                    <!-- Options loaded dynamically -->
                </select>
            </div>
        </div>

        <hr class="my-3" style="border-color: rgba(0,0,0,0.08);">

        <!-- Tab Contents -->
        <div class="tab-content" id="pills-tabContent">
            
            <!-- SECTION 1: SUPER ADMIN DASHBOARD -->
            <div class="tab-pane fade show active" id="pills-superadmin" role="tabpanel" aria-labelledby="pills-superadmin-tab">
                <div class="row g-4">
                    <!-- Metrics Row -->
                    <div class="col-md-3">
                        <div class="glass-panel p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="text-muted small text-uppercase">Total Restaurants</span>
                                    <h3 class="mt-2 mb-0 fw-bold text-dark" id="stat-total-tenants">0</h3>
                                </div>
                                <span class="badge bg-primary-subtle text-primary p-2 fs-5">🏢</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="glass-panel p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="text-muted small text-uppercase">Total Active Orders</span>
                                    <h3 class="mt-2 mb-0 fw-bold text-info" id="stat-total-orders">0</h3>
                                </div>
                                <span class="badge bg-info-subtle text-info p-2 fs-5">📋</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="glass-panel p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="text-muted small text-uppercase">Total Branch Count</span>
                                    <h3 class="mt-2 mb-0 fw-bold text-success" id="stat-total-branches">0</h3>
                                </div>
                                <span class="badge bg-success-subtle text-success p-2 fs-5">📍</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="glass-panel p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="text-muted small text-uppercase">Subscribed Users</span>
                                    <h3 class="mt-2 mb-0 fw-bold text-warning" id="stat-total-users">0</h3>
                                </div>
                                <span class="badge bg-warning-subtle text-warning p-2 fs-5">👥</span>
                            </div>
                        </div>
                    </div>

                    <!-- SVGs Dashboard Charts -->
                    <div class="col-lg-8">
                        <div class="glass-panel p-4 h-100">
                            <h5 class="mb-4 text-dark font-monospace"><i class="fa-solid fa-chart-line me-2 text-warning"></i>SaaS Revenue Trend (SaaS Plans + 5% Ordering Commission)</h5>
                            <!-- SVG Custom Line Graph -->
                            <div style="position: relative; height: 260px; width: 100%;">
                                <svg id="saas-revenue-chart" viewBox="0 0 600 240" style="width:100%; height:100%;">
                                    <!-- Grid lines -->
                                    <line x1="40" y1="40" x2="580" y2="40" stroke="rgba(0,0,0,0.03)" />
                                    <line x1="40" y1="90" x2="580" y2="90" stroke="rgba(0,0,0,0.03)" />
                                    <line x1="40" y1="140" x2="580" y2="140" stroke="rgba(0,0,0,0.03)" />
                                    <line x1="40" y1="190" x2="580" y2="190" stroke="rgba(0,0,0,0.03)" />
                                    <!-- Axes -->
                                    <line x1="40" y1="20" x2="40" y2="200" stroke="rgba(0,0,0,0.1)" stroke-width="2" />
                                    <line x1="40" y1="200" x2="580" y2="200" stroke="rgba(0,0,0,0.1)" stroke-width="2" />
                                    
                                    <!-- Dynamic Glowing Bezier line and area gradient -->
                                    <defs>
                                        <linearGradient id="area-grad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#ff6b35" stop-opacity="0.25"/>
                                            <stop offset="100%" stop-color="#ff6b35" stop-opacity="0"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M 40 180 Q 150 120, 260 140 T 480 80 T 580 50 L 580 200 L 40 200 Z" fill="url(#area-grad)" />
                                    <path d="M 40 180 Q 150 120, 260 140 T 480 80 T 580 50" fill="none" stroke="#ff6b35" stroke-width="3" filter="drop-shadow(0px 0px 8px rgba(255, 107, 53, 0.4))" />
                                    
                                    <!-- Labels -->
                                    <text x="15" y="45" fill="#64748b" font-size="10">High</text>
                                    <text x="15" y="115" fill="#64748b" font-size="10">Mid</text>
                                    <text x="15" y="195" fill="#64748b" font-size="10">Low</text>
                                    <text x="40" y="215" fill="#64748b" font-size="9">Jan</text>
                                    <text x="148" y="215" fill="#64748b" font-size="9">Feb</text>
                                    <text x="256" y="215" fill="#64748b" font-size="9">Mar</text>
                                    <text x="364" y="215" fill="#64748b" font-size="9">Apr</text>
                                    <text x="472" y="215" fill="#64748b" font-size="9">May</text>
                                    <text x="560" y="215" fill="#64748b" font-size="9">Jun (Live)</text>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Onboard New Tenant -->
                    <div class="col-lg-4">
                        <div class="glass-panel p-4 h-100">
                            <h5 class="mb-4 text-dark font-monospace"><i class="fa-solid fa-plus-circle me-2 text-success"></i>Onboard Tenant Restaurant</h5>
                            <form id="onboard-tenant-form" onsubmit="handleOnboardTenant(event)">
                                <div class="mb-3">
                                    <label class="form-label text-muted small">Company Name</label>
                                    <input type="text" class="form-control form-control-sm" id="onboard-company-name" required placeholder="e.g. Tandoori Nights">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted small">Domain Name / Subdomain</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" id="onboard-slug" required placeholder="tandoori-nights">
                                        <span class="input-group-text bg-light border text-muted">.restaurantos.com</span>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label text-muted small">Subscription Plan</label>
                                        <select class="form-select form-select-sm" id="onboard-plan">
                                            <!-- Plans loaded dynamically -->
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label text-muted small">Custom Domain (Optional)</label>
                                        <input type="text" class="form-control form-control-sm" id="onboard-custom-domain" placeholder="tandoorinights.com">
                                    </div>
                                </div>
                                <div class="border-top my-3 pt-2" style="border-color: rgba(0,0,0,0.08);">
                                    <h6 class="text-warning small mb-3">Restaurant Owner Account Details</h6>
                                    <div class="mb-2">
                                        <input type="text" class="form-control form-control-sm" id="onboard-owner-name" required placeholder="Owner Full Name">
                                    </div>
                                    <div class="mb-2">
                                        <input type="email" class="form-control form-control-sm" id="onboard-owner-email" required placeholder="Owner Email (Login)">
                                    </div>
                                    <div class="mb-3">
                                        <input type="password" class="form-control form-control-sm" id="onboard-owner-password" required placeholder="Login Password">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-sm btn-warning text-white w-100 py-2"><i class="fa-solid fa-bolt-lightning me-2"></i>Create & Provision Tenant</button>
                            </form>
                        </div>
                    </div>

                    <!-- Tenants List & Domain SSL Verification -->
                    <div class="col-12">
                        <div class="glass-panel p-4">
                            <h5 class="mb-4 text-dark font-monospace"><i class="fa-solid fa-list-check me-2 text-warning"></i>Manage SaaS Onboarded Restaurants</h5>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0" id="tenants-table">
                                    <thead>
                                        <tr class="border-light">
                                            <th>Tenant Name</th>
                                            <th>Subdomain</th>
                                            <th>Custom Domain</th>
                                            <th>SSL Status</th>
                                            <th>Active Subscription</th>
                                            <th>Trial End</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tenants-table-body">
                                        <!-- Loaded dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: RESTAURANT OWNER DASHBOARD -->
            <div class="tab-pane fade" id="pills-owner" role="tabpanel" aria-labelledby="pills-owner-tab">
                <div class="row g-4">
                    <!-- Owner Context Branding Notice -->
                    <div class="col-12">
                        <div class="glass-panel p-3 border-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h6 class="m-0 text-warning fw-bold font-monospace"><i class="fa-solid fa-triangle-exclamation me-2"></i>Dynamic Tenant Context: <span id="owner-active-tenant-title">None</span></h6>
                                <small class="text-muted">This panel adapts its branding, catalog list, stock limits, and table QRs dynamically to the selected restaurant tenant!</small>
                            </div>
                            <!-- Quick SSL Verify Trigger -->
                            <div id="ssl-verify-widget"></div>
                        </div>
                    </div>

                    <!-- Left Column - Branding Customizer & Inventory Tracker -->
                    <div class="col-lg-4">
                        <!-- Theme Builder -->
                        <div class="glass-panel p-4 mb-4">
                            <h5 class="mb-3 text-dark font-monospace"><i class="fa-solid fa-palette me-2 text-warning"></i>Branding & Theme Builder</h5>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Branding Logo Emoji</label>
                                <input type="text" class="form-control form-control-sm text-center fs-4" id="theme-logo-emoji" style="max-width: 80px;" maxlength="2" placeholder="🍕">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label text-muted small">Primary Color</label>
                                    <input type="color" class="form-control form-control-color w-100" id="theme-primary" value="#ff6b35">
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-muted small">Secondary Color</label>
                                    <input type="color" class="form-control form-control-color w-100" id="theme-secondary" value="#2ecc71">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Font Style</label>
                                <select class="form-select form-select-sm" id="theme-font">
                                    <option value="Outfit">Outfit</option>
                                    <option value="'Space Grotesk'">Space Grotesk</option>
                                    <option value="monospace">System Code Monospace</option>
                                </select>
                            </div>
                            <button class="btn btn-sm btn-outline-warning w-100" onclick="saveThemeCustomizer()"><i class="fa-solid fa-floppy-disk me-2"></i>Apply & Save Brand Settings</button>
                        </div>

                        <!-- Inventory alerts -->
                        <div class="glass-panel p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="m-0 text-dark font-monospace"><i class="fa-solid fa-boxes-stacked me-2 text-danger"></i>Raw Stock Alerts</h5>
                                <span class="badge bg-danger" id="low-stock-count-badge">0 Warning</span>
                            </div>
                            <div class="d-flex flex-column gap-3" id="inventory-alert-list">
                                <!-- Loaded dynamically -->
                            </div>
                            <!-- Restock Modal Trigger -->
                            <hr style="border-color: rgba(0,0,0,0.08);">
                            <button class="btn btn-sm btn-dark w-100" data-bs-toggle="modal" data-bs-target="#restockModal"><i class="fa-solid fa-cart-shopping me-2"></i>Restock Raw Ingredients</button>
                        </div>
                    </div>

                    <!-- Middle Column - Menu Builder & Catalog -->
                    <div class="col-lg-8">
                        <div class="glass-panel p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                                <h5 class="m-0 text-dark font-monospace"><i class="fa-solid fa-utensils me-2 text-success"></i>Product Menu Catalog Manager</h5>
                                <button class="btn btn-sm btn-warning text-white" onclick="openCreateProductModal()"><i class="fa-solid fa-plus me-1"></i>Add Menu Product</button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">
                                    <thead>
                                        <tr class="border-light">
                                            <th>Product Name</th>
                                            <th>Category</th>
                                            <th>Base Price</th>
                                            <th>Dietary Tags</th>
                                            <th>Calories</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="owner-products-table-body">
                                        <!-- Loaded dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom row - Table layouts and QR Simulator list -->
                    <div class="col-md-6">
                        <div class="glass-panel p-4 h-100">
                            <h5 class="mb-4 text-dark font-monospace"><i class="fa-solid fa-qrcode me-2 text-warning"></i>Dining Tables & QR Code Generator</h5>
                            <div class="table-responsive">
                                <table class="table table-striped align-middle m-0">
                                    <thead>
                                        <tr class="border-light">
                                            <th>Table No.</th>
                                            <th>Floor Area</th>
                                            <th>Capacity</th>
                                            <th>Status</th>
                                            <th>QR Code Link</th>
                                        </tr>
                                    </thead>
                                    <tbody id="owner-tables-list-body">
                                        <!-- Table lists loaded dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Staff management roster -->
                    <div class="col-md-6">
                        <div class="glass-panel p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="m-0 text-dark font-monospace"><i class="fa-solid fa-id-card me-2 text-info"></i>Staff Roster & Attendance</h5>
                                <button class="btn btn-sm btn-warning text-white" onclick="openAddStaffModal()"><i class="fa-solid fa-plus me-1"></i>Add Staff</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped align-middle m-0">
                                    <thead>
                                        <tr class="border-light">
                                            <th>Staff Name</th>
                                            <th>Role</th>
                                            <th>Email</th>
                                            <th>Attendance Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="owner-staff-list-body">
                                        <!-- Loaded dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: STAFF PORTAL (KDS & FLOOR PLAN) -->
            <div class="tab-pane fade" id="pills-staff" role="tabpanel" aria-labelledby="pills-staff-tab">
                <div class="row g-4">
                    <!-- Dining Floor Map Grid -->
                    <div class="col-lg-5">
                        <div class="glass-panel p-4 h-100">
                            <h5 class="mb-4 text-dark font-monospace"><i class="fa-solid fa-map me-2 text-success"></i>Interactive Dining Table Floor Grid</h5>
                            <div class="row g-3" id="staff-floor-grid">
                                <!-- Loaded dynamically with T01 - T08 buttons -->
                            </div>
                            
                            <!-- Table Detail Card -->
                            <div class="mt-4 p-3 glass-panel d-none" id="table-details-panel">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="m-0 text-warning fw-bold" id="detail-table-number">Table Details</h6>
                                    <span class="badge bg-secondary" id="detail-table-status">Available</span>
                                </div>
                                <div id="detail-active-order-summary" class="mb-3 text-muted small">
                                    No active order at this table. Click another table.
                                </div>
                                <div class="d-flex gap-2" id="table-action-buttons">
                                    <!-- Settle bill / split bill details shown dynamically -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kitchen Display System (KDS) -->
                    <div class="col-lg-7">
                        <div class="glass-panel p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                                <h5 class="m-0 text-dark font-monospace"><i class="fa-solid fa-kitchen-set me-2 text-danger"></i>Kitchen Display System (KDS) Queue</h5>
                                <span class="badge bg-light border text-dark" id="kds-ticket-count-badge">0 Pending Tickets</span>
                            </div>

                            <div class="row row-cols-1 row-cols-md-2 g-3" id="kds-ticket-grid">
                                <!-- Dynamic Cooking ticket orders loaded here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: CUSTOMER PORTAL -->
            <div class="tab-pane fade" id="pills-customer" role="tabpanel" aria-labelledby="pills-customer-tab">
                <div class="row g-4 justify-content-center">
                    
                    <!-- Customer QR / Session Starter Simulator -->
                    <div class="col-md-5" id="customer-session-starter-col">
                        <div class="glass-panel p-4 text-center">
                            <span class="fs-1">📱</span>
                            <h4 class="mt-3 text-dark">Simulate QR Table Ordering</h4>
                            <p class="text-muted small">Normally, a customer scans a table QR code and accesses the branch menu directly. Click below to simulate table dining ordering.</p>
                            <div class="mb-4">
                                <select class="form-select form-select-sm text-center d-inline-block w-auto mx-auto" id="simulator-table-select">
                                    <!-- Table select loaded dynamically -->
                                </select>
                            </div>
                            <button class="btn btn-warning text-white" onclick="simulateQrScan()"><i class="fa-solid fa-qrcode me-2"></i>Scan QR & Start Ordering</button>
                        </div>
                    </div>

                    <!-- Customer Branded Sandbox Interface (Active once scanned) -->
                    <div class="col-md-9 d-none" id="customer-menu-sandbox-col">
                        <div class="tenant-branded-preview">
                            <!-- Branded Header -->
                            <div class="d-flex justify-content-between align-items-center border-bottom tenant-border-primary pb-3 mb-3 flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fs-2" id="customer-brand-logo">🍕</span>
                                    <div>
                                        <h4 class="m-0 text-dark fw-bold" id="customer-brand-title">Restaurant Loading...</h4>
                                        <span class="badge bg-secondary small" id="customer-session-details">Table: T03</span>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-outline-danger" onclick="exitCustomerSession()"><i class="fa-solid fa-sign-out me-2"></i>Exit Store</button>
                            </div>

                            <!-- Carousel Smart Upsell & Loyalty Games -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="p-3 rounded card-custom-bg">
                                        <h6 class="text-warning small fw-bold mb-2"><i class="fa-solid fa-gamepad me-1"></i>Waiting for food? Spin & Win!</h6>
                                        <div class="d-flex align-items-center gap-3">
                                            <canvas id="spin-wheel-canvas" width="100" height="100" style="width: 100px; height: 100px;"></canvas>
                                            <div>
                                                <button class="btn btn-xs btn-warning text-white font-monospace py-1 px-2 fw-bold" onclick="spinWheel()" id="spin-btn">SPIN WHEEL</button>
                                                <div class="small text-muted mt-2" id="spin-result">Get free garlic bread!</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 rounded card-custom-bg">
                                        <h6 class="text-success small fw-bold mb-2"><i class="fa-solid fa-gift me-1"></i>Scratch Card Reward</h6>
                                        <div class="scratch-container text-center">
                                            <div class="scratch-base" id="scratch-base-text">20% OFF coupon!</div>
                                            <div class="scratch-cover" onclick="this.classList.add('scratched')" id="scratch-cover-div">SCRATCH HERE</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4">
                                <!-- Menu Display Section -->
                                <div class="col-lg-8">
                                    <h5 class="text-dark mb-3 font-monospace">Food Menu Dishes</h5>
                                    <div class="row g-3" id="customer-menu-grid">
                                        <!-- Loaded dynamically -->
                                    </div>
                                </div>

                                <!-- Cart Drawer Panel -->
                                <div class="col-lg-4">
                                    <div class="p-3 rounded card-custom-bg h-100">
                                        <h5 class="text-dark mb-3 font-monospace"><i class="fa-solid fa-cart-shopping me-2 tenant-text-primary"></i>My Cart</h5>
                                        <div id="cart-items-list" class="mb-4" style="max-height: 250px; overflow-y: auto;">
                                            <p class="text-muted small text-center my-4">Cart is empty. Tap menu items to add.</p>
                                        </div>
                                        
                                        <!-- Cart math -->
                                        <div class="border-top pt-3 small text-muted" style="border-color: rgba(0,0,0,0.08);">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Subtotal</span>
                                                <span id="cart-subtotal">$0.00</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2 text-success">
                                                <span>Special Reward Discount</span>
                                                <span id="cart-discount">-$0.00</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Tax (8%)</span>
                                                <span id="cart-tax">$0.00</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2" id="cart-delivery-row">
                                                <span>Delivery Fee</span>
                                                <span id="cart-delivery-fee">$0.00</span>
                                            </div>
                                            <hr style="border-color: rgba(0,0,0,0.08);">
                                            <div class="d-flex justify-content-between mb-3 text-dark fw-bold fs-6">
                                                <span>Total Bill</span>
                                                <span id="cart-total">$0.00</span>
                                            </div>
                                        </div>

                                        <!-- Checkout Options -->
                                        <div class="mb-3">
                                            <label class="form-label text-muted small">Select Payment Mode</label>
                                            <select class="form-select form-select-sm" id="checkout-payment-method">
                                                <option value="card">Credit/Debit Card (Stripe)</option>
                                                <option value="upi">UPI / PhonePe / Paytm</option>
                                                <option value="cash">Pay via Cash at Counter</option>
                                            </select>
                                        </div>

                                        <!-- Order Type Selection -->
                                        <div class="mb-3">
                                            <label class="form-label text-muted small">Order Type</label>
                                            <select class="form-select form-select-sm" id="checkout-order-type" onchange="toggleCartOrderType(this.value)">
                                                <option value="dine_in">Dine In (Table Service)</option>
                                                <option value="pickup">Self Pickup</option>
                                                <option value="delivery">Home Delivery</option>
                                            </select>
                                        </div>

                                        <button class="tenant-btn-primary w-100 py-2" onclick="placeCustomerOrder()"><i class="fa-solid fa-circle-check me-2"></i>Submit Order</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Live Order Tracking Board (Visible once submitted) -->
                            <div class="mt-4 p-3 rounded bg-white border tenant-border-primary d-none" id="customer-order-tracker">
                                <h6 class="text-dark fw-bold font-monospace mb-3"><i class="fa-solid fa-truck-ramp-box me-2 text-warning"></i>Live Kitchen Status Tracker</h6>
                                <div class="row text-center g-2 text-muted small">
                                    <div class="col" id="tracker-step-received">
                                        <div class="fs-4">📥</div>
                                        <div>Received</div>
                                    </div>
                                    <div class="col" id="tracker-step-cooking">
                                        <div class="fs-4">👨‍🍳</div>
                                        <div>Cooking</div>
                                    </div>
                                    <div class="col" id="tracker-step-ready">
                                        <div class="fs-4">🛎️</div>
                                        <div>Ready</div>
                                    </div>
                                    <div class="col" id="tracker-step-completed">
                                        <div class="fs-4">✔️</div>
                                        <div>Served</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Product Create/Edit Modal -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-light">
                <div class="modal-header modal-header-light">
                    <h5 class="modal-title font-monospace text-dark" id="productModalLabel">Add Menu Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="product-form" onsubmit="handleSaveProduct(event)">
                        <input type="hidden" id="product-modal-id">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Product Name</label>
                            <input type="text" class="form-control" id="product-modal-name" required placeholder="e.g. Garlic Bread Supreme">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Description</label>
                            <textarea class="form-control" id="product-modal-description" rows="2" placeholder="Brushed with garlic and topped with fresh mozzarella..."></textarea>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label text-muted small">Base Price ($)</label>
                                <input type="number" step="0.01" class="form-control" id="product-modal-price" required placeholder="9.99">
                            </div>
                            <div class="col-6">
                                <label class="form-label text-muted small">Calories (kcal)</label>
                                <input type="number" class="form-control" id="product-modal-calories" placeholder="320">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small">Category Group</label>
                            <select class="form-select" id="product-modal-category">
                                <!-- Categories loaded dynamically -->
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning text-white w-100">Save Product Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Restock Inventory Modal -->
    <div class="modal fade" id="restockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-light">
                <div class="modal-header modal-header-light">
                    <h5 class="modal-title font-monospace text-dark">Restock Raw Material</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="restock-form" onsubmit="handleRestockItem(event)">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Select Ingredient</label>
                            <select class="form-select" id="restock-item-select" required>
                                <!-- Loaded dynamically -->
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Restock Quantity</label>
                            <input type="number" step="0.01" class="form-control" id="restock-quantity" required placeholder="10.00">
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small">Transaction Notes</label>
                            <input type="text" class="form-control" id="restock-notes" placeholder="e.g. Standard batch refill from Green Valley Produce">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Log Restocking Transaction</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Staff Create Modal -->
    <div class="modal fade" id="staffModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-light">
                <div class="modal-header modal-header-light">
                    <h5 class="modal-title font-monospace text-dark">Add Staff Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="staff-error-alert" class="alert alert-danger d-none py-2 px-3 small"></div>
                    <form id="staff-form" onsubmit="handleSaveStaff(event)">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Staff Name</label>
                            <input type="text" class="form-control" id="staff-modal-name" required placeholder="John Doe">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Email Address</label>
                            <input type="email" class="form-control" id="staff-modal-email" required placeholder="john@restaurant.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Password</label>
                            <input type="password" class="form-control" id="staff-modal-password" required placeholder="••••••••" minlength="6">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small">Role / Job Title</label>
                            <select class="form-select" id="staff-modal-role" required>
                                <option value="waiter">Waiter / Server</option>
                                <option value="chef">Chef / Kitchen Staff</option>
                                <option value="cashier">Cashier</option>
                                <option value="manager">Branch Manager</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small">Assign Branch</label>
                            <select class="form-select" id="staff-modal-branch" required>
                                <!-- Loaded dynamically based on owner branches -->
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning text-white w-100">Add Staff Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    </div> <!-- Close main-workspace -->

    <!-- Bootstrap Bundle JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Master SPA Javascript Logic -->
    <script>
        let appState = {
            tenants: [],
            products: [],
            categories: [],
            orders: [],
            staff: [],
            plans: [],
            invoices: [],
            auditLogs: []
        };

        let sessionUser = JSON.parse(sessionStorage.getItem('sessionUser')) || null;
        let playedOrderIds = new Set();

        let currentContext = 'superadmin'; // superadmin, owner, staff, customer
        let activeTenantId = null; 
        let activeBranchId = null;
        let activeTableId = null;
        let activeOrderForTrackerId = null;
        
        let clientCart = [];
        let winRewardDiscount = 0;
        let isSpinning = false;

        function playNotificationSound() {
            try {
                let ctx = new (window.AudioContext || window.webkitAudioContext)();
                
                // Beep 1
                let osc1 = ctx.createOscillator();
                let gain1 = ctx.createGain();
                osc1.connect(gain1);
                gain1.connect(ctx.destination);
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(587.33, ctx.currentTime); // D5
                gain1.gain.setValueAtTime(0.15, ctx.currentTime);
                gain1.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.15);
                osc1.start(ctx.currentTime);
                osc1.stop(ctx.currentTime + 0.15);

                // Beep 2 (offset)
                setTimeout(() => {
                    let osc2 = ctx.createOscillator();
                    let gain2 = ctx.createGain();
                    osc2.connect(gain2);
                    gain2.connect(ctx.destination);
                    osc2.type = 'sine';
                    osc2.frequency.setValueAtTime(880.00, ctx.currentTime); // A5
                    gain2.gain.setValueAtTime(0.15, ctx.currentTime);
                    gain2.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.2);
                    osc2.start(ctx.currentTime);
                    osc2.stop(ctx.currentTime + 0.2);
                }, 150);
            } catch(e) {
                console.error("Audio Context playback failed: ", e);
            }
        }

        function applyRoleSecurity() {
            if (!sessionUser) {
                // Check if QR parameters are present
                const urlParams = new URLSearchParams(window.location.search);
                const urlTenant = urlParams.get('tenant') || urlParams.get('tenant_id');
                const urlBranch = urlParams.get('branch') || urlParams.get('branch_id');
                const urlTable = urlParams.get('table') || urlParams.get('table_id');
                
                if (urlTenant && urlBranch && urlTable) {
                    // Log in as guest customer
                    sessionUser = {
                        role: 'customer',
                        tenant_id: parseInt(urlTenant),
                        branch_id: parseInt(urlBranch),
                        table_id: parseInt(urlTable),
                        name: 'Guest Customer'
                    };
                    activeTenantId = sessionUser.tenant_id;
                    activeBranchId = sessionUser.branch_id;
                    activeTableId = sessionUser.table_id;
                    sessionStorage.setItem('sessionUser', JSON.stringify(sessionUser));
                } else {
                    // Show login overlay, hide main workspace
                    document.getElementById('login-portal').classList.remove('d-none');
                    document.getElementById('login-portal').classList.add('d-flex');
                    document.getElementById('main-workspace').classList.add('d-none');
                    return false;
                }
            }

            // Show main workspace, hide login portal
            document.getElementById('login-portal').classList.add('d-none');
            document.getElementById('login-portal').classList.remove('d-flex');
            document.getElementById('main-workspace').classList.remove('d-none');

            // Hide/Show portal tabs based on role
            const role = sessionUser.role;
            const tabs = {
                'superadmin': 'pills-superadmin-tab',
                'owner': 'pills-owner-tab',
                'staff': 'pills-staff-tab', // waiter, chef, cashier, manager
                'customer': 'pills-customer-tab'
            };

            // Map sub-roles to staff category
            let resolvedRole = role;
            if (['waiter', 'chef', 'cashier', 'manager'].includes(role)) {
                resolvedRole = 'staff';
            }
            if (role === 'super_admin') {
                resolvedRole = 'superadmin';
            }

            // Hide all tab buttons first
            Object.values(tabs).forEach(tabId => {
                let btn = document.getElementById(tabId);
                if (btn) btn.parentElement.classList.add('d-none');
            });

            // Show authorized tab button
            let activeTabId = tabs[resolvedRole];
            if (activeTabId) {
                let btn = document.getElementById(activeTabId);
                if (btn) {
                    btn.parentElement.classList.remove('d-none');
                    if (!btn.classList.contains('active')) {
                        let tabObj = bootstrap.Tab.getOrCreateInstance(btn);
                        tabObj.show();
                    }
                    currentContext = resolvedRole;
                }
            }

            // Set contextual parameters
            if (resolvedRole === 'superadmin') {
                // Super admin can select any tenant
                document.getElementById('global-tenant-selector').parentElement.classList.remove('d-none');
                let platformCom = document.getElementById('platform-commission-container');
                if (platformCom) platformCom.parentElement.classList.remove('d-none');
            } else {
                // Non-superadmin is locked to their specific tenant
                document.getElementById('global-tenant-selector').parentElement.classList.add('d-none');
                let platformCom = document.getElementById('platform-commission-container');
                if (platformCom) platformCom.parentElement.classList.add('d-none');
                
                if (sessionUser.tenant_id) {
                    activeTenantId = sessionUser.tenant_id;
                    if (sessionUser.branch_id) {
                        activeBranchId = sessionUser.branch_id;
                    }
                }
            }

            // Update user badge text
            let badge = document.getElementById('active-tenant-badge');
            if (badge) {
                if (resolvedRole === 'superadmin') {
                    badge.innerText = `Super Admin | ${sessionUser.name}`;
                } else {
                    let tenant = appState.tenants.find(t => t.id === activeTenantId);
                    let company = tenant ? tenant.company_name : 'Restaurant';
                    badge.innerText = `${sessionUser.role.toUpperCase()} | ${company} (${sessionUser.name})`;
                }
            }

            return true;
        }

        async function handleLoginSubmit(event) {
            event.preventDefault();
            let email = document.getElementById('login-email').value;
            let password = document.getElementById('login-password').value;
            let errorAlert = document.getElementById('login-error-alert');
            errorAlert.classList.add('d-none');

            try {
                let res = await fetch('/api/login', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({email, password})
                });
                let data = await res.json();
                if (data.success) {
                    sessionUser = data.user;
                    sessionStorage.setItem('sessionUser', JSON.stringify(sessionUser));
                    
                    // Lock active tenant if not superadmin
                    if (sessionUser.tenant_id) {
                        activeTenantId = sessionUser.tenant_id;
                        onTenantChanged(activeTenantId);
                    }
                    
                    applyRoleSecurity();
                    fetchState();
                } else {
                    errorAlert.innerText = data.message || "Invalid credentials.";
                    errorAlert.classList.remove('d-none');
                }
            } catch(e) {
                console.error("Login error: ", e);
                errorAlert.innerText = "Connection failed. Please try again.";
                errorAlert.classList.remove('d-none');
            }
        }

        function handleLogout() {
            sessionUser = null;
            sessionStorage.removeItem('sessionUser');
            // Clear URL params if guest customer exits
            if (window.location.search) {
                window.history.pushState({}, document.title, window.location.pathname);
            }
            // Reset views
            document.getElementById('login-portal').classList.remove('d-none');
            document.getElementById('login-portal').classList.add('d-flex');
            document.getElementById('main-workspace').classList.add('d-none');
            document.getElementById('login-form').reset();
        }

        function enterGuestCustomerSession() {
            let tenantId = appState.tenants.length > 0 ? appState.tenants[0].id : 1;
            let tenant = appState.tenants.find(t => t.id === tenantId);
            let branchId = (tenant && tenant.branches.length > 0) ? tenant.branches[0].id : 1;
            let tableId = (tenant && tenant.branches.length > 0 && tenant.branches[0].tables.length > 0) ? tenant.branches[0].tables[0].id : 1;

            sessionUser = {
                role: 'customer',
                tenant_id: tenantId,
                branch_id: branchId,
                table_id: tableId,
                name: 'Guest Customer'
            };
            activeTenantId = tenantId;
            activeBranchId = branchId;
            activeTableId = tableId;
            sessionStorage.setItem('sessionUser', JSON.stringify(sessionUser));

            applyRoleSecurity();
            onTenantChanged(activeTenantId);
            
            document.getElementById('customer-session-starter-col').classList.add('d-none');
            document.getElementById('customer-menu-sandbox-col').classList.remove('d-none');
            
            renderCustomerMenu();
        }

        function openAddStaffModal() {
            let select = document.getElementById('staff-modal-branch');
            select.innerHTML = '';
            
            let tenant = appState.tenants.find(t => t.id === activeTenantId);
            if (tenant) {
                tenant.branches.forEach(b => {
                    let opt = document.createElement('option');
                    opt.value = b.id;
                    opt.innerText = b.name;
                    select.appendChild(opt);
                });
            }
            
            document.getElementById('staff-error-alert').classList.add('d-none');
            document.getElementById('staff-form').reset();
            let modal = new bootstrap.Modal(document.getElementById('staffModal'));
            modal.show();
        }

        async function handleSaveStaff(event) {
            event.preventDefault();
            
            let name = document.getElementById('staff-modal-name').value;
            let email = document.getElementById('staff-modal-email').value;
            let password = document.getElementById('staff-modal-password').value;
            let role = document.getElementById('staff-modal-role').value;
            let branch_id = parseInt(document.getElementById('staff-modal-branch').value);
            
            try {
                let res = await fetch('/api/staff/save', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        tenant_id: activeTenantId,
                        name,
                        email,
                        password,
                        role,
                        branch_id
                    })
                });
                
                let data = await res.json();
                if (data.success) {
                    let modalEl = document.getElementById('staffModal');
                    let modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    
                    fetchState();
                    alert(`Staff account for ${name} created successfully!`);
                } else {
                    let alertEl = document.getElementById('staff-error-alert');
                    alertEl.innerText = data.error || "Failed to create staff account.";
                    alertEl.classList.remove('d-none');
                }
            } catch (err) {
                console.error("Staff save error:", err);
            }
        }

        // Fetch master platform data from backend
        async function fetchState() {
            try {
                let response = await fetch('/api/dashboard-data');
                let result = await response.json();
                if (result.success) {
                    // Check for new 'received' orders to play sound
                    if (appState && appState.orders) {
                        let newReceivedOrders = result.orders.filter(o => 
                            o.status === 'received' && 
                            o.tenant_id === activeTenantId && 
                            !playedOrderIds.has(o.id)
                        );
                        if (newReceivedOrders.length > 0) {
                            newReceivedOrders.forEach(o => playedOrderIds.add(o.id));
                            playNotificationSound();
                        }
                    } else if (result.orders) {
                        // First load - populate initial list to avoid noise
                        result.orders.forEach(o => {
                            if (o.status === 'received') playedOrderIds.add(o.id);
                        });
                    }

                    appState = result;
                    
                    // Run role security checking
                    applyRoleSecurity();

                    renderContext();
                } else {
                    console.error("Failed to load platform data:", result.error);
                }
            } catch (err) {
                console.error("AJAX Error:", err);
            }
        }

        // Initialize App
        function initApp() {
            fetchState();
            // Polling for real-time status simulation updates every 4 seconds
            setInterval(fetchState, 4000);
            initWheel();
        }

        // On Tenant dropdown change
        function onTenantChanged(val) {
            activeTenantId = parseInt(val);
            let tenant = appState.tenants.find(t => t.id === activeTenantId);
            if (tenant) {
                activeBranchId = tenant.branches.length > 0 ? tenant.branches[0].id : null;
                // Update White Label Settings Variables
                document.documentElement.style.setProperty('--tenant-primary', tenant.theme_settings.primary_color || '#3498db');
                document.documentElement.style.setProperty('--tenant-secondary', tenant.theme_settings.secondary_color || '#2ecc71');
                document.documentElement.style.setProperty('--tenant-font', tenant.theme_settings.font_family || 'Outfit');
                
                // Set logo and texts
                document.getElementById('customer-brand-logo').innerText = tenant.logo || '🍕';
                document.getElementById('customer-brand-title').innerText = tenant.company_name;
            }
            renderContext();
        }

        function changeContext(role) {
            currentContext = role;
            
            // Set badge text
            let badge = document.getElementById('active-tenant-badge');
            if (role === 'superadmin') {
                badge.innerText = "Super Admin Context";
                badge.className = "badge bg-light border border-warning py-2 px-3 text-dark";
            } else {
                let tenant = appState.tenants.find(t => t.id === activeTenantId);
                let title = tenant ? tenant.company_name : 'No Tenant Selected';
                badge.innerText = `${role.toUpperCase()} | ${title}`;
                badge.className = "badge bg-light border border-warning py-2 px-3 text-dark";
            }
            renderContext();
        }

        // Cycle Roles on Floating ring button click
        function cycleRoles() {
            const tabs = ['pills-superadmin-tab', 'pills-owner-tab', 'pills-staff-tab', 'pills-customer-tab'];
            let activeIdx = tabs.findIndex(id => document.getElementById(id).classList.contains('active'));
            let nextIdx = (activeIdx + 1) % tabs.length;
            
            let nextTab = document.getElementById(tabs[nextIdx]);
            let tabObj = new bootstrap.Tab(nextTab);
            tabObj.show();
            
            let roleMap = ['superadmin', 'owner', 'staff', 'customer'];
            changeContext(roleMap[nextIdx]);
        }

        // Render Current Views based on state
        function renderContext() {
            // Load global tenant selector if empty
            let selector = document.getElementById('global-tenant-selector');
            if (selector.options.length === 0 && appState.tenants.length > 0) {
                selector.innerHTML = '';
                appState.tenants.forEach(t => {
                    let opt = document.createElement('option');
                    opt.value = t.id;
                    opt.innerText = t.company_name;
                    selector.appendChild(opt);
                });
                activeTenantId = appState.tenants[0].id;
                onTenantChanged(activeTenantId);
                return;
            }

            // Calculations for Commission & Revenues
            let totalCommission = 0;
            appState.orders.forEach(o => {
                if (o.payment_status === 'paid' || o.payment_status === 'split_paid') {
                    totalCommission += parseFloat(o.commission_amount || 0);
                }
            });
            let totalSaasPlanRev = 0;
            appState.invoices.forEach(i => {
                if (i.status === 'paid') totalSaasPlanRev += parseFloat(i.amount);
            });

            document.getElementById('platform-commission-stat').innerText = `$${totalCommission.toFixed(2)} (5% Fee)`;
            document.getElementById('total-saas-revenue-stat').innerText = `$${(totalCommission + totalSaasPlanRev).toFixed(2)}`;

            // Super Admin Stat Counters
            document.getElementById('stat-total-tenants').innerText = appState.tenants.length;
            document.getElementById('stat-total-orders').innerText = appState.orders.filter(o => o.status !== 'completed' && o.status !== 'cancelled').length;
            document.getElementById('stat-total-branches').innerText = appState.tenants.reduce((acc, t) => acc + t.branches.length, 0);
            document.getElementById('stat-total-users').innerText = appState.staff.length + 1; // plus customer

            // Render Super Admin Tenants Table
            renderSuperAdminTenants();
            
            // Render Owner Panel
            renderOwnerDashboard();

            // Render Staff / KDS Panel
            renderStaffDashboard();

            // Render Customer Panel
            renderCustomerDashboard();
        }

        // Super Admin Dashboard Rendering
        function renderSuperAdminTenants() {
            // Plan Selector for onboard form
            let planSel = document.getElementById('onboard-plan');
            if (planSel.options.length === 0 && appState.plans.length > 0) {
                planSel.innerHTML = '';
                appState.plans.forEach(p => {
                    let opt = document.createElement('option');
                    opt.value = p.id;
                    opt.innerText = `${p.name} ($${p.price_monthly}/mo)`;
                    planSel.appendChild(opt);
                });
            }

            let tbody = document.getElementById('tenants-table-body');
            tbody.innerHTML = '';
            appState.tenants.forEach(t => {
                let plan = appState.plans.find(p => p.id === t.subscription_plan_id);
                let planName = plan ? plan.name : 'No Plan';
                let tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong class="text-dark">${t.company_name}</strong> ${t.logo || ''}</td>
                    <td><code>${t.slug}.restaurantos.com</code></td>
                    <td>${t.custom_domain ? `<a href="#" class="text-info">${t.custom_domain}</a>` : '<span class="text-muted small">None Linked</span>'}</td>
                    <td>
                        <span class="badge ${t.ssl_status === 'active' ? 'bg-success' : 'bg-warning'} text-capitalize">${t.ssl_status}</span>
                        ${t.ssl_status !== 'active' && t.custom_domain ? `<button class="btn btn-xs btn-outline-info ms-2 py-0 px-1 fs-8" onclick="verifyDns(${t.id})">Verify DNS</button>` : ''}
                    </td>
                    <td><span class="badge bg-secondary">${planName}</span></td>
                    <td><span class="small text-muted">${t.subscription_ends_at ? new Date(t.subscription_ends_at).toLocaleDateString() : 'N/A'}</span></td>
                    <td><span class="indicator-pulse ${t.status === 'active' ? 'pulse-active' : 'pulse-suspended'}"></span> <span class="text-capitalize small text-dark">${t.status}</span></td>
                    <td class="text-end">
                        <button class="btn btn-sm ${t.status === 'active' ? 'btn-outline-danger' : 'btn-outline-success'}" onclick="toggleTenantStatus(${t.id})">
                             ${t.status === 'active' ? 'Suspend' : 'Activate'}
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Verify custom domain SSL
        async function verifyDns(id) {
            let res = await fetch(`/api/tenant/${id}/white-label`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ssl_status: 'active'})
            });
            let data = await res.json();
            if (data.success) {
                alert("DNS & Cloudflare SSL integration verified successfully!");
                fetchState();
            }
        }

        // Toggle Tenant Suspension
        async function toggleTenantStatus(id) {
            let res = await fetch(`/api/tenant/${id}/toggle-status`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'}
            });
            let data = await res.json();
            if (data.success) {
                fetchState();
            }
        }

        // Onboard tenant submit
        async function handleOnboardTenant(e) {
            e.preventDefault();
            let company_name = document.getElementById('onboard-company-name').value;
            let slug = document.getElementById('onboard-slug').value;
            let subscription_plan_id = document.getElementById('onboard-plan').value;
            let custom_domain = document.getElementById('onboard-custom-domain').value || null;
            let owner_name = document.getElementById('onboard-owner-name').value;
            let owner_email = document.getElementById('onboard-owner-email').value;
            let owner_password = document.getElementById('onboard-owner-password').value;

            let res = await fetch('/api/onboard-tenant', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({company_name, slug, subscription_plan_id, custom_domain, owner_name, owner_email, owner_password})
            });
            let result = await res.json();
            if (result.success) {
                alert(`Restaurant ${company_name} onboarded successfully! Owner login: ${owner_email}`);
                document.getElementById('onboard-tenant-form').reset();
                fetchState();
            } else {
                alert("Error during onboarding: " + result.error);
            }
        }

        // Restaurant Owner Panel Rendering
        function renderOwnerDashboard() {
            let tenant = appState.tenants.find(t => t.id === activeTenantId);
            if (!tenant) return;

            document.getElementById('owner-active-tenant-title').innerText = tenant.company_name;
            
            // Fill Theme Form Controls
            document.getElementById('theme-logo-emoji').value = tenant.logo || '🍕';
            document.getElementById('theme-primary').value = tenant.theme_settings.primary_color || '#3498db';
            document.getElementById('theme-secondary').value = tenant.theme_settings.secondary_color || '#2ecc71';
            document.getElementById('theme-font').value = tenant.theme_settings.font_family || 'Outfit';

            // SSL Widget status
            let sslWidget = document.getElementById('ssl-verify-widget');
            if (tenant.custom_domain) {
                sslWidget.innerHTML = `<span class="badge ${tenant.ssl_status === 'active' ? 'bg-success' : 'bg-warning'}"><i class="fa-solid fa-lock me-1"></i>Domain SSL: ${tenant.ssl_status.toUpperCase()}</span>`;
            } else {
                sslWidget.innerHTML = `<span class="badge bg-secondary"><i class="fa-solid fa-globe me-1"></i>No custom domain linked</span>`;
            }

            // Products list
            let prodBody = document.getElementById('owner-products-table-body');
            prodBody.innerHTML = '';
            let tenantProducts = appState.products.filter(p => p.tenant_id === activeTenantId);
            tenantProducts.forEach(p => {
                let tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${p.name}</strong></td>
                    <td><span class="badge bg-secondary">${p.category ? p.category.name : 'Dishes'}</span></td>
                    <td>$${p.price.toFixed(2)}</td>
                    <td>${(p.dietary_tags || []).map(t => `<span class="badge bg-light border border-warning text-dark me-1">${t}</span>`).join('') || 'None'}</td>
                    <td>${p.calories || 'N/A'} kcal</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-info me-1" onclick="openEditProductModal(${p.id})"><i class="fa-solid fa-pen"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct(${p.id})"><i class="fa-solid fa-trash"></i></button>
                    </td>
                `;
                prodBody.appendChild(tr);
            });

            // Restock Modal select box load
            let restockSelect = document.getElementById('restock-item-select');
            restockSelect.innerHTML = '';

            // Table layout list & QR links
            let tableBody = document.getElementById('owner-tables-list-body');
            tableBody.innerHTML = '';
            let tenantTables = [];
            
            // Loop through branches and load tables & inventory
            let invAlertList = document.getElementById('inventory-alert-list');
            invAlertList.innerHTML = '';
            let lowStockCount = 0;

            tenant.branches.forEach(b => {
                b.tables.forEach(t => {
                    tenantTables.push(t);
                    let tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><strong>${t.table_number}</strong></td>
                        <td>${t.floor_name}</td>
                        <td>${t.capacity} Seats</td>
                        <td><span class="badge ${t.status === 'available' ? 'bg-success' : (t.status === 'occupied' ? 'bg-danger' : 'bg-warning')}">${t.status.toUpperCase()}</span></td>
                        <td>
                            <a href="#" class="text-info font-monospace small" onclick="simulateTableScan('${t.qr_code_identifier}')">
                                <i class="fa-solid fa-up-right-from-square me-1"></i>Simulate Scan
                            </a>
                        </td>
                    `;
                    tableBody.appendChild(tr);
                });

                b.inventory_items.forEach(i => {
                    let opt = document.createElement('option');
                    opt.value = i.id;
                    opt.innerText = `${i.name} (Current: ${i.quantity} ${i.unit})`;
                    restockSelect.appendChild(opt);

                    // Warning card if low stock
                    if (parseFloat(i.quantity) <= parseFloat(i.low_stock_threshold)) {
                        lowStockCount++;
                        let card = document.createElement('div');
                        card.className = "d-flex justify-content-between align-items-center p-2 rounded bg-danger-subtle text-danger border border-danger-subtle";
                        card.innerHTML = `
                            <div>
                                <small class="fw-bold block">${i.name}</small>
                                <span class="fs-8">Branch: ${b.name}</span>
                            </div>
                            <span class="badge bg-danger">${i.quantity} ${i.unit} left</span>
                        `;
                        invAlertList.appendChild(card);
                    }
                });
            });

            document.getElementById('low-stock-count-badge').innerText = `${lowStockCount} Alert${lowStockCount !== 1 ? 's' : ''}`;
            if (lowStockCount === 0) {
                invAlertList.innerHTML = '<p class="text-success small m-0"><i class="fa-solid fa-circle-check me-2"></i>All ingredient stocks healthy!</p>';
            }

            // Staff list
            let staffBody = document.getElementById('owner-staff-list-body');
            staffBody.innerHTML = '';
            let tenantStaff = appState.staff.filter(s => s.tenant_id === activeTenantId);
            tenantStaff.forEach(s => {
                let tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${s.name}</strong></td>
                    <td class="text-capitalize">${s.role}</td>
                    <td><code>${s.email}</code></td>
                    <td><span class="badge ${s.status === 'active' ? 'bg-success' : 'bg-secondary'}">${s.status.toUpperCase()}</span></td>
                    <td>
                        <button class="btn btn-sm btn-dark" onclick="toggleStaffShift(${s.id}, '${s.status === 'active' ? 'inactive' : 'active'}')">
                            ${s.status === 'active' ? 'Clock Out' : 'Clock In'}
                        </button>
                    </td>
                `;
                staffBody.appendChild(tr);
            });
        }

        // Save brand theme builder
        async function saveThemeCustomizer() {
            let primary_color = document.getElementById('theme-primary').value;
            let secondary_color = document.getElementById('theme-secondary').value;
            let font_family = document.getElementById('theme-font').value;
            let logo = document.getElementById('theme-logo-emoji').value;

            let res = await fetch(`/api/tenant/${activeTenantId}/white-label`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({primary_color, secondary_color, font_family, logo})
            });
            let data = await res.json();
            if (data.success) {
                alert("Branding style saved & updated successfully!");
                fetchState();
            }
        }

        // Product creation and modal functions
        function openCreateProductModal() {
            document.getElementById('productModalLabel').innerText = "Add Menu Product";
            document.getElementById('product-modal-id').value = "";
            document.getElementById('product-form').reset();
            
            // Populate category select box
            let catSelect = document.getElementById('product-modal-category');
            catSelect.innerHTML = '';
            appState.categories.filter(c => c.tenant_id === activeTenantId).forEach(c => {
                let opt = document.createElement('option');
                opt.value = c.id;
                opt.innerText = c.name;
                catSelect.appendChild(opt);
            });

            let modal = new bootstrap.Modal(document.getElementById('productModal'));
            modal.show();
        }

        function openEditProductModal(id) {
            let product = appState.products.find(p => p.id === id);
            if (!product) return;

            document.getElementById('productModalLabel').innerText = "Edit Menu Product";
            document.getElementById('product-modal-id').value = product.id;
            document.getElementById('product-modal-name').value = product.name;
            document.getElementById('product-modal-description').value = product.description;
            document.getElementById('product-modal-price').value = product.price;
            document.getElementById('product-modal-calories').value = product.calories || '';

            let catSelect = document.getElementById('product-modal-category');
            catSelect.innerHTML = '';
            appState.categories.filter(c => c.tenant_id === activeTenantId).forEach(c => {
                let opt = document.createElement('option');
                opt.value = c.id;
                opt.innerText = c.name;
                if (c.id === product.category_id) opt.selected = true;
                catSelect.appendChild(opt);
            });

            let modal = new bootstrap.Modal(document.getElementById('productModal'));
            modal.show();
        }

        async function handleSaveProduct(e) {
            e.preventDefault();
            let id = document.getElementById('product-modal-id').value || null;
            let name = document.getElementById('product-modal-name').value;
            let description = document.getElementById('product-modal-description').value;
            let price = document.getElementById('product-modal-price').value;
            let calories = document.getElementById('product-modal-calories').value || null;
            let category_id = document.getElementById('product-modal-category').value;

            let res = await fetch('/api/product/save', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id, name, description, price, calories, category_id, tenant_id: activeTenantId, branch_id: activeBranchId})
            });
            let data = await res.json();
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
                fetchState();
            }
        }

        async function deleteProduct(id) {
            if (confirm("Are you sure you want to delete this menu item?")) {
                let res = await fetch(`/api/product/${id}`, { method: 'DELETE' });
                let data = await res.json();
                if (data.success) fetchState();
            }
        }

        // Restock materials
        async function handleRestockItem(e) {
            e.preventDefault();
            let inventory_item_id = document.getElementById('restock-item-select').value;
            let quantity = document.getElementById('restock-quantity').value;
            let notes = document.getElementById('restock-notes').value;

            let res = await fetch('/api/inventory/transaction', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({inventory_item_id, type: 'in', quantity, notes})
            });
            let data = await res.json();
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('restockModal')).hide();
                document.getElementById('restock-form').reset();
                fetchState();
            }
        }

        // Clock In/Out staff roster shifts
        async function toggleStaffShift(id, status) {
            let res = await fetch(`/api/staff/${id}/shift`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({status})
            });
            let data = await res.json();
            if (data.success) fetchState();
        }

        // Staff / KDS / Waiter Panel Rendering
        function renderStaffDashboard() {
            let tenant = appState.tenants.find(t => t.id === activeTenantId);
            if (!tenant) return;

            // Render interactive Floor Map
            let floorGrid = document.getElementById('staff-floor-grid');
            floorGrid.innerHTML = '';
            
            let tenantTables = [];
            tenant.branches.forEach(b => {
                b.tables.forEach(t => tenantTables.push(t));
            });

            tenantTables.forEach(t => {
                let col = document.createElement('div');
                col.className = "col-4 col-md-3";
                
                let order = appState.orders.find(o => o.table_id === t.id && o.status !== 'completed' && o.status !== 'cancelled');
                let orderText = order ? `<span class="fs-8 block font-monospace text-warning">Order #${order.id}</span>` : '';

                col.innerHTML = `
                    <div class="glass-panel p-3 text-center table-card ${t.status}" onclick="viewTableDetails(${t.id})">
                        <span class="fs-3 block">${t.status === 'occupied' ? '🧑‍🍳' : '🍽️'}</span>
                        <h6 class="m-0 mt-1 fw-bold text-dark">${t.table_number}</h6>
                        <small class="text-muted block fs-8">${t.capacity} Pax</small>
                        ${orderText}
                    </div>
                `;
                floorGrid.appendChild(col);
            });

            // Render KDS Queue
            let kdsGrid = document.getElementById('kds-ticket-grid');
            kdsGrid.innerHTML = '';
            
            // filter active cooking/received tickets
            let activeTickets = appState.orders.filter(o => 
                o.tenant_id === activeTenantId && 
                (o.status === 'received' || o.status === 'preparing' || o.status === 'cooking' || o.status === 'ready' || o.status === 'out_for_delivery')
            );

            document.getElementById('kds-ticket-count-badge').innerText = `${activeTickets.length} Active Tickets`;

            activeTickets.forEach(o => {
                let card = document.createElement('div');
                card.className = `col`;
                
                let elapsedMinutes = Math.round((new Date() - new Date(o.created_at)) / 60000);
                let timerColor = elapsedMinutes >= 15 ? 'text-danger' : (elapsedMinutes >= 8 ? 'text-warning' : 'text-success');

                let nextStatusLabel = '';
                let nextStatusVal = '';
                if (o.status === 'received') { nextStatusLabel = 'Start Preparing'; nextStatusVal = 'cooking'; }
                else if (o.status === 'cooking') { nextStatusLabel = 'Mark Ready'; nextStatusVal = 'ready'; }
                else if (o.status === 'ready') { 
                    nextStatusLabel = o.order_type === 'delivery' ? 'Dispatch Rider' : 'Complete / Serve'; 
                    nextStatusVal = o.order_type === 'delivery' ? 'out_for_delivery' : 'completed'; 
                }
                else if (o.status === 'out_for_delivery') { nextStatusLabel = 'Mark Delivered'; nextStatusVal = 'completed'; }

                let itemsList = o.items.map(i => {
                    let variantName = i.variant ? `(${i.variant.name})` : '';
                    let modifiers = i.modifiers.map(m => `+ ${m.modifier.name}`).join(', ');
                    let modText = modifiers ? `<br><small class="text-warning">${modifiers}</small>` : '';
                    return `<li><strong>${i.quantity}x</strong> ${i.product.name} ${variantName} ${modText}</li>`;
                }).join('');

                card.innerHTML = `
                    <div class="glass-panel p-3 kds-card h-100 ${o.status === 'cooking' ? 'kds-cooking' : (o.status === 'ready' ? 'kds-ready' : '')}">
                        <div class="d-flex justify-content-between align-items-start pb-2 mb-2" style="border-bottom: 1px solid rgba(0,0,0,0.08);">
                            <div>
                                <span class="badge bg-secondary mb-1">${o.order_type.toUpperCase()}</span>
                                <h6 class="m-0 text-dark fw-bold">Order #${o.id} ${o.table ? `(Table ${o.table.table_number})` : ''}</h6>
                            </div>
                            <span class="${timerColor} font-monospace fw-bold small"><i class="fa-solid fa-clock me-1"></i>${elapsedMinutes}m</span>
                        </div>
                        <ul class="text-dark small ps-3 mb-3">
                            ${itemsList}
                        </ul>
                        ${o.special_instructions ? `<p class="small text-muted pt-2" style="border-top: 1px solid rgba(0,0,0,0.08);">Notes: <em>${o.special_instructions}</em></p>` : ''}
                        <div class="mt-auto d-flex gap-2">
                            ${nextStatusVal ? `<button class="btn btn-sm btn-success w-100 py-1" onclick="advanceOrderStatus(${o.id}, '${nextStatusVal}')">${nextStatusLabel}</button>` : ''}
                            <button class="btn btn-sm btn-outline-danger" onclick="advanceOrderStatus(${o.id}, 'cancelled')">Void</button>
                        </div>
                    </div>
                `;
                kdsGrid.appendChild(card);
            });
        }

        // View single table details
        function viewTableDetails(id) {
            let table = null;
            appState.tenants.find(t => t.id === activeTenantId).branches.forEach(b => {
                let found = b.tables.find(t => t.id === id);
                if (found) table = found;
            });

            if (!table) return;
            
            let panel = document.getElementById('table-details-panel');
            panel.classList.remove('d-none');

            document.getElementById('detail-table-number').innerText = `Floor Details: Table ${table.table_number}`;
            document.getElementById('detail-table-status').innerText = table.status.toUpperCase();
            
            let order = appState.orders.find(o => o.table_id === table.id && o.status !== 'completed' && o.status !== 'cancelled');
            let summary = document.getElementById('detail-active-order-summary');
            let actions = document.getElementById('table-action-buttons');
            
            if (order) {
                summary.innerHTML = `
                    <strong class="text-dark">Order #${order.id} Summary:</strong><br>
                    Status: <span class="badge bg-warning">${order.status.toUpperCase()}</span><br>
                    Payment: <span class="badge bg-secondary">${order.payment_status.toUpperCase()}</span><br>
                    Total Amount: <strong class="text-dark">$${order.total_amount.toFixed(2)}</strong>
                `;

                actions.innerHTML = `
                    ${order.payment_status === 'pending' ? `<button class="btn btn-sm btn-success" onclick="settleCashOrder(${order.id})">Settle Cash Payment</button>` : ''}
                    <button class="btn btn-sm btn-outline-info" onclick="processSplitBill(${order.id})">Process Split Bill</button>
                `;
            } else {
                summary.innerHTML = `No active dining orders registered at Table ${table.table_number}. Scan table QR to simulate placing a new order.`;
                actions.innerHTML = '';
            }
        }

        // Advance Order Status
        async function advanceOrderStatus(id, status) {
            let res = await fetch(`/api/order/${id}/status`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({status})
            });
            let data = await res.json();
            if (data.success) {
                fetchState();
            }
        }

        // Settle cash bill
        async function settleCashOrder(id) {
            let res = await fetch(`/api/order/${id}/settle`, { method: 'POST' });
            let data = await res.json();
            if (data.success) {
                alert("Order settled as PAID.");
                fetchState();
            }
        }

        // Process Split Bill Receipt
        async function processSplitBill(id) {
            let parts = prompt("Split Bill: How many people dining at table?", "2");
            if (!parts || isNaN(parts)) return;

            let res = await fetch(`/api/order/${id}/split`, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({parts: parseInt(parts), payment_method: 'card'})
            });
            let data = await res.json();
            if (data.success) {
                alert(`Bill split successfully into ${parts} equal ways! Simulated receipts printed.`);
                fetchState();
            }
        }

        // Customer Dashboard Simulating
        function simulateTableScan(qrId) {
            // switch selector if needed
            let table = null;
            let tenant = null;
            appState.tenants.forEach(t => {
                t.branches.forEach(b => {
                    b.tables.forEach(tbl => {
                        if (tbl.qr_code_identifier === qrId) {
                            table = tbl;
                            tenant = t;
                        }
                    });
                });
            });

            if (table && tenant) {
                document.getElementById('global-tenant-selector').value = tenant.id;
                onTenantChanged(tenant.id);
                
                // Show tab customer
                let tab = new bootstrap.Tab(document.getElementById('pills-customer-tab'));
                tab.show();
                changeContext('customer');
                
                // Set Table selector
                document.getElementById('simulator-table-select').value = table.id;
                simulateQrScan();
            }
        }

        // Initialize table select box inside customer simulator
        function loadCustomerSimulatorTables() {
            let select = document.getElementById('simulator-table-select');
            if (select.options.length === 0 && appState.tenants.length > 0) {
                let tenant = appState.tenants.find(t => t.id === activeTenantId);
                if (tenant) {
                    select.innerHTML = '';
                    tenant.branches.forEach(b => {
                        b.tables.forEach(t => {
                            let opt = document.createElement('option');
                            opt.value = t.id;
                            opt.innerText = `${t.floor_name} - ${t.table_number}`;
                            select.appendChild(opt);
                        });
                    });
                }
            }
        }

        function simulateQrScan() {
            let tableSelect = document.getElementById('simulator-table-select');
            activeTableId = parseInt(tableSelect.value);
            
            let tenant = appState.tenants.find(t => t.id === activeTenantId);
            if (!tenant) return;

            let table = null;
            tenant.branches.forEach(b => {
                let found = b.tables.find(t => t.id === activeTableId);
                if (found) {
                    table = found;
                    activeBranchId = b.id; // CRITICAL: SET ACTIVE BRANCH ID
                }
            });

            if (table) {
                document.getElementById('customer-session-details').innerText = `Table: ${table.table_number} (${table.floor_name})`;
                
                sessionUser = {
                    role: 'customer',
                    tenant_id: activeTenantId,
                    branch_id: activeBranchId,
                    table_id: activeTableId,
                    name: 'Guest Customer'
                };
                sessionStorage.setItem('sessionUser', JSON.stringify(sessionUser));
                
                applyRoleSecurity();

                // Swap view columns
                document.getElementById('customer-session-starter-col').classList.add('d-none');
                document.getElementById('customer-menu-sandbox-col').classList.remove('d-none');

                renderCustomerMenu();
            }
        }

        function exitCustomerSession() {
            sessionUser = null;
            sessionStorage.removeItem('sessionUser');
            document.getElementById('customer-session-starter-col').classList.remove('d-none');
            document.getElementById('customer-menu-sandbox-col').classList.add('d-none');
            clientCart = [];
            winRewardDiscount = 0;
            updateCartUI();
            
            applyRoleSecurity();
        }

        function renderCustomerMenu() {
            let grid = document.getElementById('customer-menu-grid');
            grid.innerHTML = '';

            let tenantProducts = appState.products.filter(p => p.tenant_id === activeTenantId);
            tenantProducts.forEach(p => {
                let card = document.createElement('div');
                card.className = "col-md-6";
                card.innerHTML = `
                    <div class="glass-panel p-3 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between mb-2">
                            <h6 class="m-0 text-dark fw-bold">${p.name}</h6>
                            <span class="tenant-text-primary fw-bold">$${p.price.toFixed(2)}</span>
                        </div>
                        <p class="small text-muted flex-grow-1">${p.description || 'No description available.'}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="small text-muted"><i class="fa-solid fa-fire me-1"></i>${p.calories || '250'} kcal</span>
                            <button class="tenant-btn-primary btn-sm py-1 px-3" onclick="addToCart(${p.id})"><i class="fa-solid fa-plus me-1"></i>Add</button>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });

            // Populate table select list if empty
            loadCustomerSimulatorTables();
        }

        // Add to Cart
        function addToCart(productId) {
            let product = appState.products.find(p => p.id === productId);
            if (!product) return;

            let existing = clientCart.find(i => i.product_id === productId);
            if (existing) {
                existing.quantity++;
            } else {
                clientCart.push({
                    product_id: product.id,
                    name: product.name,
                    price: product.price,
                    variant_id: product.variants.length > 0 ? product.variants[0].id : null,
                    quantity: 1
                });
            }
            updateCartUI();
        }

        // Change quantity
        function updateCartQty(productId, delta) {
            let item = clientCart.find(i => i.product_id === productId);
            if (item) {
                item.quantity += delta;
                if (item.quantity <= 0) {
                    clientCart = clientCart.filter(i => i.product_id !== productId);
                }
            }
            updateCartUI();
        }

        // Update Cart list
        function updateCartUI() {
            let container = document.getElementById('cart-items-list');
            if (clientCart.length === 0) {
                container.innerHTML = '<p class="text-muted small text-center my-4">Cart is empty. Tap menu items to add.</p>';
                document.getElementById('cart-subtotal').innerText = "$0.00";
                document.getElementById('cart-discount').innerText = "-$0.00";
                document.getElementById('cart-tax').innerText = "$0.00";
                document.getElementById('cart-total').innerText = "$0.00";
                return;
            }

            container.innerHTML = '';
            let subtotal = 0;
            clientCart.forEach(i => {
                subtotal += i.price * i.quantity;
                let div = document.createElement('div');
                div.className = "d-flex justify-content-between align-items-center mb-3 card-custom-bg p-2 rounded border border-light";
                div.innerHTML = `
                    <div>
                        <span class="text-dark small fw-bold">${i.name}</span><br>
                        <small class="text-muted">$${i.price.toFixed(2)} each</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-xs btn-outline-secondary py-0 px-1 font-monospace" onclick="updateCartQty(${i.product_id}, -1)">-</button>
                        <span class="text-dark font-monospace small">${i.quantity}</span>
                        <button class="btn btn-xs btn-outline-secondary py-0 px-1 font-monospace" onclick="updateCartQty(${i.product_id}, 1)">+</button>
                    </div>
                `;
                container.appendChild(div);
            });

            let discount = winRewardDiscount;
            let tax = roundValue((subtotal - discount) * 0.08);
            let orderType = document.getElementById('checkout-order-type').value;
            let deliveryFee = orderType === 'delivery' ? 5.00 : 0.00;
            let total = subtotal - discount + tax + deliveryFee;

            document.getElementById('cart-subtotal').innerText = `$${subtotal.toFixed(2)}`;
            document.getElementById('cart-discount').innerText = `-$${discount.toFixed(2)}`;
            document.getElementById('cart-tax').innerText = `$${tax.toFixed(2)}`;
            document.getElementById('cart-delivery-fee').innerText = `$${deliveryFee.toFixed(2)}`;
            document.getElementById('cart-total').innerText = `$${total.toFixed(2)}`;
        }

        // Toggle order type
        function toggleCartOrderType(val) {
            let row = document.getElementById('cart-delivery-row');
            if (val === 'delivery') {
                row.classList.remove('d-none');
            } else {
                row.classList.add('d-none');
            }
            updateCartUI();
        }

        // Submit order AJAX
        async function placeCustomerOrder() {
            if (clientCart.length === 0) {
                alert("Please add items to your cart first!");
                return;
            }

            let subtotal = 0;
            clientCart.forEach(i => subtotal += i.price * i.quantity);
            let discount = winRewardDiscount;
            let tax = roundValue((subtotal - discount) * 0.08);
            let order_type = document.getElementById('checkout-order-type').value;
            let delivery_fee = order_type === 'delivery' ? 5.00 : 0.00;
            let total_amount = subtotal - discount + tax + delivery_fee;
            let payment_method = document.getElementById('checkout-payment-method').value;

            let res = await fetch('/api/order/place', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    tenant_id: activeTenantId,
                    branch_id: activeBranchId,
                    table_id: order_type === 'dine_in' ? activeTableId : null,
                    order_type,
                    special_instructions: "Simulated order from customer panel",
                    items: clientCart,
                    subtotal,
                    discount,
                    tax,
                    delivery_fee,
                    total_amount,
                    payment_method
                })
            });

            let data = await res.json();
            if (data.success) {
                activeOrderForTrackerId = data.order_id;
                alert(`Order #${activeOrderForTrackerId} submitted successfully to KDS kitchen queue! Tracking status started.`);
                
                // Clear cart
                clientCart = [];
                winRewardDiscount = 0;
                updateCartUI();

                // Show tracker panel
                document.getElementById('customer-order-tracker').classList.remove('d-none');
                updateTrackerProgress('received');

                fetchState();
            } else {
                alert("Error submitting order: " + data.error);
            }
        }

        // Tracking loop update
        function renderCustomerDashboard() {
            if (!activeOrderForTrackerId) return;

            let order = appState.orders.find(o => o.id === activeOrderForTrackerId);
            if (order) {
                updateTrackerProgress(order.status);
            }
        }

        function updateTrackerProgress(status) {
            const steps = ['received', 'cooking', 'ready', 'completed'];
            let currentIdx = steps.indexOf(status);
            
            // Reset colors
            steps.forEach(s => {
                document.getElementById(`tracker-step-${s}`).className = "col text-muted small";
            });

            if (currentIdx !== -1) {
                for (let i = 0; i <= currentIdx; i++) {
                    document.getElementById(`tracker-step-${steps[i]}`).className = "col text-info fw-bold";
                }
            }
        }

        // Canvas Spin Wheel initialization
        let canvas = null;
        let ctx = null;
        const rewards = ["Free Drink", "$5 Coupon", "Try Again", "10% OFF", "$2 Discount", "Try Again"];

        function initWheel() {
            canvas = document.getElementById('spin-wheel-canvas');
            ctx = canvas.getContext('2d');
            drawWheel();
        }

        function drawWheel() {
            ctx.clearRect(0,0,100,100);
            let arc = Math.PI / 3;
            for(let i=0; i<6; i++) {
                ctx.fillStyle = i % 2 == 0 ? '#3498db' : '#2ecc71';
                ctx.beginPath();
                ctx.arc(50, 50, 48, i*arc, (i+1)*arc);
                ctx.lineTo(50,50);
                ctx.fill();
                
                // Text marker
                ctx.fillStyle = '#fff';
                ctx.save();
                ctx.translate(50,50);
                ctx.rotate(i*arc + arc/2);
                ctx.fillText(i.toString(), 28, 4);
                ctx.restore();
            }
            ctx.fillStyle = '#2c3e50';
            ctx.beginPath();
            ctx.arc(50,50,10,0,Math.PI*2);
            ctx.fill();
        }

        function spinWheel() {
            if (isSpinning) return;
            isSpinning = true;
            let wheel = document.getElementById('spin-wheel-canvas');
            let randomAngle = 1440 + Math.floor(Math.random() * 360);
            wheel.style.transform = `rotate(${randomAngle}deg)`;

            setTimeout(() => {
                isSpinning = false;
                let actualReward = rewards[Math.floor(Math.random() * rewards.length)];
                document.getElementById('spin-result').innerHTML = `<strong>Result:</strong> ${actualReward}`;
                
                // Apply discount reward
                if (actualReward.includes('$')) {
                    winRewardDiscount = parseFloat(actualReward.replace(/[^0-9]/g, ''));
                } else if (actualReward.includes('10%')) {
                    winRewardDiscount = 3.50; // default flat 10%
                } else if (actualReward.includes('Free')) {
                    winRewardDiscount = 2.50;
                } else {
                    winRewardDiscount = 0;
                }
                updateCartUI();
            }, 4000);
        }

        // Helpers
        function roundValue(val) {
            return Math.round(val * 100) / 100;
        }

        function checkLowStock(qty, threshold) {
            return parseFloat(qty) <= parseFloat(threshold);
        }
    </script>
</body>
</html>
