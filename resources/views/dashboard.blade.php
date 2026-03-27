<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SVMS Guard Dashboard | Smart Visitor Monitoring System</title>
  <meta name="description" content="Security guard dashboard for Smart Visitor Monitoring System. Monitor active visitors, register new visitors, process exits, and manage alerts in real-time.">
  <meta name="keywords" content="visitor management, security dashboard, SVMS, guard interface, visitor monitoring, campus security">
  <meta property="og:type" content="website">
  <meta property="og:title" content="SVMS Guard Dashboard | Smart Visitor Monitoring System">
  <meta property="og:description" content="Security guard dashboard for Smart Visitor Monitoring System. Monitor active visitors, register new visitors, process exits, and manage alerts in real-time.">

  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/main.css'])
  @else
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
  @endif
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'DM Sans', sans-serif; }
    .sv-sidebar {
      width: 252px;
      background: linear-gradient(180deg, #31459f 0%, #2a367d 100%);
      color: #eef1ff;
      padding: 24px 14px 18px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      box-shadow: 6px 0 30px rgba(23, 37, 84, 0.24);
      z-index: 5;
    }

    .sv-brand {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0 10px;
    }

    .sv-brand-mark {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: #f8fbff;
      display: grid;
      place-items: center;
      box-shadow: 0 10px 14px rgba(14, 30, 86, 0.15);
    }

    .sv-brand-mark img {
      width: 30px;
      height: 30px;
      object-fit: contain;
    }

    .sv-brand-title {
      color: #ffffff;
      font-weight: 800;
      font-size: 25px;
      line-height: 1;
      letter-spacing: -0.5px;
    }

    .sv-brand-subtitle {
      margin-top: 4px;
      color: #bdc8f5;
      font-size: 11px;
      line-height: 1.2;
    }

    .sv-nav {
      display: grid;
      gap: 6px;
    }

    .sidebar-nav-item {
      border: 1px solid transparent;
      border-radius: 12px;
      color: #cad3fb;
      background: transparent;
      padding: 12px 14px;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 15px;
      font-weight: 600;
      text-align: left;
      cursor: pointer;
      transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }

    .sidebar-nav-item:hover {
      border-color: rgba(255, 255, 255, 0.22);
      background: rgba(255, 255, 255, 0.14);
      color: #ffffff;
      transform: translateX(2px);
    }

    .sidebar-nav-item.active {
      color: #ffffff;
      border-color: rgba(255, 255, 255, 0.34);
      background: rgba(255, 255, 255, 0.18);
    }

    .sv-nav-icon {
      width: 20px;
      height: 20px;
      object-fit: contain;
      opacity: 0.9;
      flex: 0 0 20px;
    }

    .sv-sidebar-footer {
      margin-top: auto;
      border-top: 1px solid rgba(255, 255, 255, 0.15);
      padding-top: 14px;
    }

    .sv-officer {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #ffffff;
      padding: 6px 8px;
      margin-bottom: 10px;
      font-weight: 600;
      font-size: 14px;
    }

    .sv-avatar {
      width: 30px;
      height: 30px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.2);
      display: grid;
      place-items: center;
      flex: 0 0 30px;
    }

    .sv-logout {
      width: 100%;
      border: 1px solid rgba(255, 255, 255, 0.22);
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.1);
      color: #ff566c;
      font-size: 14px;
      font-weight: 700;
      padding: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
    }

    .sv-logout:hover {
      background: rgba(255, 255, 255, 0.18);
      color: #ff3f57;
    }

    .sv-logout-icon {
      width: 16px;
      height: 16px;
      object-fit: contain;
    }

    @media (max-width: 1023px) {
      #mobile-sidebar.sv-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        width: min(78vw, 290px);
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        z-index: 50;
      }

      #mobile-sidebar.sv-sidebar:not(.-translate-x-full) {
        transform: translateX(0);
      }
    }

    .card-hover { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
    .action-card-hover { transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease; }
    .action-card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(53,64,143,0.3); }
  </style>
  
  <script type="module" async src="https://static.rocket.new/rocket-web.js?_cfg=https%3A%2F%2Fnusecure8301back.builtwithrocket.new&_be=https%3A%2F%2Fappanalytics.rocket.new&_v=0.1.17"></script>
  <script type="module" defer src="https://static.rocket.new/rocket-shot.js?v=0.0.2"></script>
  </head>
<body class="bg-[#f4f6fb] min-h-screen">

  <div class="flex min-h-screen">

    <!-- Desktop Sidebar -->
    <aside class="hidden lg:flex sv-sidebar flex-shrink-0" id="desktop-sidebar">
      <div class="sv-brand">
        <div class="sv-brand-mark" aria-hidden="true">
          <img src="{{ asset('images/img_image_1.png') }}" alt="NU Logo" />
        </div>
        <div>
          <h1 class="sv-brand-title">SVMS Guard</h1>
          <p class="sv-brand-subtitle">Smart Visitor Monitoring</p>
        </div>
      </div>

      <nav class="sv-nav" aria-label="Main navigation">
        <button class="sidebar-nav-item active" id="nav-dashboard" role="menuitem" type="button">
          <img src="/assets/images/img_grid_white_a700.svg" alt="Dashboard">
          <span>Dashboard</span>
        </button>
        <button class="sidebar-nav-item" id="nav-register" role="menuitem" type="button" onclick="window.location.href='register'">
          <img src="/assets/images/img_material_symbol.svg" alt="Register Visitor">
          <span>Register Visitor</span>
        </button>
        <button class="sidebar-nav-item" id="nav-exit" role="menuitem" type="button" onclick="window.location.href='exit'">
          <img src="/assets/images/img_clarity_qr_code_line.svg" alt="Exit Scan">
          <span>Exit Scan</span>
        </button>
        <button class="sidebar-nav-item" id="nav-alerts" role="menuitem" type="button" onclick="window.location.href='active'">
           <img src="/assets/images/img_fluent_alert_16_filled.svg" alt="Active Alerts">
          <span>Active Alerts</span>
        </button>
      </nav>

      <div class="sv-sidebar-footer">
        <div class="sv-officer">
          <div class="sv-avatar" aria-hidden="true">
            <img src="{{ asset('images/img_clarity_avatar_solid.svg') }}" class="w-4 h-4" alt="Officer" />
          </div>
          Officer Martinez
        </div>
        <button class="sv-logout" type="button">
          <img src="{{ asset('images/img_log_out.svg') }}" class="sv-logout-icon" alt="Logout" />
          <span>Logout</span>
        </button>
      </div>
    </aside>

    <!-- Mobile Sidebar Overlay -->
    <div class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden" id="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Mobile Sidebar -->
    <aside class="sv-sidebar fixed left-0 top-0 h-full z-50 lg:hidden -translate-x-full transition-transform duration-300" id="mobile-sidebar">
      <div class="sv-brand">
        <div class="sv-brand-mark" aria-hidden="true">
          <img src="{{ asset('images/img_image_1.png') }}" alt="NU Logo" />
        </div>
        <div>
          <h2 class="sv-brand-title">SVMS Guard</h2>
          <p class="sv-brand-subtitle">Smart Visitor Monitoring</p>
        </div>
      </div>

      <nav class="sv-nav" aria-label="Mobile navigation">
        <button class="sidebar-nav-item active" role="menuitem" type="button">
          <img src="{{ asset('images/img_grid.svg') }}" class="sv-nav-icon" alt="Dashboard" />
          <span>Dashboard</span>
        </button>
        <button class="sidebar-nav-item" role="menuitem" type="button" onclick="window.location.href='register'">
          <img src="{{ asset('images/img_material_symbol.svg') }}" class="sv-nav-icon" alt="Register Visitor" />
          <span>Register Visitor</span>
        </button>
        <button class="sidebar-nav-item" role="menuitem" type="button" onclick="window.location.href='exit'">
          <img src="{{ asset('images/img_clarity_qr_code_line.svg') }}" class="sv-nav-icon" alt="Exit Scan" />
          <span>Exit Scan</span>
        </button>
        <button class="sidebar-nav-item" role="menuitem" type="button" onclick="window.location.href='active'">
          <img src="{{ asset('images/img_fluent_alert_16_filled.svg') }}" class="sv-nav-icon" alt="Active Alerts" />
          <span>Active Alerts</span>
        </button>
      </nav>

      <div class="sv-sidebar-footer">
        <div class="sv-officer">
          <div class="sv-avatar" aria-hidden="true">
            <img src="{{ asset('images/img_clarity_avatar_solid.svg') }}" class="w-4 h-4" alt="Officer" />
          </div>
          Officer Martinez
        </div>
        <button class="sv-logout" type="button">
          <img src="{{ asset('images/img_log_out.svg') }}" class="sv-logout-icon" alt="Logout" />
          <span>Logout</span>
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-w-0">

      <!-- Top Bar -->
      <header class="bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between sticky top-0 z-30">
        <div class="flex items-center gap-3">
          <!-- Mobile hamburger -->
          <button class="lg:hidden p-1.5 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors" onclick="toggleSidebar()">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </button>
          <div>
            <h1 class="text-[20px] font-bold text-gray-900 leading-tight">Dashboard Overview</h1>
            <p class="text-[12px] text-gray-400 leading-tight mt-0.5" id="current-date">Friday, March 20, 2026</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <!-- Alert badge -->
          <button class="relative p-2 rounded-lg bg-amber-50 hover:bg-amber-100 transition-colors">
            <img src="{{ asset('images/img_fluent_alert_16_filled_indigo_700.svg') }}" class="w-5 h-5" alt="Alerts" />
            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-white text-[9px] font-bold flex items-center justify-center">2</span>
          </button>
          <!-- Officer avatar -->
          <div class="flex items-center gap-2 pl-3 border-l border-gray-100">
            <div class="w-8 h-8 rounded-full bg-[#35408f]/10 flex items-center justify-center">
              <img src="{{ asset('images/img_clarity_avatar_solid.svg') }}" class="w-5 h-5" alt="Officer" />
            </div>
            <span class="hidden sm:block text-[13px] font-medium text-gray-700">Martinez</span>
          </div>
        </div>
      </header>

      <!-- Page Body -->
      <div class="flex-1 p-5 lg:p-6 space-y-5">

        <!-- Stats Row -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

          <!-- Active Visitors -->
          <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 card-hover">
            <div class="flex items-start justify-between mb-4">
              <p class="text-[13px] font-medium text-gray-500 uppercase tracking-wide">Active Visitors</p>
              <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                <img src="{{ asset('images/img_wordpress_people.svg') }}" class="w-6 h-6" alt="Visitors" />
              </div>
            </div>
            <p class="text-[36px] font-bold text-gray-900 leading-none">3</p>
            <p class="text-[12px] text-emerald-600 font-medium mt-2"> Currently on campus</p>
          </div>

          <!-- Current Time -->
          <div class="bg-[#35408f] rounded-2xl p-5 shadow-sm card-hover">
            <div class="flex items-start justify-between mb-4">
              <p class="text-[13px] font-medium text-[#a8b4e8] uppercase tracking-wide">Current Time</p>
              <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center">
                <img src="{{ asset('images/img_mdi_clock_outline.svg') }}" class="w-6 h-6" alt="Clock" />
              </div>
            </div>
            <p class="text-[36px] font-bold text-white leading-none" id="current-time">09:18 PM</p>
            <p class="text-[12px] text-[#a8b4e8] font-medium mt-2">Live clock</p>
          </div>

          <!-- Active Alerts -->
          <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 card-hover">
            <div class="flex items-start justify-between mb-4">
              <p class="text-[13px] font-medium text-gray-500 uppercase tracking-wide">Active Alerts</p>
              <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                <img src="{{ asset('images/img_fluent_alert_16_filled_indigo_700.svg') }}" class="w-6 h-6" alt="Alerts" />
              </div>
            </div>
            <p class="text-[36px] font-bold text-gray-900 leading-none">2</p>
            <p class="text-[12px] text-amber-600 font-medium mt-2">1 overstay  1 ready to exit</p>
          </div>
        </div>

        <!-- Action Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

          <!-- Register New Visitor -->
          <div class="bg-[#35408f] rounded-2xl p-6 shadow-sm cursor-pointer action-card-hover">
            <div class="flex items-start justify-between mb-5">
              <div class="w-11 h-11 bg-[#ffd41d] rounded-xl flex items-center justify-center">
                <img src="{{ asset('images/img_material_symbol_indigo_700.svg') }}" class="w-6 h-6" alt="Register" />
              </div>
              <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center">
                <img src="{{ asset('images/img_fluent_mdl2_back.svg') }}" class="w-4 h-4" alt="Arrow" />
              </div>
            </div>
            <h2 class="text-[20px] font-bold text-white leading-tight">Register New Visitor</h2>
            <p class="text-[13px] text-[#a8b4e8] mt-1.5 leading-relaxed">Scan face and ID, fill form, generate QR ticket</p>
          </div>

          <!-- Exit Scan -->
          <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 cursor-pointer card-hover">
            <div class="flex items-start justify-between mb-5">
              <div class="w-11 h-11 bg-slate-100 rounded-xl flex items-center justify-center">
                <img src="{{ asset('images/img_clarity_qr_code_line.svg') }}" class="w-6 h-6" alt="Exit Scan" />
              </div>
              <div class="w-8 h-8 bg-gray-50 rounded-lg flex items-center justify-center">
                <img src="{{ asset('images/img_fluent_mdl2_back_gray_800.svg') }}" class="w-4 h-4" alt="Arrow" />
              </div>
            </div>
            <h2 class="text-[20px] font-bold text-gray-800 leading-tight">Exit Scan</h2>
            <p class="text-[13px] text-gray-400 mt-1.5 leading-relaxed">Scan visitor QR code to process exit</p>
          </div>
        </div>

        <!-- Alerts Banner -->
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-center gap-4 cursor-pointer hover:bg-amber-100 transition-colors duration-200">
          <div class="w-10 h-10 bg-[#ffd41d] rounded-xl flex items-center justify-center flex-shrink-0">
            <img src="{{ asset('images/img_fluent_alert_16_filled_indigo_700.svg') }}" class="w-5 h-5" alt="Alert" />
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-[14px] font-semibold text-amber-900">Active Alerts</p>
            <p class="text-[12px] text-amber-700 mt-0.5">1 visitor ready to exit Â· 1 overstay detected</p>
          </div>
          <div class="flex-shrink-0">
            <img src="{{ asset('images/img_fluent_mdl2_back.svg') }}" class="w-4 h-4 opacity-50" alt="Arrow" />
          </div>
        </div>

        <!-- Active Visitors Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
          <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div>
              <h2 class="text-[15px] font-bold text-gray-900">Active Visitors Inside Campus</h2>
              <p class="text-[12px] text-gray-400 mt-0.5">3 visitors currently on premises</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">3 Active</span>
          </div>

          <div class="divide-y divide-gray-50">

            <!-- Visitor 1: Robert Kim -->
            <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50/60 transition-colors">
              <div class="w-10 h-10 rounded-full bg-[#35408f]/10 flex items-center justify-center flex-shrink-0">
                <img src="{{ asset('images/img_clarity_avatar_solid_black_900.svg') }}" class="w-6 h-6" alt="Robert Kim" />
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-[14px] font-semibold text-gray-800">Robert Kim</p>
                <p class="text-[12px] text-gray-400 mt-0.5">Finance Department Â· 09:23 AM</p>
              </div>
              <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold border border-emerald-100">Arrived</span>
            </div>

            <!-- Visitor 2: Maria Garcia -->
            <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50/60 transition-colors">
              <div class="w-10 h-10 rounded-full bg-[#35408f]/10 flex items-center justify-center flex-shrink-0">
                <img src="{{ asset('images/img_clarity_avatar_solid_black_900.svg') }}" class="w-6 h-6" alt="Maria Garcia" />
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-[14px] font-semibold text-gray-800">Maria Garcia</p>
                <p class="text-[12px] text-gray-400 mt-0.5">IT Department Â· 11:53 AM</p>
              </div>
              <span class="inline-flex items-center px-3 py-1 rounded-full bg-cyan-50 text-cyan-700 text-[11px] font-semibold border border-cyan-100">In Transit</span>
            </div>

            <!-- Visitor 3: John Anderson -->
            <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50/60 transition-colors">
              <div class="w-10 h-10 rounded-full bg-[#35408f]/10 flex items-center justify-center flex-shrink-0">
                <img src="{{ asset('images/img_clarity_avatar_solid_black_900.svg') }}" class="w-6 h-6" alt="John Anderson" />
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-[14px] font-semibold text-gray-800">John Anderson</p>
                <p class="text-[12px] text-gray-400 mt-0.5">Human Resources Â· 10:23 AM</p>
              </div>
              <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold border border-emerald-100">Arrived</span>
            </div>

          </div>
        </div>

      </div>
    </main>
  </div>

  <script>
    // Live clock
    function updateClock() {
      const now = new Date();
      const hours = now.getHours();
      const minutes = now.getMinutes().toString().padStart(2, '0');
      const ampm = hours >= 12 ? 'PM' : 'AM';
      const displayHours = (hours % 12 || 12).toString().padStart(2, '0');
      const el = document.getElementById('current-time');
      if (el) el.textContent = displayHours + ':' + minutes + ' ' + ampm;
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Current date
    (function() {
      const el = document.getElementById('current-date');
      if (el) {
        const now = new Date();
        el.textContent = now.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
      }
    })();

    // Mobile sidebar toggle
    function toggleSidebar() {
      const sidebar = document.getElementById('mobile-sidebar');
      const overlay = document.getElementById('sidebar-overlay');
      if (sidebar.classList.contains('-translate-x-full')) {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
      } else {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
      }
    }

    // Nav active state
    document.addEventListener('DOMContentLoaded', function() {
      const navItems = document.querySelectorAll('.sidebar-nav-item');
      navItems.forEach(item => {
        item.addEventListener('click', function() {
          navItems.forEach(n => {
            n.classList.remove('active');
            n.querySelector('span').classList.remove('text-white');
            n.querySelector('span').classList.add('text-white/80');
          });
          this.classList.add('active');
          this.querySelector('span').classList.remove('text-white/80');
          this.querySelector('span').classList.add('text-white');
          if (window.innerWidth < 1024) toggleSidebar();
        });
      });
    });

    window.addEventListener('resize', function() {
      if (window.innerWidth >= 1024) {
        const sidebar = document.getElementById('mobile-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
      }
    });
  </script>
</body>
</html>

