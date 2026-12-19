<?php
require_once __DIR__ . '/config.php';
require_login_page();

$currentUserId = (int)$_SESSION['user_id'];
$currentUserName = $_SESSION['user_name'] ?? 'Team';
$currentUserRole = $_SESSION['user_role'] ?? 'general_admin';
$isSuperAdmin = ($currentUserRole === 'super_admin');
$showAddLeadBtn = true;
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
      theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] } } }
    };
  </script>
  <style>body { font-family: 'Inter', system-ui, sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">
  <?php require_once __DIR__ . '/includes/header_drawers.php'; ?>

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6 space-y-5">
    <section id="emergencyBanner" class="hidden rounded-2xl border border-rose-500 bg-gradient-to-r from-rose-600 to-red-600 text-white px-4 py-3 shadow-sm"></section>
    <section id="timeOverBanner" class="hidden rounded-2xl border border-amber-500 bg-gradient-to-r from-amber-500 to-orange-500 text-white px-4 py-3 shadow-sm"></section>
    <section id="kpiSection" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4"></section>

    <!-- Super Admin Overview: Shown ONLY when Super Panel is clicked in Left Drawer -->
    <?php if ($isSuperAdmin): ?>
      <section id="superAdminOverview" class="hidden bg-white rounded-2xl border border-amber-200 shadow-sm p-4 sm:p-5 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center">
              <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
            <div>
              <h2 class="text-sm sm:text-base font-bold text-slate-900">Super Admin Overview</h2>
              <p class="text-xs text-slate-500">Kar kar theke kotogula school Paid-e geche, ke koto ta Nibe Na bolse, o booking summary</p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <button id="openAddUserBtn" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
              <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
              <span>Add User</span>
            </button>
            <button id="closeSuperOverviewBtn" type="button" class="p-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-500" title="Hide">
              <i data-lucide="x" class="w-4 h-4"></i>
            </button>
          </div>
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

<!-- Category Navbar (+ Add Stage ONLY for Super Admin) -->
    <nav aria-label="Lead pipeline stages" class="bg-white rounded-2xl border border-slate-200 shadow-sm px-2.5 py-2">
      <div class="flex items-start sm:items-center gap-2">
        <div id="categoryTabs" class="flex-1 flex flex-wrap items-center gap-1.5"></div>
        <div class="flex flex-col items-end gap-1.5 shrink-0">
          <select id="dateScopeFilter" aria-label="Date scope"
            class="text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="today" selected>Today</option>
            <option value="all_day">All Day</option>
          </select>
          <?php if ($isSuperAdmin): ?>
            <button id="openAddStageBtn" type="button"
              class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-dashed border-indigo-300 bg-indigo-50/70 hover:bg-indigo-100 text-indigo-700 text-xs font-bold whitespace-nowrap transition"
              title="Add new category to navbar">
              <i data-lucide="plus" class="w-3.5 h-3.5"></i>
              <span>Add Stage</span>
            </button>
          <?php endif; ?>
        </div>
      </div>
    </nav>

    <section id="perDayCallPanel" class="hidden rounded-2xl border p-4 transition-all"></section>

    <!-- Search & Filters -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-3.5 sm:p-4">
      <div class="flex flex-col md:flex-row md:items-center gap-3">
        <div class="relative flex-1">
          <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
          <input id="searchInput" type="text" placeholder="Search by Mobile, District, Software ID, School Name, Booked By or Notes..."
            class="w-full pl-10 pr-9 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition" />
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

    <!-- Stage Table & Mobile Cards -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
          <div class="flex items-center gap-2.5">
            <span id="activeStageDot" class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
            <h3 id="activeStageTitle" class="text-base font-bold text-slate-900">Call Again (3d)</h3>
            <span id="activeStageCount" class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-slate-100 text-slate-700">0</span>
          </div>

          <!-- Stage Header Search Box -->
          <div class="relative w-48 sm:w-64">
            <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input id="stageSearchInput" type="text" placeholder="Search in this stage..."
              class="w-full pl-8 pr-7 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition" />
            <button id="clearStageSearchBtn" type="button" class="hidden absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
              <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>

        <button id="quickAddHereBtn" type="button" class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition">
          <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
          <span>Add to this stage</span>
        </button>
      </div>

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

      <div id="leadsMobileList" class="md:hidden divide-y divide-slate-100"></div>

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

  <?php require_once __DIR__ . '/includes/lead_modals.php'; ?>

  <script>
    window.LEADFLOW_CONFIG = {
      apiUrl: 'api.php',
      currentUser: {
        id: <?= $currentUserId ?>,
        name: <?= json_encode($currentUserName) ?>,
        role: <?= json_encode($currentUserRole) ?>,
        isSuperAdmin: <?= $isSuperAdmin ? 'true' : 'false' ?>
      },
      openSuperPanelInitially: <?= ($isSuperAdmin && !empty($_GET['super_panel'])) ? 'true' : 'false' ?>
    };
  </script>
  <script src="assets/leadflow.js?v=<?= filemtime(__DIR__ . '/assets/leadflow.js') ?>"></script>
</body>
</html>