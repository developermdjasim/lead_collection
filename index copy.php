<?php
require_once __DIR__ . '/config.php';
require_login_page();

$currentUserId = (int)$_SESSION['user_id'];
$currentUserName = $_SESSION['user_name'] ?? 'Team';
$currentUserEmail = $_SESSION['user_email'] ?? '';
$currentUserRole = $_SESSION['user_role'] ?? 'general_admin';
$isSuperAdmin = ($currentUserRole === 'super_admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LeadFlow BD — Page Customer Lead &amp; Team Call Manager</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'system-ui', 'sans-serif'],
          },
        },
      },
    };
  </script>
  <style>
    body {
      font-family: 'Inter', system-ui, sans-serif;
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">
  <!-- Top Navbar (No Export / No Backup) -->
  <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
      <div class="flex items-center gap-3 min-w-0">
        <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shrink-0">
          <i data-lucide="layers" class="w-5 h-5"></i>
        </div>
        <div class="min-w-0">
          <div class="flex items-center gap-2">
            <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">LeadFlow BD</h1>
            <?php if ($isSuperAdmin): ?>
              <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase rounded-md bg-amber-100 text-amber-800 border border-amber-200">Super Admin</span>
            <?php else: ?>
              <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-md bg-slate-100 text-slate-600">Admin</span>
            <?php endif; ?>
          </div>
          <p class="text-xs text-slate-500 hidden sm:block">Signed in as <strong class="text-slate-700"><?= htmlspecialchars($currentUserName) ?></strong></p>
        </div>
      </div>

      <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
        <button id="viewAllBtn" type="button" class="text-xs font-medium px-2.5 py-2 rounded-lg border transition whitespace-nowrap">
          All Active
        </button>
        <button id="viewNibeNaBtn" type="button" class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-2 rounded-lg border transition whitespace-nowrap">
          <i data-lucide="user-x" class="w-3.5 h-3.5"></i>
          <span>Nibe Na</span>
          <span id="nibeNaBadge" class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-slate-200 text-slate-700">0</span>
        </button>

        <?php if ($isSuperAdmin): ?>
          <button id="openSuperPanelBtn" type="button" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-900 text-xs font-semibold transition whitespace-nowrap">
            <i data-lucide="shield-check" class="w-4 h-4 text-amber-700"></i>
            <span class="hidden md:inline">Super Panel</span>
          </button>
        <?php endif; ?>

        <button id="openProfileBtn" type="button" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition whitespace-nowrap">
          <i data-lucide="user-circle" class="w-4 h-4 text-indigo-600"></i>
          <span class="hidden sm:inline">Profile</span>
        </button>

        <button id="openAddModalBtn" type="button" class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold shadow-sm transition whitespace-nowrap">
          <i data-lucide="plus" class="w-4 h-4"></i>
          <span>Add Lead</span>
        </button>

        <a href="logout.php" class="inline-flex items-center gap-1 px-2.5 py-2 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition whitespace-nowrap" title="Logout">
          <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
          <span class="hidden sm:inline">Logout</span>
        </a>
      </div>
    </div>
  </header>

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6 space-y-5">
    <!-- Emergency Pending Call Alert Banner -->
    <section id="emergencyBanner" class="hidden rounded-2xl border border-rose-500 bg-gradient-to-r from-rose-600 to-red-600 text-white px-4 py-3 shadow-sm"></section>

    <!-- Time Over Banner -->
    <section id="timeOverBanner" class="hidden rounded-2xl border border-amber-500 bg-gradient-to-r from-amber-500 to-orange-500 text-white px-4 py-3 shadow-sm"></section>

    <!-- Top Summary KPIs -->
    <section id="kpiSection" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4"></section>

    <!-- Super Admin Overview Section -->
    <?php if ($isSuperAdmin): ?>
      <section id="superAdminOverview" class="bg-white rounded-2xl border border-amber-200 shadow-sm p-4 sm:p-5 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center">
              <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
            <div>
              <h2 class="text-sm sm:text-base font-bold text-slate-900">Super Admin — User Performance &amp; Activity</h2>
              <p class="text-xs text-slate-500">Kar kar theke kotogula school Paid-e geche, ke koto ta Nibe Na bolse, o ke ki korche</p>
            </div>
          </div>
          <button id="openAddUserBtn" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
            <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
            <span>Add User</span>
          </button>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-amber-50/70 border-b border-amber-200 text-amber-950 uppercase tracking-wider">
                <th class="py-2.5 px-3 font-bold">User</th>
                <th class="py-2.5 px-3 font-bold">Role</th>
                <th class="py-2.5 px-3 font-bold">Paid Schools</th>
                <th class="py-2.5 px-3 font-bold">Paid Amount</th>
                <th class="py-2.5 px-3 font-bold">Nibe Na</th>
                <th class="py-2.5 px-3 font-bold">Booked (Active / Total)</th>
                <th class="py-2.5 px-3 font-bold">Stage Moves</th>
              </tr>
            </thead>
            <tbody id="superUsersTableBody" class="divide-y divide-slate-100"></tbody>
          </table>
        </div>
      </section>
    <?php endif; ?>

    <!-- Horizontal Navbar-Style Category Bar -->
    <nav aria-label="Lead pipeline stages" class="bg-white rounded-2xl border border-slate-200 shadow-sm px-2.5 py-2">
      <div class="flex items-center gap-2">
        <div id="categoryTabs" class="flex-1 flex flex-wrap items-center gap-1.5"></div>
        <button id="openAddStageBtn" type="button" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-dashed border-indigo-300 bg-indigo-50/70 hover:bg-indigo-100 text-indigo-700 text-xs font-bold whitespace-nowrap shrink-0 transition" title="Add new category to navbar">
          <i data-lucide="plus" class="w-3.5 h-3.5"></i>
          <span>Add Stage</span>
        </button>
      </div>
    </nav>

    <!-- Software Training Per Day Call Date & Pending Panel -->
    <section id="perDayCallPanel" class="hidden rounded-2xl border p-4 transition-all"></section>

    <!-- Main Search & Filters Toolbar -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-3.5 sm:p-4">
      <div class="flex flex-col md:flex-row md:items-center gap-3">
        <div class="relative flex-1">
          <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
          <input id="searchInput" type="text" placeholder="Search by Mobile, District, Software ID, School Name, Booked By or Notes..." class="w-full pl-10 pr-9 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition" />
          <button id="clearSearchBtn" type="button" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
          <select id="districtFilter" class="text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">All Districts</option>
          </select>

          <select id="softwareFilter" class="text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">All Software IDs</option>
          </select>

          <select id="statusFilter" class="text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">All Call Status</option>
            <option value="pending">Call Baki (Pending)</option>
            <option value="called">Called / Done</option>
            <option value="booked">Booked Only</option>
          </select>

          <button id="clearFiltersBtn" type="button" class="hidden inline-flex items-center gap-1 text-xs font-semibold px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>
    </section>

    <!-- Selected Category Data Table / Cards -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
          <div class="flex items-center gap-2.5">
            <span id="activeStageDot" class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
            <h3 id="activeStageTitle" class="text-base font-bold text-slate-900">Call Again (3d)</h3>
            <span id="activeStageCount" class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-slate-100 text-slate-700">0</span>
          </div>

          <!-- Green-marked Search Input inside Stage Header -->
          <div class="relative w-48 sm:w-64">
            <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input id="stageSearchInput" type="text" placeholder="Search in this stage..." class="w-full pl-8 pr-7 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition" />
            <button id="clearStageSearchBtn" type="button" class="hidden absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
              <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <button id="quickAddHereBtn" type="button" class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition">
            <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
            <span>Add to this stage</span>
          </button>
        </div>
      </div>

      <!-- Desktop Table -->
      <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
              <th class="py-3.5 px-5">Phone &amp; Emergency</th>
              <th class="py-3.5 px-4">District &amp; Software</th>
              <th class="py-3.5 px-4">Call Booking Lock</th>
              <th class="py-3.5 px-4">Stage / Move To</th>
              <th class="py-3.5 px-4">Call Date &amp; Status</th>
              <th class="py-3.5 px-4">Charges &amp; Notes</th>
              <th class="py-3.5 px-5 text-right">Edit<?php if ($isSuperAdmin): ?> / More<?php endif; ?></th>
            </tr>
          </thead>
          <tbody id="leadsTableBody" class="divide-y divide-slate-100 text-sm"></tbody>
        </table>
      </div>

      <!-- Mobile Cards -->
      <div id="leadsMobileList" class="md:hidden divide-y divide-slate-100"></div>

      <!-- Empty State -->
      <div id="emptyState" class="hidden py-14 px-6 text-center">
        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
          <i data-lucide="inbox" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-semibold text-slate-800">No leads found here</h4>
        <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Add a new lead or change your search/date filter.</p>
        <button id="emptyAddBtn" type="button" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
          <i data-lucide="plus" class="w-4 h-4"></i>
          <span>Add New Lead</span>
        </button>
      </div>
    </section>
  </main>

  <!-- Add / Edit Lead Modal (Phone required, Installation & Monthly Charge required, no Page/Source or Customer/Shop) -->
  <div id="leadModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-xl max-h-[92vh] overflow-y-auto">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
          </div>
          <h3 id="modalTitle" class="text-base font-bold text-slate-900">Add New Lead</h3>
        </div>
        <button id="closeModalBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form id="leadForm" class="p-5 space-y-4">
        <input type="hidden" id="leadIdInput" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="mobileInput" class="block text-xs font-semibold text-slate-700 mb-1.5">
              Phone Number <span class="text-rose-500">*</span>
            </label>
            <input id="mobileInput" type="tel" required placeholder="017XXXXXXXX" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>

          <div>
            <label for="districtInput" class="block text-xs font-semibold text-slate-700 mb-1.5">District</label>
            <input id="districtInput" list="bdDistricts" placeholder="e.g. Dhaka, Cumilla" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <datalist id="bdDistricts"></datalist>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="softwareIdInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Software ID</label>
            <input id="softwareIdInput" list="softwareIdSuggestions" placeholder="e.g. SCHOOL-101, POS-205" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            <datalist id="softwareIdSuggestions">
              <option value="SCHOOL-101"></option>
              <option value="POS-202"></option>
              <option value="PHARM-303"></option>
              <option value="ERP-404"></option>
              <option value="ECOM-505"></option>
              <option value="HOSP-606"></option>
            </datalist>
          </div>

          <div>
            <label for="categoryInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Category / Stage</label>
            <select id="categoryInput" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></select>
          </div>
        </div>

        <!-- Mandatory School Details Section -->
        <div id="modalSchoolSection" class="hidden rounded-2xl border-2 border-indigo-200 bg-indigo-50/50 p-4 space-y-3">
          <div class="flex items-center gap-2">
            <i data-lucide="graduation-cap" class="w-4 h-4 text-indigo-600"></i>
            <h4 class="text-xs font-bold text-indigo-950 uppercase tracking-wide">Software Making — School Info (Sobgulo Ditei Hobe)</h4>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="sm:col-span-2">
              <label for="schoolLogoInput" class="block text-xs font-semibold text-slate-700 mb-1">School Logo <span class="text-rose-500">*</span></label>
              <div class="flex items-center gap-3">
                <img id="schoolLogoPreview" src="" alt="School Logo" class="hidden w-12 h-12 rounded-xl object-cover border border-indigo-200 bg-white shrink-0" />
                <input id="schoolLogoInput" type="file" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer" />
              </div>
              <p id="schoolLogoStatus" class="text-[11px] text-indigo-700 mt-1 hidden"></p>
            </div>

            <div>
              <label for="schoolNameInput" class="block text-xs font-semibold text-slate-700 mb-1">School Name <span class="text-rose-500">*</span></label>
              <input id="schoolNameInput" type="text" placeholder="e.g. Ideal Public School" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>

            <div>
              <label for="schoolAddressInput" class="block text-xs font-semibold text-slate-700 mb-1">School Address <span class="text-rose-500">*</span></label>
              <input id="schoolAddressInput" type="text" placeholder="e.g. Mirpur-10, Dhaka" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>

            <div>
              <label for="schoolEmailInput" class="block text-xs font-semibold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
              <input id="schoolEmailInput" type="email" placeholder="school@example.com" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>

            <div>
              <label for="schoolMobileInput" class="block text-xs font-semibold text-slate-700 mb-1">School Mobile <span class="text-rose-500">*</span></label>
              <input id="schoolMobileInput" type="tel" placeholder="017XXXXXXXX" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>

            <div class="sm:col-span-2">
              <label for="schoolUserNameInput" class="block text-xs font-semibold text-slate-700 mb-1">User Name <span class="text-rose-500">*</span></label>
              <input id="schoolUserNameInput" type="text" placeholder="e.g. ideal_school_admin" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>
          </div>
        </div>

        <!-- Two required charge cells: Installation Charge & Monthly Charge -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="installationChargeInput" class="block text-xs font-semibold text-slate-700 mb-1.5">
              Installation Charge (৳) <span class="text-rose-500">*</span>
            </label>
            <input id="installationChargeInput" type="number" min="0" step="any" required placeholder="e.g. 5000" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>

          <div>
            <label for="monthlyChargeInput" class="block text-xs font-semibold text-slate-700 mb-1.5">
              Monthly Charge (৳) <span class="text-rose-500">*</span>
            </label>
            <input id="monthlyChargeInput" type="number" min="0" step="any" required placeholder="e.g. 1000" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="callDateInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Next Call Date</label>
            <input id="callDateInput" type="date" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>

          <div>
            <label for="callStatusInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Call Status</label>
            <select id="callStatusInput" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
              <option value="pending">Call Baki (Pending)</option>
              <option value="called">Called / Done</option>
            </select>
          </div>
        </div>

        <div>
          <label for="notesInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Notes / Requirement</label>
          <textarea id="notesInput" rows="2" placeholder="e.g. Demo dekhte chaiche, bikale call dite bolche..." class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
        </div>

        <label class="flex items-center justify-between gap-3 p-3 rounded-xl border border-rose-200 bg-rose-50/60 cursor-pointer">
          <div class="flex items-center gap-2.5">
            <i data-lucide="siren" class="w-4 h-4 text-rose-600"></i>
            <div>
              <div class="text-xs font-bold text-rose-900">Emergency Tag</div>
              <div class="text-[11px] text-rose-700">On rakhle upore Emergency Call Alert-e dekhabe</div>
            </div>
          </div>
          <input id="emergencyInput" type="checkbox" class="w-4 h-4 accent-rose-600 rounded cursor-pointer" />
        </label>

        <div class="pt-2 flex items-center justify-end gap-2.5 border-t border-slate-100">
          <button id="cancelModalBtn" type="button" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">Cancel</button>
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">Save Lead</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Stage Change Confirmation Modal -->
  <div id="stageChangeModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg max-h-[92vh] overflow-y-auto">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
            <i data-lucide="arrow-right-left" class="w-4 h-4"></i>
          </div>
          <h3 class="text-base font-bold text-slate-900">Confirm Stage Change</h3>
        </div>
        <button id="closeStageModalBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form id="stageChangeForm" class="p-5 space-y-4">
        <div id="stageChangeSummary" class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700"></div>

        <div>
          <label for="changerNameInput" class="block text-xs font-semibold text-slate-700 mb-1.5">
            Apnar Nam (Ke Stage Change Korchen?) <span class="text-rose-500">*</span>
          </label>
          <input id="changerNameInput" type="text" required value="<?= htmlspecialchars($currentUserName) ?>" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>

        <div id="stageSchoolSection" class="hidden rounded-2xl border-2 border-indigo-200 bg-indigo-50/50 p-4 space-y-3">
          <div class="flex items-center gap-2">
            <i data-lucide="graduation-cap" class="w-4 h-4 text-indigo-600"></i>
            <h4 class="text-xs font-bold text-indigo-950 uppercase tracking-wide">Software Making — School Info (Sobgulo Ditei Hobe)</h4>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="sm:col-span-2">
              <label for="stSchoolLogoInput" class="block text-xs font-semibold text-slate-700 mb-1">School Logo <span class="text-rose-500">*</span></label>
              <div class="flex items-center gap-3">
                <img id="stSchoolLogoPreview" src="" alt="School Logo" class="hidden w-12 h-12 rounded-xl object-cover border border-indigo-200 bg-white shrink-0" />
                <input id="stSchoolLogoInput" type="file" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer" />
              </div>
              <p id="stSchoolLogoStatus" class="text-[11px] text-indigo-700 mt-1 hidden"></p>
            </div>

            <div>
              <label for="stSchoolNameInput" class="block text-xs font-semibold text-slate-700 mb-1">School Name <span class="text-rose-500">*</span></label>
              <input id="stSchoolNameInput" type="text" placeholder="e.g. Ideal Public School" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>

            <div>
              <label for="stSchoolAddressInput" class="block text-xs font-semibold text-slate-700 mb-1">School Address <span class="text-rose-500">*</span></label>
              <input id="stSchoolAddressInput" type="text" placeholder="e.g. Mirpur-10, Dhaka" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>

            <div>
              <label for="stSchoolEmailInput" class="block text-xs font-semibold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
              <input id="stSchoolEmailInput" type="email" placeholder="school@example.com" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>

            <div>
              <label for="stSchoolMobileInput" class="block text-xs font-semibold text-slate-700 mb-1">School Mobile <span class="text-rose-500">*</span></label>
              <input id="stSchoolMobileInput" type="tel" placeholder="017XXXXXXXX" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>

            <div class="sm:col-span-2">
              <label for="stSchoolUserNameInput" class="block text-xs font-semibold text-slate-700 mb-1">User Name <span class="text-rose-500">*</span></label>
              <input id="stSchoolUserNameInput" type="text" placeholder="e.g. ideal_school_admin" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>
          </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
          <button id="cancelStageModalBtn" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">Confirm &amp; Move</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Book Call Confirmation Modal ("Are you sure?" + Book Now / Cancel) -->
  <div id="bookCallModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-sm p-5 space-y-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
            <i data-lucide="lock" class="w-4 h-4"></i>
          </div>
          <h3 class="text-base font-bold text-slate-900">Book Number for Call</h3>
        </div>
        <button id="closeBookModalBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <div class="space-y-1">
        <p class="text-sm font-semibold text-slate-800">Are you sure?</p>
        <p id="bookModalInfo" class="text-xs text-slate-500"></p>
      </div>
      <div class="flex items-center justify-end gap-2 pt-2">
        <button id="cancelBookModalBtn" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
        <button id="confirmBookNowBtn" type="button" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">Book Now</button>
      </div>
    </div>
  </div>

  <!-- Add Custom Navbar Stage Modal -->
  <div id="addStageModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-sm p-5 space-y-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <i data-lucide="folder-plus" class="w-4 h-4"></i>
          </div>
          <h3 class="text-base font-bold text-slate-900">Add Navbar Stage</h3>
        </div>
        <button id="closeAddStageBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <form id="addStageForm" class="space-y-3.5">
        <div>
          <label for="newStageNameInput" class="block text-xs font-semibold text-slate-700 mb-1.5">
            Stage / Category Name <span class="text-rose-500">*</span>
          </label>
          <input id="newStageNameInput" type="text" required placeholder="e.g. 7 Days Por Call, Demo Done" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label for="newStageDaysInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Auto Call After (Days)</label>
            <input id="newStageDaysInput" type="number" min="0" placeholder="e.g. 2 or 7" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div>
            <label for="newStageColorInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Color Theme</label>
            <select id="newStageColorInput" class="w-full px-3 py-2.5 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
              <option value="indigo">Indigo</option>
              <option value="sky">Sky Blue</option>
              <option value="emerald">Emerald</option>
              <option value="amber">Amber</option>
              <option value="rose">Rose</option>
              <option value="violet">Violet</option>
              <option value="teal">Teal</option>
            </select>
          </div>
        </div>
        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
          <button id="cancelAddStageBtn" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">Add to Navbar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- User Profile & Change Password Modal -->
  <div id="profileModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-5 space-y-5">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div class="flex items-center gap-2">
          <i data-lucide="user-circle" class="w-5 h-5 text-indigo-600"></i>
          <h3 class="text-base font-bold text-slate-900">User Profile</h3>
        </div>
        <button id="closeProfileBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
        <div class="flex justify-between"><span class="text-slate-500">Name:</span><strong class="text-slate-900"><?= htmlspecialchars($currentUserName) ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Email:</span><strong class="text-slate-800"><?= htmlspecialchars($currentUserEmail) ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Role:</span><strong class="uppercase text-indigo-700"><?= htmlspecialchars($currentUserRole) ?></strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Total Booked:</span><strong id="profileTotalBooked" class="text-slate-900">0</strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Active Bookings:</span><strong id="profileActiveBooked" class="text-amber-700">0</strong></div>
      </div>

      <div>
        <button id="toggleChangePassBtn" type="button" class="w-full py-2.5 px-4 rounded-xl border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold flex items-center justify-center gap-2 transition">
          <i data-lucide="key-round" class="w-4 h-4"></i>
          <span>Change Password</span>
        </button>

        <form id="changePasswordForm" class="hidden mt-3 space-y-3 pt-3 border-t border-slate-100">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Current Password</label>
            <input id="currentPassInput" type="password" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">New Password (min 6 chars)</label>
            <input id="newPassInput" type="password" required minlength="6" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div class="flex justify-end gap-2">
            <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">Update Password</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php if ($isSuperAdmin): ?>
    <!-- Super Admin Add User Modal -->
    <div id="addUserModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
      <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-5 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <h3 class="text-base font-bold text-slate-900">Add New Team User</h3>
          <button id="closeAddUserBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>
        <form id="addUserForm" class="space-y-3.5">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name <span class="text-rose-500">*</span></label>
            <input id="newUserNameInput" type="text" required placeholder="e.g. Rakib Hasan" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
            <input id="newUserEmailInput" type="email" required placeholder="rakib@example.com" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Password (min 6 chars) <span class="text-rose-500">*</span></label>
            <input id="newUserPassInput" type="password" required minlength="6" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Role</label>
            <select id="newUserRoleInput" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
              <option value="general_admin">General Admin</option>
              <option value="super_admin">Super Admin</option>
            </select>
          </div>
          <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
            <button id="cancelAddUserBtn" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
            <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">Create User</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Super Admin Full Activity Logs Modal -->
    <div id="superLogsModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
      <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-2xl max-h-[85vh] overflow-y-auto p-5 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 sticky top-0 bg-white">
          <h3 class="text-base font-bold text-slate-900">Super Admin — Recent User Activity Logs</h3>
          <button id="closeSuperLogsBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>
        <div id="superLogsList" class="divide-y divide-slate-100 text-xs"></div>
      </div>
    </div>

    <!-- Super Admin Per-Lead History Modal (from Three Dot) -->
    <div id="leadHistoryModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
      <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-xl max-h-[85vh] overflow-y-auto p-5 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 sticky top-0 bg-white">
          <div>
            <h3 id="leadHistoryTitle" class="text-base font-bold text-slate-900">Lead History</h3>
            <p id="leadHistorySubtitle" class="text-xs text-slate-500"></p>
          </div>
          <button id="closeLeadHistoryBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
            <i data-lucide="x" class="w-4 h-4"></i>
          </button>
        </div>
        <div id="leadHistoryList" class="space-y-2.5 text-xs"></div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Toast Container -->
  <div id="toast" class="hidden fixed bottom-5 right-5 z-50 px-4 py-3 rounded-xl bg-slate-900 text-white text-xs sm:text-sm font-medium shadow-lg flex items-center gap-2 transition-all"></div>

  <script>
    (function () {
      const API_URL = 'api.php';
      const CURRENT_USER = {
        id: <?= $currentUserId ?>,
        name: <?= json_encode($currentUserName) ?>,
        role: <?= json_encode($currentUserRole) ?>,
        isSuperAdmin: <?= $isSuperAdmin ? 'true' : 'false' ?>
      };

      function getLocalDateStr(offsetDays = 0) {
        const d = new Date();
        d.setDate(d.getDate() + offsetDays);
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
      }

      const TODAY = getLocalDateStr(0);
      const YESTERDAY = getLocalDateStr(-1);
      const TOMORROW = getLocalDateStr(1);

      const MAIN_CATEGORIES = [
        { id: 'call_again', label: 'Call Again (3d)', shortDesc: '3 Days After call', autoDays: 3, icon: 'phone-forwarded', badgeClass: 'bg-amber-50 text-amber-700 border-amber-200', activeClass: 'bg-amber-50 border-amber-500 ring-2 ring-amber-500/20 text-amber-900', dotClass: 'bg-amber-500' },
        { id: 'higher_prob_2days', label: 'Higher Prob. (2d)', shortDesc: '2 Days After call', autoDays: 2, icon: 'trending-up', badgeClass: 'bg-sky-50 text-sky-700 border-sky-200', activeClass: 'bg-sky-50 border-sky-500 ring-2 ring-sky-500/20 text-sky-900', dotClass: 'bg-sky-500' },
        { id: '95_sure', label: '95% Sure (2d)', shortDesc: '2 Days After call', autoDays: 2, icon: 'check-circle-2', badgeClass: 'bg-emerald-50 text-emerald-700 border-emerald-200', activeClass: 'bg-emerald-50 border-emerald-500 ring-2 ring-emerald-500/20 text-emerald-900', dotClass: 'bg-emerald-500' },
        { id: 'software_making', label: 'Software Making', shortDesc: 'School Info Required', autoDays: null, icon: 'code-2', badgeClass: 'bg-indigo-50 text-indigo-700 border-indigo-200', activeClass: 'bg-indigo-50 border-indigo-500 ring-2 ring-indigo-500/20 text-indigo-900', dotClass: 'bg-indigo-500' },
        { id: 'software_training_per_day', label: 'Software Training Per Day', shortDesc: 'Date-wise training calls', autoDays: 0, icon: 'calendar-check', badgeClass: 'bg-rose-50 text-rose-700 border-rose-200', activeClass: 'bg-rose-50 border-rose-500 ring-2 ring-rose-500/20 text-rose-900', dotClass: 'bg-rose-500' },
        { id: 'install_charge', label: 'Install Charge', shortDesc: 'Setup & billing', autoDays: null, icon: 'banknote', badgeClass: 'bg-violet-50 text-violet-700 border-violet-200', activeClass: 'bg-violet-50 border-violet-500 ring-2 ring-violet-500/20 text-violet-900', dotClass: 'bg-violet-500' },
        { id: 'paid', label: 'Paid (2d)', shortDesc: '2 Days After call', autoDays: 2, icon: 'badge-check', badgeClass: 'bg-teal-50 text-teal-700 border-teal-200', activeClass: 'bg-teal-50 border-teal-500 ring-2 ring-teal-500/20 text-teal-900', dotClass: 'bg-teal-500' }
      ];

      const EXTRA_CATEGORIES = [
        { id: 'nibe_na', label: 'Nibe Na', shortDesc: 'Not interested / Closed', autoDays: null, icon: 'user-x', badgeClass: 'bg-slate-100 text-slate-600 border-slate-300', activeClass: 'bg-slate-100 border-slate-500 text-slate-900', dotClass: 'bg-slate-500' }
      ];

      const COLOR_THEMES = {
        indigo: { badge: 'bg-indigo-50 text-indigo-700 border-indigo-200', active: 'bg-indigo-50 border-indigo-500 ring-2 ring-indigo-500/20 text-indigo-900', dot: 'bg-indigo-500' },
        sky: { badge: 'bg-sky-50 text-sky-700 border-sky-200', active: 'bg-sky-50 border-sky-500 ring-2 ring-sky-500/20 text-sky-900', dot: 'bg-sky-500' },
        emerald: { badge: 'bg-emerald-50 text-emerald-700 border-emerald-200', active: 'bg-emerald-50 border-emerald-500 ring-2 ring-emerald-500/20 text-emerald-900', dot: 'bg-emerald-500' },
        amber: { badge: 'bg-amber-50 text-amber-700 border-amber-200', active: 'bg-amber-50 border-amber-500 ring-2 ring-amber-500/20 text-amber-900', dot: 'bg-amber-500' },
        rose: { badge: 'bg-rose-50 text-rose-700 border-rose-200', active: 'bg-rose-50 border-rose-500 ring-2 ring-rose-500/20 text-rose-900', dot: 'bg-rose-500' },
        violet: { badge: 'bg-violet-50 text-violet-700 border-violet-200', active: 'bg-violet-50 border-violet-500 ring-2 ring-violet-500/20 text-violet-900', dot: 'bg-violet-500' },
        teal: { badge: 'bg-teal-50 text-teal-700 border-teal-200', active: 'bg-teal-50 border-teal-500 ring-2 ring-teal-500/20 text-teal-900', dot: 'bg-teal-500' }
      };

      let CUSTOM_CATEGORIES = [];

      function buildCustomCatObj(raw) {
        const theme = COLOR_THEMES[raw.color] || COLOR_THEMES.indigo;
        return {
          id: raw.id,
          label: raw.label,
          shortDesc: raw.shortDesc || (raw.autoDays !== null ? `${raw.autoDays}d follow-up` : 'Custom stage'),
          autoDays: raw.autoDays !== undefined ? raw.autoDays : null,
          icon: raw.icon || 'folder-kanban',
          badgeClass: theme.badge,
          activeClass: theme.active,
          dotClass: theme.dot
        };
      }

      function getNavbarCategories() { return [...MAIN_CATEGORIES, ...CUSTOM_CATEGORIES]; }
      function getAllCategories() { return [...MAIN_CATEGORIES, ...CUSTOM_CATEGORIES, ...EXTRA_CATEGORIES]; }

      const BD_DISTRICTS = [
        'Bagerhat','Bandarban','Barguna','Barishal','Bhola','Bogura','Brahmanbaria','Chandpur',
        'Chapainawabganj','Chattogram','Chuadanga','Cox\'s Bazar','Cumilla','Dhaka','Dinajpur',
        'Faridpur','Feni','Gaibandha','Gazipur','Gopalganj','Habiganj','Jamalpur','Jashore',
        'Jhalokati','Jhenaidah','Joypurhat','Khagrachhari','Khulna','Kishoreganj','Kurigram',
        'Kushtia','Lakshmipur','Lalmonirhat','Madaripur','Magura','Manikganj','Meherpur',
        'Moulvibazar','Munshiganj','Mymensingh','Naogaon','Narail','Narayanganj','Narsingdi',
        'Natore','Netrokona','Nilphamari','Noakhali','Pabna','Panchagarh','Patuakhali',
        'Pirojpur','Rajbari','Rajshahi','Rangamati','Rangpur','Satkhira','Shariatpur',
        'Sherpur','Sirajganj','Sunamganj','Sylhet','Tangail','Thakurgaon'
      ];

      let state = {
        leads: [],
        superAdmin: null,
        activeCategory: 'call_again',
        viewAll: false,
        perDayDate: TODAY,
        search: '',
        stageSearch: '',
        districtFilter: '',
        softwareFilter: '',
        statusFilter: '',
        modalLogoDataUrl: '',
        stageChangeTargetId: null,
        stageChangeNewCat: null,
        stageLogoDataUrl: '',
        bookTargetId: null
      };

      async function apiCall(payload = null) {
        const opts = payload
          ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) }
          : { method: 'GET' };
        const res = await fetch(API_URL, opts);
        if (res.status === 401) {
          window.location.href = 'login.php';
          return null;
        }
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || 'Server error');
        }
        return data;
      }

      async function bootFromServer() {
        try {
          const data = await apiCall();
          if (!data) return;
          CUSTOM_CATEGORIES = (data.customStages || []).map(buildCustomCatObj);
          state.leads = data.leads || [];
          state.superAdmin = data.superAdmin || null;
          initDatalistsAndSelects();
          renderAll();
        } catch (err) {
          showToast('Error: ' + err.message);
        }
      }

      function showToast(message) {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.classList.remove('hidden');
        clearTimeout(toast._timer);
        toast._timer = setTimeout(() => toast.classList.add('hidden'), 2800);
      }

      function formatCurrency(val) {
        return '৳' + (Number(val) || 0).toLocaleString('en-US');
      }

      function formatDisplayDate(dateStr) {
        if (!dateStr) return 'No date';
        if (dateStr === TODAY) return 'Today (' + dateStr + ')';
        if (dateStr === TOMORROW) return 'Tomorrow (' + dateStr + ')';
        if (dateStr === YESTERDAY) return 'Yesterday (' + dateStr + ')';
        return dateStr;
      }

      function escapeHtml(str) {
        return String(str || '')
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
      }

      function getCategoryMeta(id) {
        return getAllCategories().find(c => c.id === id) || MAIN_CATEGORIES[0];
      }

      function initDatalistsAndSelects() {
        document.getElementById('bdDistricts').innerHTML = BD_DISTRICTS.map(d => `<option value="${escapeHtml(d)}"></option>`).join('');
        document.getElementById('categoryInput').innerHTML = getAllCategories().map(c => `<option value="${c.id}">${escapeHtml(c.label)}</option>`).join('');
      }

      function updateFilterDropdowns() {
        const districts = [...new Set(state.leads.map(l => l.district).filter(Boolean))].sort();
        const softwares = [...new Set(state.leads.map(l => l.softwareId).filter(Boolean))].sort();

        const dFilter = document.getElementById('districtFilter');
        const curD = state.districtFilter;
        dFilter.innerHTML = '<option value="">All Districts</option>' +
          districts.map(d => `<option value="${escapeHtml(d)}" ${d === curD ? 'selected' : ''}>${escapeHtml(d)}</option>`).join('');

        const sFilter = document.getElementById('softwareFilter');
        const curS = state.softwareFilter;
        sFilter.innerHTML = '<option value="">All Software IDs</option>' +
          softwares.map(s => `<option value="${escapeHtml(s)}" ${s === curS ? 'selected' : ''}>${escapeHtml(s)}</option>`).join('');
      }

      function isBookedByMe(lead) {
        if (lead.bookedByUserId && Number(lead.bookedByUserId) === CURRENT_USER.id) return true;
        return Boolean(lead.bookedBy) && lead.bookedBy.trim().toLowerCase() === CURRENT_USER.name.trim().toLowerCase();
      }

      function renderSuperAdminOverview() {
        if (!CURRENT_USER.isSuperAdmin || !state.superAdmin) return;
        const tbody = document.getElementById('superUsersTableBody');
        if (!tbody) return;

        tbody.innerHTML = (state.superAdmin.users || []).map(u => `
          <tr class="hover:bg-slate-50">
            <td class="py-2.5 px-3 font-semibold text-slate-900">
              ${escapeHtml(u.name)}
              <div class="text-[11px] font-normal text-slate-400">${escapeHtml(u.email)}</div>
            </td>
            <td class="py-2.5 px-3">
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase ${u.role === 'super_admin' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700'}">
                ${escapeHtml(u.role === 'super_admin' ? 'Super Admin' : 'General Admin')}
              </span>
            </td>
            <td class="py-2.5 px-3 font-bold text-teal-700">${u.paidSchoolsCount}</td>
            <td class="py-2.5 px-3 font-bold text-slate-900">${formatCurrency(u.paidAmountTotal)}</td>
            <td class="py-2.5 px-3 font-bold text-rose-600">${u.nibeNaCount}</td>
            <td class="py-2.5 px-3 font-semibold text-amber-800">${u.activeBookedCount} / ${u.totalBookedCount}</td>
            <td class="py-2.5 px-3 font-semibold text-indigo-700">${u.stageMovesCount}</td>
          </tr>
        `).join('');

        // Also update current user's profile counters
        const me = (state.superAdmin.users || []).find(u => Number(u.id) === CURRENT_USER.id);
        if (me) {
          document.getElementById('profileTotalBooked').textContent = me.totalBookedCount;
          document.getElementById('profileActiveBooked').textContent = me.activeBookedCount;
        }
      }

      function renderProfileBookingStats() {
        if (CURRENT_USER.isSuperAdmin && state.superAdmin) return;
        const myActive = state.leads.filter(l => isBookedByMe(l)).length;
        document.getElementById('profileTotalBooked').textContent = myActive;
        document.getElementById('profileActiveBooked').textContent = myActive;
      }

      function renderEmergencyBanner() {
        const banner = document.getElementById('emergencyBanner');
        const pendingLeads = state.leads.filter(
          l => l.isEmergency && l.callStatus === 'pending' && l.category !== 'nibe_na'
        );

        if (pendingLeads.length === 0) {
          banner.classList.add('hidden');
          return;
        }

        const urgentDatesMap = {};
        pendingLeads.forEach(l => {
          const d = l.callDate || TODAY;
          urgentDatesMap[d] = (urgentDatesMap[d] || 0) + 1;
        });

        const urgentDates = Object.keys(urgentDatesMap).sort();
        banner.classList.remove('hidden');

        banner.innerHTML = `
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shrink-0 animate-pulse">
                <i data-lucide="siren" class="w-5 h-5 text-white"></i>
              </div>
              <div>
                <div class="flex items-center gap-2">
                  <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider bg-white text-rose-700 rounded-md">Emergency Call Alert</span>
                  <h3 class="text-sm sm:text-base font-bold">${pendingLeads.length} jonke call deya baki ache!</h3>
                </div>
                <p class="text-xs text-rose-100 mt-1">Nicher date-gulote click kore Software Training Per Day Call-e baki call dekhun:</p>
              </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              ${urgentDates.map(d => {
                const isOverdue = d < TODAY;
                const label = d === TODAY ? 'Today' : (d === YESTERDAY ? 'Yesterday' : d);
                return `
                  <button type="button" data-jump-date="${escapeHtml(d)}" class="emergency-date-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white text-rose-700 hover:bg-rose-50 text-xs font-bold shadow-sm transition">
                    <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                    <span>${escapeHtml(label)}: ${urgentDatesMap[d]} baki${isOverdue ? ' (Overdue!)' : ''}</span>
                  </button>
                `;
              }).join('')}
            </div>
          </div>
        `;

        banner.querySelectorAll('.emergency-date-btn').forEach(btn => {
          btn.addEventListener('click', () => {
            state.viewAll = false;
            state.activeCategory = 'software_training_per_day';
            state.perDayDate = btn.getAttribute('data-jump-date');
            renderAll();
          });
        });
      }

      function renderKPIs() {
        const activeLeads = state.leads.filter(l => l.category !== 'nibe_na');
        const emergencyPending = activeLeads.filter(l => l.isEmergency && l.callStatus === 'pending').length;
        const bookedCount = activeLeads.filter(l => Boolean(l.bookedBy)).length;
        const paidLeads = state.leads.filter(l => l.category === 'paid');
        const paidTotal = paidLeads.reduce(
          (sum, l) => sum + (Number(l.installationCharge) || 0) + (Number(l.monthlyCharge) || 0),
          0
        );

        const cards = [
          { label: 'Active Page Leads', value: activeLeads.length, sub: 'Excluding Nibe Na', icon: 'users', iconBg: 'bg-indigo-50 text-indigo-600' },
          { label: 'Emergency Pending', value: emergencyPending, sub: emergencyPending > 0 ? 'Emergency tag active' : 'No emergency pending', icon: 'siren', iconBg: emergencyPending > 0 ? 'bg-rose-100 text-rose-600' : 'bg-emerald-50 text-emerald-600' },
          { label: 'Booked for Call', value: bookedCount, sub: 'Locked by team members', icon: 'lock', iconBg: 'bg-amber-50 text-amber-600' },
          { label: 'Paid Revenue', value: formatCurrency(paidTotal), sub: `${paidLeads.length} paid customers`, icon: 'wallet', iconBg: 'bg-teal-50 text-teal-600' }
        ];

        document.getElementById('kpiSection').innerHTML = cards.map(c => `
          <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-start justify-between gap-3">
            <div class="min-w-0">
              <p class="text-xs font-medium text-slate-500 truncate">${escapeHtml(c.label)}</p>
              <p class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">${escapeHtml(c.value)}</p>
              <p class="text-[11px] text-slate-400 mt-0.5 truncate">${escapeHtml(c.sub)}</p>
            </div>
            <div class="w-10 h-10 rounded-xl ${c.iconBg} flex items-center justify-center shrink-0">
              <i data-lucide="${c.icon}" class="w-5 h-5"></i>
            </div>
          </div>
        `).join('');
      }

      function renderCategoryTabs() {
        const viewAllBtn = document.getElementById('viewAllBtn');
        viewAllBtn.className = state.viewAll
          ? 'text-xs font-semibold px-3 py-2 rounded-lg border border-indigo-600 bg-indigo-600 text-white transition whitespace-nowrap'
          : 'text-xs font-medium px-2.5 py-2 rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100 transition whitespace-nowrap';

        const nibeNaCount = state.leads.filter(l => l.category === 'nibe_na').length;
        document.getElementById('nibeNaBadge').textContent = nibeNaCount;
        const viewNibeNaBtn = document.getElementById('viewNibeNaBtn');
        const isNibeNaActive = !state.viewAll && state.activeCategory === 'nibe_na';
        viewNibeNaBtn.className = isNibeNaActive
          ? 'inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-2 rounded-lg border border-slate-700 bg-slate-800 text-white transition whitespace-nowrap'
          : 'inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-2 rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100 transition whitespace-nowrap';

        const container = document.getElementById('categoryTabs');
        container.innerHTML = getNavbarCategories().map(cat => {
          const isActive = !state.viewAll && state.activeCategory === cat.id;
          let count = 0;
          let pendingBadge = '';

          if (cat.id === 'software_training_per_day') {
            const datePendingAll = state.leads.filter(
              l => l.callDate === state.perDayDate && l.callStatus === 'pending' && l.category !== 'nibe_na'
            ).length;
            count = state.leads.filter(l => l.category === 'software_training_per_day').length;
            if (datePendingAll > 0) {
              pendingBadge = `<span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-rose-600 text-white">${datePendingAll} baki</span>`;
            }
          } else {
            count = state.leads.filter(l => l.category === cat.id).length;
          }

          return `
            <button type="button" data-cat-id="${cat.id}" class="cat-tab-btn inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border text-xs font-semibold whitespace-nowrap transition-all shrink-0 ${isActive ? cat.activeClass : 'bg-slate-50/70 border-transparent hover:border-slate-200 hover:bg-slate-100 text-slate-700'}">
              <i data-lucide="${cat.icon}" class="w-3.5 h-3.5 shrink-0"></i>
              <span>${escapeHtml(cat.label)}</span>
              ${pendingBadge || `<span class="px-1.5 py-0.5 text-[11px] font-bold rounded-full ${isActive ? 'bg-white/80 text-slate-900' : 'bg-white text-slate-600 border border-slate-200'}">${count}</span>`}
            </button>
          `;
        }).join('');

        container.querySelectorAll('.cat-tab-btn').forEach(btn => {
          btn.addEventListener('click', () => {
            state.viewAll = false;
            state.activeCategory = btn.getAttribute('data-cat-id');
            renderAll();
          });
        });
      }

      function renderPerDayCallPanel() {
        const panel = document.getElementById('perDayCallPanel');
        if (state.viewAll || state.activeCategory !== 'software_training_per_day') {
          panel.classList.add('hidden');
          return;
        }
        panel.classList.remove('hidden');

        const pendingOnDate = state.leads.filter(l => l.callDate === state.perDayDate && l.callStatus === 'pending' && l.category !== 'nibe_na');
        const doneOnDate = state.leads.filter(l => l.callDate === state.perDayDate && l.callStatus === 'called' && l.category !== 'nibe_na');
        const hasPending = pendingOnDate.length > 0;

        panel.className = hasPending
          ? 'rounded-2xl border-2 border-rose-400 bg-rose-50/80 p-4 transition-all'
          : 'rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 transition-all';

        panel.innerHTML = `
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 ${hasPending ? 'bg-rose-600 text-white' : 'bg-emerald-100 text-emerald-600'}">
                <i data-lucide="${hasPending ? 'phone-missed' : 'check-check'}" class="w-5 h-5"></i>
              </div>
              <div>
                <h4 class="text-sm font-bold ${hasPending ? 'text-rose-950' : 'text-emerald-900'}">
                  ${hasPending
                    ? `${formatDisplayDate(state.perDayDate)}: ${pendingOnDate.length} jonke call deya baki ache!`
                    : `${formatDisplayDate(state.perDayDate)}: Ei tarikh-e kono call baki nei!`}
                </h4>
                <p class="text-xs ${hasPending ? 'text-rose-700' : 'text-emerald-700'} mt-1">
                  Pending: <strong>${pendingOnDate.length}</strong> &bull; Called / Done: <strong>${doneOnDate.length}</strong>
                </p>
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
              <div class="flex items-center gap-1.5 bg-white border border-slate-200 rounded-xl px-2.5 py-1.5 shadow-sm">
                <i data-lucide="calendar" class="w-4 h-4 text-slate-500"></i>
                <input id="perDayDateInput" type="date" value="${escapeHtml(state.perDayDate)}" class="text-xs sm:text-sm font-medium text-slate-800 focus:outline-none bg-transparent" />
              </div>
              <button type="button" data-quick-date="${YESTERDAY}" class="quick-date-btn px-2.5 py-1.5 rounded-lg text-xs font-medium border ${state.perDayDate === YESTERDAY ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'}">Yesterday</button>
              <button type="button" data-quick-date="${TODAY}" class="quick-date-btn px-2.5 py-1.5 rounded-lg text-xs font-medium border ${state.perDayDate === TODAY ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'}">Today</button>
              <button type="button" data-quick-date="${TOMORROW}" class="quick-date-btn px-2.5 py-1.5 rounded-lg text-xs font-medium border ${state.perDayDate === TOMORROW ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'}">Tomorrow</button>
            </div>
          </div>
        `;

        document.getElementById('perDayDateInput').addEventListener('change', (e) => {
          if (e.target.value) { state.perDayDate = e.target.value; renderAll(); }
        });
        panel.querySelectorAll('.quick-date-btn').forEach(btn => {
          btn.addEventListener('click', () => { state.perDayDate = btn.getAttribute('data-quick-date'); renderAll(); });
        });
      }

      function getFilteredLeads() {
        const list = state.leads.filter(lead => {
          if (state.viewAll) {
            if (lead.category === 'nibe_na') return false;
          } else if (state.activeCategory === 'software_training_per_day') {
            if (lead.category === 'nibe_na') return false;
            if (lead.callDate !== state.perDayDate) return false;
          } else {
            if (lead.category !== state.activeCategory) return false;
          }

          if (state.districtFilter && lead.district !== state.districtFilter) return false;
          if (state.softwareFilter && lead.softwareId !== state.softwareFilter) return false;
          if (state.statusFilter === 'booked') {
            if (!lead.bookedBy) return false;
          } else if (state.statusFilter && lead.callStatus !== state.statusFilter) {
            return false;
          }

          const combinedQuery = `${state.search} ${state.stageSearch}`.trim().toLowerCase();
          if (combinedQuery) {
            const terms = combinedQuery.split(/\s+/).filter(Boolean);
            const si = lead.schoolInfo || {};
            const hay = [
              lead.mobile, lead.district, lead.softwareId, lead.notes,
              lead.bookedBy, lead.lastUpdatedBy, lead.createdByName,
              si.schoolName, si.schoolAddress, si.email, si.userName
            ].join(' ').toLowerCase();
            if (!terms.every(t => hay.includes(t))) return false;
          }
          return true;
        });

        return list.sort((a, b) => {
          if (a.callStatus === b.callStatus) return 0;
          return a.callStatus === 'pending' ? -1 : 1;
        });
      }

      function syncClearFiltersBtn() {
        const hasFilter = Boolean(state.search.trim() || state.stageSearch.trim() || state.districtFilter || state.softwareFilter || state.statusFilter);
        document.getElementById('clearFiltersBtn').classList.toggle('hidden', !hasFilter);
      }

      function renderBookingCell(lead) {
        if (!lead.bookedBy) {
          return `
            <button type="button" data-book-id="${lead.id}" class="book-btn inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:border-amber-300 hover:text-amber-800 text-xs font-semibold text-slate-600 transition">
              <i data-lucide="phone-outgoing" class="w-3.5 h-3.5"></i>
              <span>Book Call</span>
            </button>
          `;
        }
        const mine = isBookedByMe(lead);
        return `
          <div class="inline-flex flex-col gap-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg ${mine ? 'bg-emerald-100 text-emerald-900 border border-emerald-300' : 'bg-amber-100 text-amber-900 border border-amber-300'} text-xs font-bold">
              <i data-lucide="lock" class="w-3.5 h-3.5 ${mine ? 'text-emerald-700' : 'text-amber-700'}"></i>
              ${mine ? 'You Booked' : `Booked: ${escapeHtml(lead.bookedBy)}`}
            </span>
            <button type="button" data-unbook-id="${lead.id}" class="unbook-btn text-[11px] font-medium text-slate-500 hover:text-rose-600 text-left underline">
              Release lock
            </button>
          </div>
        `;
      }

      function renderLeadsList() {
        syncClearFiltersBtn();
        const filtered = getFilteredLeads();
        const activeCat = getCategoryMeta(state.activeCategory);

        let titleText = activeCat.label;
        if (state.viewAll) titleText = 'All Active Customer Leads';
        else if (state.activeCategory === 'software_training_per_day') titleText = `Software Training Per Day — ${formatDisplayDate(state.perDayDate)}`;

        document.getElementById('activeStageTitle').textContent = titleText;
        document.getElementById('activeStageDot').className = `w-2.5 h-2.5 rounded-full ${state.viewAll ? 'bg-indigo-600' : activeCat.dotClass}`;
        document.getElementById('activeStageCount').textContent = filtered.length;

        const tbody = document.getElementById('leadsTableBody');
        const mobileList = document.getElementById('leadsMobileList');
        const emptyState = document.getElementById('emptyState');

        if (filtered.length === 0) {
          tbody.innerHTML = '';
          mobileList.innerHTML = '';
          emptyState.classList.remove('hidden');
          return;
        }
        emptyState.classList.add('hidden');

        tbody.innerHTML = filtered.map(lead => {
          const catObj = getCategoryMeta(lead.category);
          const isPending = lead.callStatus === 'pending';
          const isUrgent = Boolean(lead.isEmergency);
          const waPhone = '88' + String(lead.mobile || '').replace(/\D/g, '').replace(/^88/, '');
          const calls = lead.callCount || 0;
          const si = lead.schoolInfo;

          const schoolBlock = si ? `
            <div class="mt-2 p-2 rounded-xl bg-indigo-50/70 border border-indigo-100 flex items-start gap-2">
              ${si.logoDataUrl ? `<img src="${escapeHtml(si.logoDataUrl)}" alt="Logo" class="w-8 h-8 rounded-lg object-cover border border-indigo-200 shrink-0" />` : `<div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0"><i data-lucide="graduation-cap" class="w-4 h-4"></i></div>`}
              <div class="text-[11px] leading-tight min-w-0">
                <div class="font-bold text-indigo-950 truncate">${escapeHtml(si.schoolName)}</div>
                <div class="text-indigo-700 truncate">${escapeHtml(si.schoolAddress)}</div>
                <div class="text-slate-600 truncate">${escapeHtml(si.email)} &bull; User: <strong>${escapeHtml(si.userName)}</strong></div>
              </div>
            </div>
          ` : '';

          return `
            <tr class="${isUrgent ? 'bg-rose-50/40 hover:bg-rose-50/70' : 'hover:bg-slate-50/80'} transition-colors">
              <td class="py-3.5 px-5 align-top max-w-[260px]">
                <div class="flex flex-wrap items-center gap-1.5">
                  <a href="tel:${escapeHtml(lead.mobile)}" class="text-sm font-bold text-indigo-600 hover:underline">${escapeHtml(lead.mobile)}</a>
                  <button type="button" data-copy="${escapeHtml(lead.mobile)}" class="copy-btn p-1 rounded hover:bg-slate-200 text-slate-400 hover:text-slate-700" title="Copy phone">
                    <i data-lucide="copy" class="w-3 h-3"></i>
                  </button>
                  <a href="https://wa.me/${escapeHtml(waPhone)}" target="_blank" rel="noopener noreferrer" class="p-1 rounded hover:bg-emerald-100 text-emerald-600" title="WhatsApp">
                    <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                  </a>
                  <button type="button" data-toggle-emergency="${lead.id}" class="emergency-toggle-btn px-1.5 py-0.5 text-[10px] font-extrabold uppercase rounded transition ${isUrgent ? 'bg-rose-600 text-white hover:bg-rose-700' : 'bg-slate-100 text-slate-400 hover:bg-rose-50 hover:text-rose-600'}">
                    ${isUrgent ? 'Emergency &times;' : '+ Emergency'}
                  </button>
                </div>
                <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-400">
                  <span>Calls: <strong class="text-slate-600">${calls}</strong></span>
                  ${lead.createdByName ? `<span>&bull; Added by: <strong class="text-slate-600">${escapeHtml(lead.createdByName)}</strong></span>` : ''}
                </div>
                ${schoolBlock}
              </td>

              <td class="py-3.5 px-4 align-top">
                <div class="space-y-1.5">
                  ${lead.district ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                    <i data-lucide="map-pin" class="w-3 h-3 text-slate-400"></i>
                    ${escapeHtml(lead.district)}
                  </span>` : '<span class="text-xs text-slate-400">—</span>'}
                  <div>
                    ${lead.softwareId ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-semibold font-mono">
                      ${escapeHtml(lead.softwareId)}
                    </span>` : '<span class="text-xs text-slate-400">—</span>'}
                  </div>
                </div>
              </td>

              <td class="py-3.5 px-4 align-top">${renderBookingCell(lead)}</td>

              <td class="py-3.5 px-4 align-top">
                <select data-move-id="${lead.id}" class="stage-move-select text-xs font-medium px-2.5 py-1.5 rounded-lg border ${catObj.badgeClass} focus:outline-none focus:ring-2 focus:ring-indigo-500 cursor-pointer">
                  ${getAllCategories().map(c => `<option value="${c.id}" ${c.id === lead.category ? 'selected' : ''}>${escapeHtml(c.label)}</option>`).join('')}
                </select>
                ${lead.lastUpdatedBy ? `<div class="text-[11px] text-slate-400 mt-1">By: <strong class="text-slate-600">${escapeHtml(lead.lastUpdatedBy)}</strong></div>` : ''}
              </td>

              <td class="py-3.5 px-4 align-top">
                <div class="flex flex-wrap items-center gap-1.5">
                  <span class="text-xs font-medium ${isUrgent ? 'text-rose-700 font-bold' : 'text-slate-700'}">${escapeHtml(formatDisplayDate(lead.callDate))}</span>
                  ${isPending && lead.callDate && lead.callDate < TODAY && lead.category !== 'nibe_na' ? '<span class="px-1.5 py-0.5 text-[10px] font-extrabold uppercase bg-amber-500 text-white rounded">Time Over!</span>' : ''}
                  ${isPending && lead.callDate === TODAY && lead.category !== 'nibe_na' ? '<span class="px-1.5 py-0.5 text-[10px] font-bold uppercase bg-amber-100 text-amber-800 rounded">Due Today</span>' : ''}
                </div>
                <div class="mt-1.5">
                  <button type="button" data-toggle-status="${lead.id}" class="status-toggle-btn inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold border transition ${isPending ? 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100'}">
                    <i data-lucide="${isPending ? 'clock' : 'check'}" class="w-3 h-3"></i>
                    ${isPending ? 'Call Baki' : 'Called Done'}
                  </button>
                </div>
              </td>

              <td class="py-3.5 px-4 align-top max-w-[210px]">
                <div class="text-xs font-bold text-slate-900">Install: ${formatCurrency(lead.installationCharge)}</div>
                <div class="text-xs font-semibold text-indigo-700">Monthly: ${formatCurrency(lead.monthlyCharge)}</div>
                <p class="text-xs text-slate-500 line-clamp-2 mt-1">${escapeHtml(lead.notes || '—')}</p>
              </td>

              <td class="py-3.5 px-5 align-top text-right whitespace-nowrap">
                <div class="inline-flex items-center justify-end gap-1">
                  <button type="button" data-edit-id="${lead.id}" class="edit-btn p-2 rounded-lg text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition" title="Edit">
                    <i data-lucide="pencil" class="w-4 h-4"></i>
                  </button>
                  <?php if ($isSuperAdmin): ?>
                    <button type="button" data-history-id="${lead.id}" class="history-dot-btn p-2 rounded-lg text-slate-500 hover:text-amber-700 hover:bg-amber-50 transition" title="View Full History">
                      <i data-lucide="more-vertical" class="w-4 h-4"></i>
                    </button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          `;
        }).join('');

        mobileList.innerHTML = filtered.map(lead => {
          const catObj = getCategoryMeta(lead.category);
          const isPending = lead.callStatus === 'pending';
          const isUrgent = Boolean(lead.isEmergency);
          const waPhone = '88' + String(lead.mobile || '').replace(/\D/g, '').replace(/^88/, '');
          const si = lead.schoolInfo;

          return `
            <div class="p-4 space-y-3 ${isUrgent ? 'bg-rose-50/50' : ''}">
              <div class="flex items-start justify-between gap-2">
                <div>
                  <div class="flex flex-wrap items-center gap-1.5">
                    <a href="tel:${escapeHtml(lead.mobile)}" class="text-sm font-bold text-indigo-600">${escapeHtml(lead.mobile)}</a>
                    <button type="button" data-copy="${escapeHtml(lead.mobile)}" class="copy-btn text-slate-400 hover:text-slate-700">
                      <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    </button>
                    <a href="https://wa.me/${escapeHtml(waPhone)}" target="_blank" rel="noopener noreferrer" class="text-emerald-600">
                      <i data-lucide="message-circle" class="w-4 h-4"></i>
                    </a>
                    <button type="button" data-toggle-emergency="${lead.id}" class="emergency-toggle-btn px-1.5 py-0.5 text-[10px] font-extrabold uppercase rounded transition ${isUrgent ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-400'}">
                      ${isUrgent ? 'Emergency &times;' : '+ Emergency'}
                    </button>
                  </div>
                </div>
                <button type="button" data-toggle-status="${lead.id}" class="status-toggle-btn inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold border ${isPending ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'}">
                  <i data-lucide="${isPending ? 'clock' : 'check'}" class="w-3 h-3"></i>
                  ${isPending ? 'Call Baki' : 'Called'}
                </button>
              </div>

              ${si ? `
                <div class="p-2.5 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center gap-2.5">
                  ${si.logoDataUrl ? `<img src="${escapeHtml(si.logoDataUrl)}" alt="Logo" class="w-9 h-9 rounded-lg object-cover shrink-0" />` : ''}
                  <div class="text-xs min-w-0">
                    <div class="font-bold text-indigo-950 truncate">${escapeHtml(si.schoolName)}</div>
                    <div class="text-indigo-700 truncate">${escapeHtml(si.schoolAddress)} &bull; ${escapeHtml(si.email)}</div>
                    <div class="text-slate-600">User: <strong>${escapeHtml(si.userName)}</strong></div>
                  </div>
                </div>
              ` : ''}

              <div class="flex flex-wrap items-center gap-2 text-xs">
                ${lead.district ? `<span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-medium">${escapeHtml(lead.district)}</span>` : ''}
                ${lead.softwareId ? `<span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 font-semibold font-mono">${escapeHtml(lead.softwareId)}</span>` : ''}
                <span class="px-2 py-0.5 rounded-md bg-teal-50 text-teal-700 font-semibold">Install: ${formatCurrency(lead.installationCharge)}</span>
                <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 font-semibold">Monthly: ${formatCurrency(lead.monthlyCharge)}</span>
                <span class="text-slate-500">${escapeHtml(formatDisplayDate(lead.callDate))}</span>
              </div>

              ${lead.notes ? `<p class="text-xs text-slate-600 bg-white border border-slate-100 rounded-lg p-2.5">${escapeHtml(lead.notes)}</p>` : ''}

              <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                <select data-move-id="${lead.id}" class="stage-move-select text-xs font-medium px-2.5 py-1.5 rounded-lg border ${catObj.badgeClass}">
                  ${getAllCategories().map(c => `<option value="${c.id}" ${c.id === lead.category ? 'selected' : ''}>${escapeHtml(c.label)}</option>`).join('')}
                </select>
                <div class="flex items-center gap-2">
                  ${renderBookingCell(lead)}
                  <button type="button" data-edit-id="${lead.id}" class="edit-btn px-2.5 py-1.5 rounded-lg text-xs font-medium text-indigo-600 bg-indigo-50">Edit</button>
                  <?php if ($isSuperAdmin): ?>
                    <button type="button" data-history-id="${lead.id}" class="history-dot-btn px-2 py-1.5 rounded-lg text-xs font-semibold text-amber-800 bg-amber-50">⋮</button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          `;
        }).join('');

        // Bind events
        document.querySelectorAll('.stage-move-select').forEach(sel => {
          sel.addEventListener('change', (e) => {
            const id = sel.getAttribute('data-move-id');
            const newCat = e.target.value;
            const item = state.leads.find(l => l.id === id);
            if (!item || item.category === newCat) return;
            sel.value = item.category;
            openStageChangeModal(id, newCat);
          });
        });

        document.querySelectorAll('.book-btn').forEach(btn => {
          btn.addEventListener('click', () => openBookCallModal(btn.getAttribute('data-book-id')));
        });

        document.querySelectorAll('.unbook-btn').forEach(btn => {
          btn.addEventListener('click', async () => {
            const id = btn.getAttribute('data-unbook-id');
            const data = await apiCall({ action: 'book_call', id, release: true });
            if (data) {
              state.leads = data.leads;
              if (data.superAdmin) state.superAdmin = data.superAdmin;
              renderAll();
              showToast('Call lock released!');
            }
          });
        });

        document.querySelectorAll('.emergency-toggle-btn').forEach(btn => {
          btn.addEventListener('click', async () => {
            const id = btn.getAttribute('data-toggle-emergency');
            const item = state.leads.find(l => l.id === id);
            if (!item) return;
            const nextVal = !item.isEmergency;
            const data = await apiCall({ action: 'toggle_emergency', id, isEmergency: nextVal });
            if (data) {
              state.leads = data.leads;
              if (data.superAdmin) state.superAdmin = data.superAdmin;
              renderAll();
              showToast(nextVal ? 'Emergency tag ON!' : 'Emergency tag OFF!');
            }
          });
        });

        document.querySelectorAll('.status-toggle-btn').forEach(btn => {
          btn.addEventListener('click', async () => {
            const id = btn.getAttribute('data-toggle-status');
            const item = state.leads.find(l => l.id === id);
            if (!item) return;
            const nextStatus = item.callStatus === 'pending' ? 'called' : 'pending';
            const nextCount = nextStatus === 'called' ? ((item.callCount || 0) + 1) : (item.callCount || 0);
            const data = await apiCall({ action: 'toggle_status', id, callStatus: nextStatus, callCount: nextCount });
            if (data) {
              state.leads = data.leads;
              if (data.superAdmin) state.superAdmin = data.superAdmin;
              renderAll();
              showToast(nextStatus === 'called' ? 'Marked as Called!' : 'Marked as Call Baki');
            }
          });
        });

        document.querySelectorAll('.copy-btn').forEach(btn => {
          btn.addEventListener('click', () => {
            const text = btn.getAttribute('data-copy');
            if (navigator.clipboard && navigator.clipboard.writeText) {
              navigator.clipboard.writeText(text).then(() => showToast(`Copied ${text}`)).catch(() => fallbackCopy(text));
            } else {
              fallbackCopy(text);
            }
          });
        });

        document.querySelectorAll('.edit-btn').forEach(btn => {
          btn.addEventListener('click', () => openLeadModal(btn.getAttribute('data-edit-id')));
        });

        document.querySelectorAll('.history-dot-btn').forEach(btn => {
          btn.addEventListener('click', () => openLeadHistoryModal(btn.getAttribute('data-history-id')));
        });
      }

      function fallbackCopy(text) {
        const ta = document.createElement('textarea');
        ta.value = text;
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); showToast(`Copied ${text}`); } catch (e) { showToast('Copy failed'); }
        document.body.removeChild(ta);
      }

      function renderTimeOverBanner() {
        const banner = document.getElementById('timeOverBanner');
        const overdueLeads = state.leads.filter(
          l => l.callStatus === 'pending' && l.category !== 'nibe_na' && l.callDate && l.callDate <= TODAY
        );

        if (overdueLeads.length === 0) { banner.classList.add('hidden'); return; }
        const pastDue = overdueLeads.filter(l => l.callDate < TODAY);
        const dueToday = overdueLeads.filter(l => l.callDate === TODAY);
        banner.classList.remove('hidden');

        banner.innerHTML = `
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                <i data-lucide="alarm-clock" class="w-5 h-5 text-white"></i>
              </div>
              <div>
                <div class="flex items-center gap-2">
                  <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider bg-white text-amber-700 rounded-md">Time Over / Due Alert</span>
                  <h3 class="text-sm sm:text-base font-bold">${pastDue.length} ta call Time Over hoye geche, ${dueToday.length} ta ajke call dite hobe!</h3>
                </div>
                <p class="text-xs text-amber-50 mt-1">2 din / 3 din / 7 din er call jeno miss na hoy—niche click kore dekhun:</p>
              </div>
            </div>
            <div class="flex flex-wrap items-center gap-1.5">
              ${overdueLeads.slice(0, 5).map(l => {
                const catLabel = getCategoryMeta(l.category).label;
                const isPast = l.callDate < TODAY;
                return `
                  <button type="button" data-jump-cat="${escapeHtml(l.category)}" class="timeover-jump-btn inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white text-amber-900 hover:bg-amber-50 text-xs font-bold shadow-sm transition">
                    <span>${escapeHtml(l.mobile || 'Lead')} (${escapeHtml(catLabel)})</span>
                    <span class="px-1.5 py-0.5 text-[10px] rounded ${isPast ? 'bg-rose-600 text-white' : 'bg-amber-200 text-amber-900'}">${isPast ? 'Time Over!' : 'Due Today'}</span>
                  </button>
                `;
              }).join('')}
            </div>
          </div>
        `;

        banner.querySelectorAll('.timeover-jump-btn').forEach(btn => {
          btn.addEventListener('click', () => {
            state.viewAll = false;
            state.activeCategory = btn.getAttribute('data-jump-cat');
            renderAll();
          });
        });
      }

      function renderAll() {
        updateFilterDropdowns();
        renderEmergencyBanner();
        renderTimeOverBanner();
        renderKPIs();
        renderSuperAdminOverview();
        renderProfileBookingStats();
        renderCategoryTabs();
        renderPerDayCallPanel();
        renderLeadsList();
        if (window.lucide) lucide.createIcons();
      }

      function syncModalSchoolSection(catId) {
        const sec = document.getElementById('modalSchoolSection');
        const isMaking = catId === 'software_making';
        sec.classList.toggle('hidden', !isMaking);
        ['schoolNameInput', 'schoolAddressInput', 'schoolEmailInput', 'schoolMobileInput', 'schoolUserNameInput'].forEach(id => {
          document.getElementById(id).required = isMaking;
        });
      }

      function openLeadModal(editId = null) {
        const modal = document.getElementById('leadModal');
        const title = document.getElementById('modalTitle');
        document.getElementById('leadForm').reset();
        state.modalLogoDataUrl = '';
        document.getElementById('schoolLogoPreview').classList.add('hidden');
        document.getElementById('schoolLogoStatus').classList.add('hidden');

        if (editId) {
          const lead = state.leads.find(l => l.id === editId);
          if (!lead) return;
          title.textContent = 'Edit Lead';
          document.getElementById('leadIdInput').value = lead.id;
          document.getElementById('mobileInput').value = lead.mobile || '';
          document.getElementById('districtInput').value = lead.district || '';
          document.getElementById('softwareIdInput').value = lead.softwareId || '';
          document.getElementById('categoryInput').value = lead.category || 'call_again';
          document.getElementById('installationChargeInput').value = lead.installationCharge ?? 0;
          document.getElementById('monthlyChargeInput').value = lead.monthlyCharge ?? 0;
          document.getElementById('callDateInput').value = lead.callDate || TODAY;
          document.getElementById('callStatusInput').value = lead.callStatus || 'pending';
          document.getElementById('notesInput').value = lead.notes || '';
          document.getElementById('emergencyInput').checked = Boolean(lead.isEmergency);

          if (lead.schoolInfo) {
            state.modalLogoDataUrl = lead.schoolInfo.logoDataUrl || '';
            if (state.modalLogoDataUrl) {
              const prev = document.getElementById('schoolLogoPreview');
              prev.src = state.modalLogoDataUrl;
              prev.classList.remove('hidden');
              const st = document.getElementById('schoolLogoStatus');
              st.textContent = 'Saved logo attached (upload new to replace)';
              st.classList.remove('hidden');
            }
            document.getElementById('schoolNameInput').value = lead.schoolInfo.schoolName || '';
            document.getElementById('schoolAddressInput').value = lead.schoolInfo.schoolAddress || '';
            document.getElementById('schoolEmailInput').value = lead.schoolInfo.email || '';
            document.getElementById('schoolMobileInput').value = lead.schoolInfo.mobile || '';
            document.getElementById('schoolUserNameInput').value = lead.schoolInfo.userName || '';
          }
          syncModalSchoolSection(lead.category);
        } else {
          title.textContent = 'Add New Lead';
          document.getElementById('leadIdInput').value = '';
          const defaultCat = state.viewAll ? 'call_again' : state.activeCategory;
          document.getElementById('categoryInput').value = defaultCat;
          const catMeta = getCategoryMeta(defaultCat);
          const autoOffset = catMeta.autoDays !== null ? catMeta.autoDays : 0;
          document.getElementById('callDateInput').value =
            defaultCat === 'software_training_per_day' ? state.perDayDate : getLocalDateStr(autoOffset);
          document.getElementById('callStatusInput').value = 'pending';
          document.getElementById('emergencyInput').checked = false;
          syncModalSchoolSection(defaultCat);
        }

        modal.classList.remove('hidden');
        document.getElementById('mobileInput').focus();
      }

      function closeLeadModal() { document.getElementById('leadModal').classList.add('hidden'); }

      function openStageChangeModal(leadId, newCat) {
        const lead = state.leads.find(l => l.id === leadId);
        if (!lead) return;
        state.stageChangeTargetId = leadId;
        state.stageChangeNewCat = newCat;
        state.stageLogoDataUrl = lead.schoolInfo?.logoDataUrl || '';

        const oldLabel = getCategoryMeta(lead.category).label;
        const newLabel = getCategoryMeta(newCat).label;
        document.getElementById('stageChangeSummary').innerHTML =
          `<strong>${escapeHtml(lead.mobile || 'Lead')}</strong>: <span class="text-slate-500">${escapeHtml(oldLabel)}</span> &rarr; <strong class="text-indigo-700">${escapeHtml(newLabel)}</strong>`;

        document.getElementById('changerNameInput').value = CURRENT_USER.name;

        const isMaking = newCat === 'software_making';
        const sec = document.getElementById('stageSchoolSection');
        sec.classList.toggle('hidden', !isMaking);
        ['stSchoolNameInput', 'stSchoolAddressInput', 'stSchoolEmailInput', 'stSchoolMobileInput', 'stSchoolUserNameInput'].forEach(id => {
          document.getElementById(id).required = isMaking;
        });

        const prev = document.getElementById('stSchoolLogoPreview');
        const st = document.getElementById('stSchoolLogoStatus');
        if (state.stageLogoDataUrl) {
          prev.src = state.stageLogoDataUrl;
          prev.classList.remove('hidden');
          st.textContent = 'Saved logo attached (upload new to replace)';
          st.classList.remove('hidden');
        } else {
          prev.classList.add('hidden');
          st.classList.add('hidden');
        }

        if (lead.schoolInfo) {
          document.getElementById('stSchoolNameInput').value = lead.schoolInfo.schoolName || '';
          document.getElementById('stSchoolAddressInput').value = lead.schoolInfo.schoolAddress || '';
          document.getElementById('stSchoolEmailInput').value = lead.schoolInfo.email || '';
          document.getElementById('stSchoolMobileInput').value = lead.schoolInfo.mobile || lead.mobile || '';
          document.getElementById('stSchoolUserNameInput').value = lead.schoolInfo.userName || '';
        } else {
          document.getElementById('stSchoolNameInput').value = '';
          document.getElementById('stSchoolAddressInput').value = '';
          document.getElementById('stSchoolEmailInput').value = '';
          document.getElementById('stSchoolMobileInput').value = lead.mobile || '';
          document.getElementById('stSchoolUserNameInput').value = '';
        }

        document.getElementById('stageChangeModal').classList.remove('hidden');
        document.getElementById('changerNameInput').focus();
      }

      function openBookCallModal(leadId) {
        const lead = state.leads.find(l => l.id === leadId);
        if (!lead) return;
        state.bookTargetId = leadId;
        document.getElementById('bookModalInfo').textContent =
          `Phone: ${lead.mobile || '—'} — Book korle apnar list-e "You Booked" dekhabe ar onno user apnar nam dekhbe.`;
        document.getElementById('bookCallModal').classList.remove('hidden');
      }

      async function openLeadHistoryModal(leadId) {
        if (!CURRENT_USER.isSuperAdmin) return;
        try {
          const data = await apiCall({ action: 'get_lead_history', leadId });
          if (!data) return;
          const lead = data.lead || {};
          document.getElementById('leadHistoryTitle').textContent = `History — ${lead.mobile || leadId}`;
          document.getElementById('leadHistorySubtitle').textContent =
            `Added by: ${lead.created_by_name || '—'} | Created: ${lead.created_at || '—'}`;

          const listEl = document.getElementById('leadHistoryList');
          if (!data.history || data.history.length === 0) {
            listEl.innerHTML = '<p class="text-slate-400 py-4 text-center">No history records found yet.</p>';
          } else {
            listEl.innerHTML = data.history.map(h => `
              <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-start justify-between gap-3">
                <div>
                  <div class="font-bold text-slate-900">${escapeHtml(h.description)}</div>
                  <div class="text-[11px] text-slate-500 mt-0.5">By: <strong>${escapeHtml(h.actor_name)}</strong> (${escapeHtml(h.actor_role)})</div>
                </div>
                <span class="text-[11px] text-slate-400 whitespace-nowrap">${escapeHtml(h.created_at)}</span>
              </div>
            `).join('');
          }
          document.getElementById('leadHistoryModal').classList.remove('hidden');
        } catch (err) {
          showToast('Error: ' + err.message);
        }
      }

      function bindLogoInput(inputId, previewId, statusId, onLoad) {
        document.getElementById(inputId).addEventListener('change', (e) => {
          const file = e.target.files[0];
          if (!file) return;
          const reader = new FileReader();
          reader.onload = (ev) => {
            onLoad(ev.target.result);
            const prev = document.getElementById(previewId);
            prev.src = ev.target.result;
            prev.classList.remove('hidden');
            const st = document.getElementById(statusId);
            st.textContent = file.name;
            st.classList.remove('hidden');
          };
          reader.readAsDataURL(file);
        });
      }

      bindLogoInput('schoolLogoInput', 'schoolLogoPreview', 'schoolLogoStatus', (url) => { state.modalLogoDataUrl = url; });
      bindLogoInput('stSchoolLogoInput', 'stSchoolLogoPreview', 'stSchoolLogoStatus', (url) => { state.stageLogoDataUrl = url; });

      document.getElementById('openAddModalBtn').addEventListener('click', () => openLeadModal());
      document.getElementById('quickAddHereBtn').addEventListener('click', () => openLeadModal());
      document.getElementById('emptyAddBtn').addEventListener('click', () => openLeadModal());
      document.getElementById('closeModalBtn').addEventListener('click', closeLeadModal);
      document.getElementById('cancelModalBtn').addEventListener('click', closeLeadModal);

      document.getElementById('categoryInput').addEventListener('change', (e) => {
        const val = e.target.value;
        syncModalSchoolSection(val);
        const dateEl = document.getElementById('callDateInput');
        if (!document.getElementById('leadIdInput').value) {
          const catMeta = getCategoryMeta(val);
          if (val === 'software_training_per_day') dateEl.value = state.perDayDate;
          else if (catMeta.autoDays !== null) dateEl.value = getLocalDateStr(catMeta.autoDays);
        }
      });

      document.getElementById('leadForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('leadIdInput').value;
        const cat = document.getElementById('categoryInput').value;
        const mobile = document.getElementById('mobileInput').value.trim();
        const installationCharge = Number(document.getElementById('installationChargeInput').value);
        const monthlyCharge = Number(document.getElementById('monthlyChargeInput').value);

        if (!mobile) { showToast('Phone number is required!'); return; }
        if (Number.isNaN(installationCharge) || Number.isNaN(monthlyCharge)) {
          showToast('Installation charge and monthly charge are required!');
          return;
        }

        let schoolInfo = null;
        if (cat === 'software_making') {
          if (!state.modalLogoDataUrl) { showToast('School Logo upload kora badhyatamulok!'); return; }
          schoolInfo = {
            logoDataUrl: state.modalLogoDataUrl,
            schoolName: document.getElementById('schoolNameInput').value.trim(),
            schoolAddress: document.getElementById('schoolAddressInput').value.trim(),
            email: document.getElementById('schoolEmailInput').value.trim(),
            mobile: document.getElementById('schoolMobileInput').value.trim(),
            userName: document.getElementById('schoolUserNameInput').value.trim()
          };
        }

        const payload = {
          id: id || undefined,
          mobile,
          district: document.getElementById('districtInput').value.trim(),
          softwareId: document.getElementById('softwareIdInput').value.trim(),
          category: cat,
          installationCharge,
          monthlyCharge,
          callDate: document.getElementById('callDateInput').value || TODAY,
          callStatus: document.getElementById('callStatusInput').value,
          notes: document.getElementById('notesInput').value.trim(),
          isEmergency: document.getElementById('emergencyInput').checked,
          schoolInfo
        };

        try {
          const data = await apiCall({ action: 'save_lead', isEdit: Boolean(id), lead: payload });
          if (data) {
            state.leads = data.leads;
            if (data.superAdmin) state.superAdmin = data.superAdmin;
            if (!id && !state.viewAll && payload.category !== 'software_training_per_day') {
              state.activeCategory = payload.category;
            }
            closeLeadModal();
            renderAll();
            showToast(id ? 'Lead updated!' : 'New lead saved!');
          }
        } catch (err) {
          showToast('Error: ' + err.message);
        }
      });

      document.getElementById('closeStageModalBtn').addEventListener('click', () => document.getElementById('stageChangeModal').classList.add('hidden'));
      document.getElementById('cancelStageModalBtn').addEventListener('click', () => document.getElementById('stageChangeModal').classList.add('hidden'));

      document.getElementById('stageChangeForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const changerName = document.getElementById('changerNameInput').value.trim();
        if (!changerName) return;
        const item = state.leads.find(l => l.id === state.stageChangeTargetId);
        if (!item) return;

        const newCat = state.stageChangeNewCat;
        let schoolInfo = null;
        if (newCat === 'software_making') {
          if (!state.stageLogoDataUrl) { showToast('Software Making-er jonno School Logo upload korun!'); return; }
          schoolInfo = {
            logoDataUrl: state.stageLogoDataUrl,
            schoolName: document.getElementById('stSchoolNameInput').value.trim(),
            schoolAddress: document.getElementById('stSchoolAddressInput').value.trim(),
            email: document.getElementById('stSchoolEmailInput').value.trim(),
            mobile: document.getElementById('stSchoolMobileInput').value.trim(),
            userName: document.getElementById('stSchoolUserNameInput').value.trim()
          };
        }

        const catMeta = getCategoryMeta(newCat);
        const callDate = catMeta.autoDays !== null ? getLocalDateStr(catMeta.autoDays) : null;
        const callStatus = catMeta.autoDays !== null ? 'pending' : null;

        try {
          const data = await apiCall({
            action: 'change_stage',
            id: item.id,
            newCategory: newCat,
            changerName,
            callDate,
            callStatus,
            schoolInfo
          });
          if (data) {
            state.leads = data.leads;
            if (data.superAdmin) state.superAdmin = data.superAdmin;
            document.getElementById('stageChangeModal').classList.add('hidden');
            renderAll();
            showToast(`Moved to ${catMeta.label} by ${changerName}`);
          }
        } catch (err) {
          showToast('Error: ' + err.message);
        }
      });

      // Book Call modal handlers ("Are you sure?" -> Book Now / Cancel)
      document.getElementById('closeBookModalBtn').addEventListener('click', () => document.getElementById('bookCallModal').classList.add('hidden'));
      document.getElementById('cancelBookModalBtn').addEventListener('click', () => document.getElementById('bookCallModal').classList.add('hidden'));
      document.getElementById('confirmBookNowBtn').addEventListener('click', async () => {
        if (!state.bookTargetId) return;
        try {
          const data = await apiCall({ action: 'book_call', id: state.bookTargetId, release: false });
          if (data) {
            state.leads = data.leads;
            if (data.superAdmin) state.superAdmin = data.superAdmin;
            document.getElementById('bookCallModal').classList.add('hidden');
            renderAll();
            showToast('You Booked this number!');
          }
        } catch (err) {
          showToast('Error: ' + err.message);
        }
      });

      document.getElementById('viewAllBtn').addEventListener('click', () => { state.viewAll = !state.viewAll; renderAll(); });
      document.getElementById('viewNibeNaBtn').addEventListener('click', () => { state.viewAll = false; state.activeCategory = 'nibe_na'; renderAll(); });

      // Main Search
      const searchInput = document.getElementById('searchInput');
      const clearSearchBtn = document.getElementById('clearSearchBtn');
      searchInput.addEventListener('input', (e) => {
        state.search = e.target.value;
        clearSearchBtn.classList.toggle('hidden', !state.search);
        renderLeadsList();
        if (window.lucide) lucide.createIcons();
      });
      clearSearchBtn.addEventListener('click', () => {
        state.search = ''; searchInput.value = ''; clearSearchBtn.classList.add('hidden');
        renderLeadsList(); if (window.lucide) lucide.createIcons();
      });

      // Stage Header Search (green box in screenshot)
      const stageSearchInput = document.getElementById('stageSearchInput');
      const clearStageSearchBtn = document.getElementById('clearStageSearchBtn');
      stageSearchInput.addEventListener('input', (e) => {
        state.stageSearch = e.target.value;
        clearStageSearchBtn.classList.toggle('hidden', !state.stageSearch);
        renderLeadsList();
        if (window.lucide) lucide.createIcons();
      });
      clearStageSearchBtn.addEventListener('click', () => {
        state.stageSearch = ''; stageSearchInput.value = ''; clearStageSearchBtn.classList.add('hidden');
        renderLeadsList(); if (window.lucide) lucide.createIcons();
      });

      document.getElementById('districtFilter').addEventListener('change', (e) => { state.districtFilter = e.target.value; renderLeadsList(); if (window.lucide) lucide.createIcons(); });
      document.getElementById('softwareFilter').addEventListener('change', (e) => { state.softwareFilter = e.target.value; renderLeadsList(); if (window.lucide) lucide.createIcons(); });
      document.getElementById('statusFilter').addEventListener('change', (e) => { state.statusFilter = e.target.value; renderLeadsList(); if (window.lucide) lucide.createIcons(); });

      document.getElementById('clearFiltersBtn').addEventListener('click', () => {
        state.search = ''; state.stageSearch = ''; state.districtFilter = ''; state.softwareFilter = ''; state.statusFilter = '';
        searchInput.value = ''; stageSearchInput.value = '';
        clearSearchBtn.classList.add('hidden'); clearStageSearchBtn.classList.add('hidden');
        document.getElementById('districtFilter').value = '';
        document.getElementById('softwareFilter').value = '';
        document.getElementById('statusFilter').value = '';
        renderAll();
      });

      // Add Stage Modal
      document.getElementById('openAddStageBtn').addEventListener('click', () => {
        document.getElementById('addStageForm').reset();
        document.getElementById('addStageModal').classList.remove('hidden');
        document.getElementById('newStageNameInput').focus();
      });
      document.getElementById('closeAddStageBtn').addEventListener('click', () => document.getElementById('addStageModal').classList.add('hidden'));
      document.getElementById('cancelAddStageBtn').addEventListener('click', () => document.getElementById('addStageModal').classList.add('hidden'));

      document.getElementById('addStageForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const name = document.getElementById('newStageNameInput').value.trim();
        if (!name) return;
        const daysRaw = document.getElementById('newStageDaysInput').value;
        const autoDays = daysRaw !== '' ? Number(daysRaw) : null;
        const color = document.getElementById('newStageColorInput').value;
        const newId = 'custom_' + Date.now();

        try {
          const data = await apiCall({
            action: 'add_stage',
            stage: { id: newId, label: name, shortDesc: autoDays !== null ? `${autoDays}d follow-up` : 'Custom stage', autoDays, icon: 'folder-kanban', color }
          });
          if (data) {
            CUSTOM_CATEGORIES = (data.customStages || []).map(buildCustomCatObj);
            initDatalistsAndSelects();
            state.viewAll = false;
            state.activeCategory = newId;
            document.getElementById('addStageModal').classList.add('hidden');
            renderAll();
            showToast(`Added "${name}" to navbar!`);
          }
        } catch (err) {
          showToast('Error: ' + err.message);
        }
      });

      // Profile & Change Password Modal
      document.getElementById('openProfileBtn').addEventListener('click', () => {
        document.getElementById('changePasswordForm').classList.add('hidden');
        document.getElementById('changePasswordForm').reset();
        document.getElementById('profileModal').classList.remove('hidden');
      });
      document.getElementById('closeProfileBtn').addEventListener('click', () => document.getElementById('profileModal').classList.add('hidden'));
      document.getElementById('toggleChangePassBtn').addEventListener('click', () => {
        document.getElementById('changePasswordForm').classList.toggle('hidden');
      });

      document.getElementById('changePasswordForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const currentPassword = document.getElementById('currentPassInput').value;
        const newPassword = document.getElementById('newPassInput').value;
        try {
          const data = await apiCall({ action: 'change_password', currentPassword, newPassword });
          if (data) {
            document.getElementById('changePasswordForm').reset();
            document.getElementById('changePasswordForm').classList.add('hidden');
            showToast('Password updated successfully!');
          }
        } catch (err) {
          showToast('Error: ' + err.message);
        }
      });

      // Super Admin Add User & Logs Modals
      const openAddUserBtn = document.getElementById('openAddUserBtn');
      if (openAddUserBtn) {
        openAddUserBtn.addEventListener('click', () => {
          document.getElementById('addUserForm').reset();
          document.getElementById('addUserModal').classList.remove('hidden');
        });
        document.getElementById('closeAddUserBtn').addEventListener('click', () => document.getElementById('addUserModal').classList.add('hidden'));
        document.getElementById('cancelAddUserBtn').addEventListener('click', () => document.getElementById('addUserModal').classList.add('hidden'));

        document.getElementById('addUserForm').addEventListener('submit', async (e) => {
          e.preventDefault();
          const name = document.getElementById('newUserNameInput').value.trim();
          const email = document.getElementById('newUserEmailInput').value.trim();
          const password = document.getElementById('newUserPassInput').value;
          const role = document.getElementById('newUserRoleInput').value;
          try {
            const data = await apiCall({ action: 'create_user', name, email, password, role });
            if (data) {
              state.superAdmin = data.superAdmin;
              document.getElementById('addUserModal').classList.add('hidden');
              renderAll();
              showToast(`User "${name}" created!`);
            }
          } catch (err) {
            showToast('Error: ' + err.message);
          }
        });
      }

      const openSuperPanelBtn = document.getElementById('openSuperPanelBtn');
      if (openSuperPanelBtn) {
        openSuperPanelBtn.addEventListener('click', () => {
          const logs = (state.superAdmin && state.superAdmin.logs) || [];
          const container = document.getElementById('superLogsList');
          container.innerHTML = logs.length === 0
            ? '<p class="text-slate-400 py-4 text-center">No activity logs yet.</p>'
            : logs.map(l => `
              <div class="py-2.5 flex items-start justify-between gap-3">
                <div>
                  <span class="font-bold text-slate-900">${escapeHtml(l.user_name)}</span>
                  <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 ml-1">${escapeHtml(l.user_role)}</span>
                  <div class="text-slate-600 mt-0.5">${escapeHtml(l.details)}</div>
                </div>
                <span class="text-[11px] text-slate-400 whitespace-nowrap">${escapeHtml(l.created_at)}</span>
              </div>
            `).join('');
          document.getElementById('superLogsModal').classList.remove('hidden');
        });
        document.getElementById('closeSuperLogsBtn').addEventListener('click', () => document.getElementById('superLogsModal').classList.add('hidden'));
      }

      const closeLeadHistoryBtn = document.getElementById('closeLeadHistoryBtn');
      if (closeLeadHistoryBtn) {
        closeLeadHistoryBtn.addEventListener('click', () => document.getElementById('leadHistoryModal').classList.add('hidden'));
      }

      // Close modals on backdrop click
      ['leadModal', 'stageChangeModal', 'bookCallModal', 'addStageModal', 'profileModal', 'addUserModal', 'superLogsModal', 'leadHistoryModal'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
          el.addEventListener('click', (e) => {
            if (e.target.id === id) el.classList.add('hidden');
          });
        }
      });

      bootFromServer();
    })();
  </script>
</body>
</html>