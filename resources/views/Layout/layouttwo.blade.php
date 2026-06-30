<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Home Inspiration</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('Dashboard_assets/img/azizlogo.png') }}" rel="icon">
  <link href="{{ asset('Dashboard_assets/img/azizlogo.png') }}" rel="apple-touch-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,400,500,600,700" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <!-- Vendor CSS Files -->
  <link href="{{ asset ('Dashboard_assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{asset  ('Dashboard_assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
  <link href="{{ asset ('Dashboard_assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
  <link href="{{ asset ('Dashboard_assets/vendor/quill/quill.snow.css')}}" rel="stylesheet">
  <link href="{{ asset ('Dashboard_assets/vendor/quill/quill.bubble.css')}}" rel="stylesheet">
  <link href="{{asset ('Dashboard_assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">
  <link href="{{asset  ('Dashboard_assets/vendor/simple-datatables/style.css')}}" rel="stylesheet">

  <link href="{{asset('Dashboard_assets/css/style.css')}}" rel="stylesheet">

  <style>
    /* ==========================================================================
       GLOBAL VARIABLES & THEMING (SaaS Dashboard Standard)
       ========================================================================== */
    :root {
      --main-bg: #f4f7fb;
      --card-bg: #ffffff;
      --text-main: #1f2937;
      --text-muted: #6b7280;
      --border-color: #e5e7eb;

      --primary: #b10937;
      --primary-gradient: linear-gradient(135deg, #b10937, #ff3366);
      --primary-hover: #86092b;

      --sidebar-bg: linear-gradient(180deg, #111827 0%, #1f2937 100%);
      --sidebar-text: #d1d5db;
      --sidebar-hover-bg: rgba(255, 255, 255, 0.08);

      --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
      --shadow-md: 0 10px 30px rgba(0, 0, 0, 0.06);
      --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.12);

      --radius-sm: 8px;
      --radius-md: 14px;
      --radius-lg: 20px;
    }

    body.dark-mode {
      --main-bg: #0f172a;
      --card-bg: #1e293b;
      --text-main: #f3f4f6;
      --text-muted: #9ca3af;
      --border-color: #334155;

      --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.2);
      --shadow-md: 0 10px 30px rgba(0, 0, 0, 0.3);
      --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.4);
    }

    /* GENERAL STYLES */
    body {
      background-color: var(--main-bg) !important;
      color: var(--text-main);
      font-family: 'Poppins', sans-serif;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    /* ==========================================================================
       HEADER / NAVBAR
       ========================================================================== */
    .header {
      background: rgba(var(--card-bg), 0.85) !important;
      background-color: var(--card-bg) !important;
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border-color);
      box-shadow: var(--shadow-sm);
      padding: 12px 24px;
      transition: background-color 0.3s ease;
    }

    .logo h5 {
      font-weight: 700;
      font-size: 24px;
      margin: 0;
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      letter-spacing: -0.5px;
    }

    .header-nav .nav-link {
      color: var(--text-muted) !important;
      font-size: 16px;
      transition: color 0.2s ease;
    }

    .header-nav .nav-link:hover {
      color: var(--primary) !important;
    }

    /* ==========================================================================
       SIDEBAR NAV (Premium Dark Clean Look)
       ========================================================================== */
    .sidebar {
      background: var(--sidebar-bg) !important;
      border-right: none;
      padding-top: 20px;
      width: 280px;
      box-shadow: 5px 0 30px rgba(0,0,0,0.05);
    }

    .sidebar-nav .nav-link {
      color: var(--sidebar-text) !important;
      border-radius: var(--radius-md);
      margin: 4px 14px;
      padding: 12px 16px;
      font-weight: 500;
      display: flex;
      align-items: center;
      transition: all 0.25s ease;
      background: transparent !important;
    }

    .sidebar-nav .nav-link i {
      font-size: 18px;
      color: var(--sidebar-text) !important;
      opacity: 0.8;
    }

    .sidebar-nav .nav-link:hover {
      background: var(--sidebar-hover-bg) !important;
      color: #ffffff !important;
      transform: translateX(4px);
    }

    .sidebar-nav .nav-link.active,
    .sidebar-nav .nav-link:not(.collapsed) {
      background: var(--primary-gradient) !important;
      color: #ffffff !important;
      box-shadow: 0 8px 20px rgba(177, 9, 55, 0.3);
    }

    .sidebar-nav .nav-link.active i,
    .sidebar-nav .nav-link:not(.collapsed) i {
      color: #ffffff !important;
      opacity: 1;
    }

    /* Sidebar Dropdowns */
    .sidebar-nav .nav-content a {
      color: #bfc7d4 !important;
      border-radius: var(--radius-sm);
      margin: 4px 14px 4px 25px;
      padding: 10px 14px;
      font-size: 14px;
      display: flex;
      align-items: center;
      transition: all 0.2s;
    }

    .sidebar-nav .nav-content a:hover {
      background: var(--sidebar-hover-bg) !important;
      color: #ffffff !important;
      padding-left: 20px;
    }

    /* ==========================================================================
       CARDS & CONTENT CONTAINER
       ========================================================================== */
    .main {
      padding: 30px;
    }

    .card, .view-card, .category-view-card {
      background-color: var(--card-bg) !important;
      border: 1px solid var(--border-color) !important;
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-md);
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
      overflow: hidden;
      color: var(--text-main) !important;
    }

    .card:hover, .view-card:hover, .category-view-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }

    .card i, .view-card i {
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* ==========================================================================
       TABLES (Modern Borderless & Minimal Style)
       ========================================================================== */
    .table {
      background-color: var(--card-bg) !important;
      color: var(--text-main) !important;
      border-collapse: separate;
      border-spacing: 0;
      border-radius: var(--radius-md);
      overflow: hidden;
      border: 1px solid var(--border-color) !important;
    }

    .table th {
      background-color: var(--primary-hover) !important;
      background: var(--sidebar-bg) !important;
      color: #ffffff !important;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 12px;
      letter-spacing: 0.5px;
      padding: 16px !important;
      border: none;
    }

    body.dark-mode .table th {
      background: #020617 !important;
    }

    .table td {
      padding: 16px !important;
      vertical-align: middle;
      border-bottom: 1px solid var(--border-color);
      color: var(--text-main) !important;
    }

    .table tr:last-child td {
      border-bottom: none;
    }

    /* ==========================================================================
       BUTTONS & INTERACTIVES
       ========================================================================== */
    .btn, button {
      border-radius: var(--radius-sm) !important;
      padding: 10px 20px !important;
      font-weight: 600 !important;
      font-size: 14px;
      transition: all 0.2s ease !important;
    }

    .btn-primary {
      background: var(--primary-gradient) !important;
      border: none !important;
      color: #fff !important;
      box-shadow: 0 4px 14px rgba(177, 9, 55, 0.25);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(177, 9, 55, 0.35);
    }

    /* Dark Mode Toggle Float Button */
    .dark-toggle-btn {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background: var(--primary-gradient) !important;
      color: white !important;
      border: none !important;
      padding: 12px 24px !important;
      border-radius: 50px !important;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
      cursor: pointer;
      z-index: 9999;
    }

    .dark-toggle-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 28px rgba(177, 9, 55, 0.4);
    }

    /* Dropdown Menus */
    .dropdown-menu {
      background-color: var(--card-bg) !important;
      border: 1px solid var(--border-color) !important;
      border-radius: var(--radius-sm);
      box-shadow: var(--shadow-lg);
    }

    .dropdown-item {
      color: var(--text-main) !important;
      padding: 10px 18px;
      font-size: 14px;
    }

    .dropdown-item:hover {
      background-color: var(--main-bg) !important;
      color: var(--primary) !important;
    }

    /* Form Controls */
    .form-control {
      background-color: var(--main-bg) !important;
      color: var(--text-main) !important;
      border: 1px solid var(--border-color) !important;
      border-radius: var(--radius-sm);
      padding: 10px 14px;
    }

    .form-control:focus {
      border-color: var(--primary) !important;
      box-shadow: 0 0 0 3px rgba(177, 9, 55, 0.15);
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--main-bg);
    }

    ::-webkit-scrollbar-thumb {
      background: #cbcbcb;
      border-radius: 10px;
    }

    body.dark-mode ::-webkit-scrollbar-thumb {
      background: #3e4e68;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--primary);
    }


     /* Premium Smooth Transition Overrides for Collapse Menu Toggle Chevron */
    .sidebar-nav .nav-link .toggle-icon {
        font-size: 0.85rem !important;
        transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .sidebar-nav .nav-link:not(.collapsed) .toggle-icon {
        transform: rotate(180deg);
    }

    /* Global alignment fix for all core Font Awesome sidebar wrappers */
    .sidebar-nav .nav-link i:first-child {
        width: 24px;
        text-align: center;
        display: inline-block;
    }


    .sidebar-nav {
    padding: 0 !important;
    margin: 0 !important;
}

.sidebar-nav .nav-item {
    margin: 0 0 8px 0 !important;
}

.sidebar-nav .nav-link {
    margin: 0 !important;
}

.sidebar-nav .nav-link i:first-child {
    width: 22px;
    min-width: 22px;
    text-align: center;
    margin-right: 12px;
}
  </style>
</head>


@stack('styles')

<body>

<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="brand-wrapper d-flex align-items-center justify-content-between">
        <a href="{{ url('/') }}" class="logo d-flex align-items-center">
            <h5>Home Inspiration</h5>
        </a>
        <button class="btn toggle-sidebar-btn p-0 border-0 line-height-zero" aria-label="Toggle Sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center mb-0 list-unstyled actions-list">

            <li class="nav-item position-relative">
                <a id="searchToggle" class="nav-link nav-icon" href="#" title="Search Content">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </a>
                <div id="searchBoxWrapper" class="dropdown-menu dropdown-menu-end search-panel-card border-0 shadow-lg">
                    <div class="p-2">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" id="blogSearch" class="form-control border-start-0 ps-0" placeholder="Search data...">
                        </div>
                        <ul id="searchResults" class="list-group list-group-flush mt-2 dynamic-results-area"></ul>
                    </div>
                </div>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown" title="Quick Actions">
                    <i class="fa-solid fa-circle-plus"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg py-1 menu-animate">
                    <li class="dropdown-header text-start px-3 py-1 text-uppercase tracking-wider text-muted border-bottom mb-1">Controls</li>
                    <li><a class="dropdown-item d-flex align-items-center py-1.5" href="{{ route('Dashboard.admin.blog.add') }}"><i class="fa-solid fa-file-circle-plus me-2 text-primary"></i> Add Blog</a></li>
                    <li><a class="dropdown-item d-flex align-items-center py-1.5" href="{{ route('Dashboard.admin.users.add') }}"><i class="fa-solid fa-user-plus me-2 text-success"></i> Add User</a></li>
                    <li><a class="dropdown-item d-flex align-items-center py-1.5" href="{{ route('Dashboard.admin.category.add') }}"><i class="fa-solid fa-tags me-2 text-info"></i> Add Category</a></li>
                </ul>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link nav-icon position-relative" href="#" data-bs-toggle="dropdown" title="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    @if(count($notifications) > 0)
                        <span class="badge bg-danger position-absolute translate-middle rounded-circle pulse-badge"></span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg notifications-dropdown">
                    <li class="dropdown-header px-3 py-2 d-flex justify-content-between align-items-center border-bottom">
                        <span class="fw-semibold">Notifications</span>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-0.5 fs-8">{{ count($notifications) }} New</span>
                    </li>
                    <div class="notifications-scroll-area">
                        @forelse($notifications as $note)
                            <li>
                                <a class="dropdown-item d-flex align-items-start p-2.5 border-bottom gap-2" href="#">
                                    <div class="text-primary mt-0.5"><i class="fa-regular fa-comment-dots"></i></div>
                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="mb-0 text-truncate fw-medium text-dark-emphasis fs-7">{{ $note->name }}</h6>
                                        <p class="mb-0 text-muted fs-8 text-wrap line-clamp-1">{{ $note->message }}</p>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li class="p-3 text-center text-muted fs-8">No unread alerts</li>
                        @endforelse
                    </div>
                </ul>
            </li>

            <div class="nav-divider"></div>

            <li class="nav-item dropdown">
                <a class="nav-link nav-profile d-flex align-items-center gap-2 px-1" href="#" data-bs-toggle="dropdown">
                    <div class="avatar-box">
                        @if(auth()->user() && auth()->user()->profile_img)
                            <img src="{{ asset(auth()->user()->profile_img) }}" alt="Profile" class="rounded-circle profile-img-fluid" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="avatar-fallback rounded-circle" style="display:none;">{{ strtoupper(substr(auth()->check() ? auth()->user()->firstname : 'W', 0, 1)) }}</div>
                        @else
                            <div class="avatar-fallback rounded-circle">{{ strtoupper(substr(auth()->check() ? auth()->user()->firstname : 'W', 0, 1)) }}</div>
                        @endif
                    </div>
                    <span class="d-none d-md-inline-block fw-medium fs-7 user-name-label">{{ auth()->check() ? auth()->user()->firstname : 'weboctanes' }}</span>
                    <i class="fa-solid fa-chevron-down fs-8 opacity-50 label-chevron"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg profile-dropdown p-0 overflow-hidden">
                    <div class="p-3 text-center profile-dropdown-identity border-bottom">
                        <h6 class="mb-0 fw-semibold text-dark fs-7">{{ auth()->check() ? auth()->user()->firstname : 'weboctanes' }}</h6>
                        <small class="text-muted d-block text-truncate fs-8 px-1">{{ auth()->check() ? auth()->user()->email : 'admin@weboctanes.com' }}</small>
                    </div>
                    <div class="py-1">
                        <li><a class="dropdown-item d-flex align-items-center py-2" href="{{ asset('/profile') }}"><i class="fa-regular fa-user me-2.5 text-muted width-16"></i><span>My Profile</span></a></li>
                        <li><a class="dropdown-item d-flex align-items-center py-2" href="{{ asset('/account_settings') }}"><i class="fa-solid fa-sliders me-2.5 text-muted width-16"></i><span>Settings</span></a></li>
                        <li><hr class="dropdown-divider my-1 opacity-25"></li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center py-2 text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa-solid fa-right-from-bracket me-2.5 width-16"></i><span>Sign Out</span>
                            </a>
                        </li>
                    </div>
                </ul>
            </li>

        </ul>
    </nav>
</header>



<style>
    /* ==========================================================================
   ULTRA-COMPACT PREMIUM HEADER COMPLIANCE
   ========================================================================== */
:root {
    --header-height: 52px; /* Super tight high-end SaaS standard */
    --sidebar-width: 260px;
}

/* Header Core Layout Tightening */
.header {
    height: var(--header-height) !important;
    padding: 0 20px !important;
    background: rgba(255, 255, 255, 0.8) !important;
    backdrop-filter: blur(16px) saturate(180%);
    -webkit-backdrop-filter: blur(16px) saturate(180%);
    border-bottom: 1px solid rgba(0, 0, 0, 0.06) !important;
    box-shadow: none !important;
}

/* Sync main layout position to perfectly balance modern heights */
#sidebar {
    top: var(--header-height) !important;
    height: calc(100vh - var(--header-height)) !important;
    width: var(--sidebar-width) !important;
}
#main {
    margin-top: var(--header-height) !important;
    padding: 24px !important;
}

/* Brand Grid Fixed Dimensions */
.brand-wrapper {
    width: calc(var(--sidebar-width) - 20px);
}
.brand-wrapper .logo h5 {
    font-size: 18px !important;
    font-weight: 700;
    margin: 0;
    letter-spacing: -0.3px;
}

/* Nav Link Utility Actions Structure Formatting */
.actions-list {
    gap: 8px !important;
}
.header-nav .nav-icon {
    width: 34px !important;
    height: 34px !important;
    border-radius: 8px !important;
    background: transparent !important;
    color: #4b5563 !important;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.15s ease;
}
.header-nav .nav-icon:hover {
    background-color: rgba(0, 0, 0, 0.04) !important;
    color: var(--primary) !important;
}
.header-nav .nav-icon i {
    font-size: 14px !important;
}

/* Functional Profile Module Alignment Solution */
.avatar-box {
    width: 28px;
    height: 28px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.profile-img-fluid {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border: 1px solid rgba(0, 0, 0, 0.08);
}
.avatar-fallback {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #4b5563, #1f2937);
    color: #ffffff;
    font-size: 11px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
}
.user-name-label {
    font-size: 13px !important;
    color: #374151;
}
.label-chevron {
    font-size: 10px !important;
}

/* Decorative Separator Control element */
.nav-divider {
    width: 1px;
    height: 16px;
    background-color: rgba(0, 0, 0, 0.08);
    margin: 0 4px;
}

/* Floating Responsive Panels Dimension tuning */
.search-panel-card { width: 280px; }
.notifications-dropdown { width: 300px; }
.profile-dropdown { width: 220px; }
.profile-dropdown-identity { background-color: #f9fafb; }

/* Micro Utilities Elements sizes adjustments */
.fs-7 { font-size: 0.8rem !important; }
.fs-8 { font-size: 0.72rem !important; }
.width-16 { width: 16px; text-align: center; }
.line-height-zero { line-height: 0; color: #4b5563; }

/* Custom Pulse Engine Position Overwrites */
.pulse-badge {
    width: 6px !important;
    height: 6px !important;
    top: 6px !important;
    right: 6px !important;
    border: 1.5px solid #ffffff;
}

/* Dark Mode Alignment Overrides */
body.dark-mode .header {
    background: rgba(15, 23, 42, 0.8) !important;
    border-bottom-color: rgba(255, 255, 255, 0.08) !important;
}
body.dark-mode .header-nav .nav-icon,
body.dark-mode .user-name-label,
body.dark-mode .line-height-zero {
    color: #9ca3af !important;
}
body.dark-mode .nav-divider {
    background-color: rgba(255, 255, 255, 0.12);
}
body.dark-mode .profile-dropdown-identity {
    background-color: #111827;
}
body.dark-mode .avatar-fallback {
    background: linear-gradient(135deg, var(--primary), #ff3366);
}
    </style>



 <!-- ======= Sidebar ======= -->
 <!-- ==========================================================================
     PREMIUM SIDEBAR NAVIGATION PANEL (FONT AWESOME 6 OPTIMIZED)
     ========================================================================== -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- 1. Core Analytics / Overview Section -->
        <li class="nav-item">
            <a class="nav-link" href="{{ asset('dashboard') }}">
                <i class="fa-solid fa-chart-pie fa-fw me-2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- 2. Identity & Access Management Control -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#users-nav" data-bs-toggle="collapse" href="#" aria-expanded="false">
                <i class="fa-solid fa-user-gear fa-fw me-2"></i>
                <span>Users Control</span>
                <i class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
            </a>
            <ul id="users-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ asset('users') }}">
                        <i class="fa-solid fa-users me-2"></i><span>All Users</span>
                    </a>
                </li>
                <li>
                    <a href="{{ asset('roles') }}">
                        <i class="fa-solid fa-shield-halved me-2"></i><span>Roles & Permissions</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- 3. Content Management Engine (CMS) -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#articles-nav" data-bs-toggle="collapse" href="#" aria-expanded="false">
                <i class="fa-solid fa-feather-pointed fa-fw me-2"></i>
                <span>Articles Engine</span>
                <i class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
            </a>
            <ul id="articles-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ asset('blog') }}">
                        <i class="fa-solid fa-blog me-2"></i><span>Manage Blogs</span>
                    </a>
                </li>
                <li>
                    <a href="{{ asset('category') }}">
                        <i class="fa-solid fa-layer-group me-2"></i><span>Categories</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- 4. Global Discovery & Search Marketing (SEO) -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#seo-nav" data-bs-toggle="collapse" href="#" aria-expanded="false">
                <i class="fa-solid fa-chart-line fa-fw me-2"></i>
                <span>SEO Optimizations</span>
                <i class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
            </a>
            <ul id="seo-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ asset('seo-settings') }}">
                        <i class="fa-solid fa-sliders me-2"></i><span>Meta Configurations</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- 5. Front-End Layout & Canvas Controls -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#home-nav" data-bs-toggle="collapse" href="#" aria-expanded="false">
                <i class="fa-solid fa-sliders fa-fw me-2"></i>
                <span>Homepage Settings</span>
                <i class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
            </a>
            <ul id="home-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ asset('banner') }}">
                        <i class="fa-solid fa-image me-2"></i><span>Hero Banner</span>
                    </a>
                </li>
                <li>
                    <a href="{{ asset('inner_banner') }}">
                        <i class="fa-solid fa-images me-2"></i><span>Inner Page Headers</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- 6. Service Portfolio Systems -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#services-nav" data-bs-toggle="collapse" href="#" aria-expanded="false">
                <i class="fa-solid fa-handshake fa-fw me-2"></i>
                <span>Core Services</span>
                <i class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
            </a>
            <ul id="services-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ asset('services-mgmt') }}">
                        <i class="fa-solid fa-list-check me-2"></i><span>Service Catalog</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- 7. Communication & Leads Matrix -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#contacts-nav" data-bs-toggle="collapse" href="#" aria-expanded="false">
                <i class="fa-solid fa-address-book fa-fw me-2"></i>
                <span>CRM & Inquiries</span>
                <i class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
            </a>
            <ul id="contacts-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ asset('contactus') }}">
                        <i class="fa-solid fa-envelope-open-text me-2"></i><span>Contact Forms</span>
                    </a>
                </li>
                <li>
                    <a href="{{ asset('contact-settings') }}">
                        <i class="fa-solid fa-gears me-2"></i><span>Routing Control</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- 8. Deep Infrastructure Settings -->
        <li class="nav-item">
            <a href="{{ asset('settings') }}" class="nav-link collapsed">
                <i class="fa-solid fa-gear fa-fw me-2"></i>
                <span>System Configurations</span>
            </a>
        </li>

    </ul>

</aside>
<!-- End Sidebar Panel -->



  <main id="main" class="main">

    @yield('AdminContent')
  </main>

<!-- Dark Mode Button -->
<button class="dark-toggle-btn" onclick="toggleDarkMode()">
    <i class="fas fa-moon"></i> Toggle Mode
  </button>

    {{-- <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
        <div class="copyright">
          &copy; Copyright <strong><span>© 2025 All Rights Reserved | Designed with ❤️ by </span></strong>Links Station
        </div>


      </footer><!-- End Footer --> --}}

      <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

      <!-- Vendor JS Files -->
      <script src="{{ asset ('Dashboard_assets/vendor/apexcharts/apexcharts.min.js')}}"></script>
      <script src="{{ asset ('Dashboard_assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
      <script src="{{asset  ('Dashboard_assets/vendor/chart.js/chart.umd.js')}}"></script>
      <script src="{{ asset ('Dashboard_assets/vendor/echarts/echarts.min.js')}}"></script>
      <script src="{{ asset('Dashboard_assets/vendor/quill/quill.js')}}"></script>
      <script src=  "{{ asset( 'Dashboard_assets/vendor/simple-datatables/simple-datatables.js')}}"></script>
      <script src="{{asset  ('Dashboard_assets/vendor/tinymce/tinymce.min.js')}}"></script>
      <script src="{{ asset ('Dashboard_assets/vendor/php-email-form/validate.js')}}"></script>
      {{-- search --}}
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

      <!-- Template Main JS File -->
      <script src="{{ asset('Dashboard_assets/js/main.js')}}"></script>

      @stack('scripts')

    </body>
    <script>
        $('#searchToggle').on('click', function (e) {
            e.preventDefault();
            $('#searchBoxWrapper').toggle();
            $('#blogSearch').focus();
        });

        $('#blogSearch').on('keyup', function () {
            let query = $(this).val();

            if (query.length > 1) {
                $.ajax({
                    url: '{{ route("blog.search") }}',
                    method: 'GET',
                    data: { q: query },
                    success: function (data) {
                        let results = data.map(blog => `
                            <li class="list-group-item">
                                <a href="{{ route('Dashboard.admin.blog.index') }}?highlight=${blog.id}" style="text-decoration:none;">
                                    ${blog.title}
                                </a>
                            </li>
                        `);
                        $('#searchResults').html(results.join(''));
                    }
                });
            } else {
                $('#searchResults').empty();
            }
        });
    </script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.querySelector('.search-input');
        const rows = document.querySelectorAll('table tbody tr');

        searchInput.addEventListener('keyup', function () {
            const value = this.value.toLowerCase();

            rows.forEach(row => {
                const rowText = row.innerText.toLowerCase();
                row.style.display = rowText.includes(value) ? '' : 'none';
            });
        });
    });


    // darkmodehere

    function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
  }

  // Load mode preference
  window.onload = function () {
    if (localStorage.getItem('darkMode') === 'true') {
      document.body.classList.add('dark-mode');
    }
  };
</script>



    </html>

