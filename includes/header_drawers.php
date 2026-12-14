<?php
$siteName = htmlspecialchars($siteName ?? 'LeadFlow BD');
$siteLogo = !empty($siteLogo) ? htmlspecialchars($siteLogo) : '';

$navAvatar = !empty($_SESSION['user_avatar']) ? htmlspecialchars($_SESSION['user_avatar']) : '';
$navName = htmlspecialchars($_SESSION['user_name'] ?? 'Team');
$navEmail = htmlspecialchars($_SESSION['user_email'] ?? '');
$navRoleLabel = $isSuperAdmin ? 'Super Admin' : 'General Admin';
?>
<!-- Top Navbar -->
<header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
    <!-- Left: Hamburger Menu + LeadFlow BD -->
    <div class="flex items-center gap-2.5 min-w-0">
      <button id="openLeftDrawerBtn" type="button"
        class="p-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition shrink-0"
        aria-label="Open left menu">
        <i data-lucide="menu" class="w-5 h-5"></i>
      </button>

      <a href="index.php" class="flex items-center gap-2.5 min-w-0">
        <?php if ($siteLogo !== ''): ?>
          <img src="<?= $siteLogo ?>" alt="<?= $siteName ?>"
            class="w-9 h-9 rounded-xl object-cover border border-slate-200 shrink-0" />
        <?php endif; ?>
        <span class="text-base sm:text-lg font-bold text-slate-900 truncate"><?= $siteName ?></span>
      </a>
    </div>

    <!-- Right (Desktop / Tablet): Navigation actions -->
    <div class="hidden sm:flex items-center gap-2 shrink-0">
      <?php if (!empty($showAllLeadBackBtn)): ?>
        <a href="index.php"
          class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition whitespace-nowrap">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          <span>Back</span>
        </a>
      <?php else: ?>
        <button id="viewAllBtn" type="button"
          class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-lg border transition whitespace-nowrap">
          <span>All Active</span>
          <span id="allActiveBadge" class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-indigo-100 text-indigo-800">0</span>
        </button>

        <button id="viewNibeNaBtn" type="button"
          class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-lg border transition whitespace-nowrap">
          <i data-lucide="user-x" class="w-3.5 h-3.5"></i>
          <span>Nibe Na</span>
          <span id="nibeNaBadge" class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-slate-200 text-slate-700">0</span>
        </button>
      <?php endif; ?>

      <?php if (!empty($showAddLeadBtn)): ?>
        <button id="openAddModalBtn" type="button"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold shadow-sm transition whitespace-nowrap">
          <i data-lucide="plus" class="w-4 h-4"></i>
          <span>Add Lead</span>
        </button>
      <?php endif; ?>
    </div>

    <!-- Right (Small Mobile): Right Drawer Trigger -->
    <div class="flex sm:hidden items-center gap-1.5 shrink-0">
      <button id="openRightDrawerBtn" type="button"
        class="inline-flex items-center gap-1 px-2.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
        <span>Actions</span>
        <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
      </button>
    </div>
  </div>
</header>

<!-- Left Drawer Backdrop & Panel -->
<div id="leftDrawerBackdrop" class="hidden fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-[1px]"></div>
<aside id="leftDrawer"
  class="hidden fixed top-0 left-0 z-50 h-full w-72 max-w-[85vw] bg-white border-r border-slate-200 shadow-2xl flex flex-col justify-between transition-transform">
  <div class="p-4 space-y-4 overflow-y-auto">
    <!-- Top: Site Image / Icon + Site Name -->
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
      <div class="flex items-center gap-2.5 min-w-0">
        <?php if ($siteLogo !== ''): ?>
          <img src="<?= $siteLogo ?>" alt="<?= $siteName ?>"
            class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0" />
        <?php else: ?>
          <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shrink-0">
            <i data-lucide="layers" class="w-5 h-5"></i>
          </div>
        <?php endif; ?>
        <div class="min-w-0">
          <div class="text-sm font-bold text-slate-900 truncate"><?= $siteName ?></div>
          <div class="text-[11px] text-slate-400">Workspace Menu</div>
        </div>
      </div>

      <button id="closeLeftDrawerBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>

    <!-- Navigation Links -->
    <div class="space-y-1.5">
      <a href="index.php"
        class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
        <span class="flex items-center gap-2.5">
          <i data-lucide="layout-dashboard" class="w-4 h-4 text-slate-600"></i>
          <span>Dashboard</span>
        </span>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
      </a>

      <a href="all_leads.php"
        class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
        <span class="flex items-center gap-2.5">
          <i data-lucide="list" class="w-4 h-4 text-indigo-600"></i>
          <span>All Leads</span>
        </span>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
      </a>

      <?php if ($isSuperAdmin): ?>
        <a href="user_panel.php"
          class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-950 text-xs font-bold transition">
          <span class="flex items-center gap-2.5">
            <i data-lucide="shield-check" class="w-4 h-4 text-amber-700"></i>
            <span>User Panel</span>
          </span>
          <i data-lucide="chevron-right" class="w-4 h-4 text-amber-700"></i>
        </a>

        <a href="user_controll.php"
          class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl bg-indigo-50/70 hover:bg-indigo-100 border border-indigo-200 text-indigo-950 text-xs font-bold transition">
          <span class="flex items-center gap-2.5">
            <i data-lucide="users-cog" class="w-4 h-4 text-indigo-700"></i>
            <span>User Controll</span>
          </span>
          <i data-lucide="chevron-right" class="w-4 h-4 text-indigo-700"></i>
        </a>
      <?php endif; ?>

      <a href="profile.php"
        class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
        <span class="flex items-center gap-2.5">
          <i data-lucide="user-circle" class="w-4 h-4 text-indigo-600"></i>
          <span>Profile</span>
        </span>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
      </a>
    </div>
  </div>

  <!-- Bottom: User Name + Role Badge above Logout -->
  <div class="p-4 border-t border-slate-100 space-y-3">
    <div class="flex items-center gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 min-w-0">
      <?php if ($navAvatar !== ''): ?>
        <img src="<?= $navAvatar ?>" alt="<?= $navName ?>"
          class="w-9 h-9 rounded-lg object-cover border border-slate-200 shrink-0" />
      <?php else: ?>
        <div class="w-9 h-9 rounded-lg bg-indigo-600 text-white text-xs font-bold flex items-center justify-center shrink-0">
          <?= strtoupper(substr($navName, 0, 1)) ?>
        </div>
      <?php endif; ?>
      <div class="min-w-0">
        <div class="text-xs font-bold text-slate-900 truncate"><?= $navName ?></div>
        <span class="inline-block mt-0.5 px-2 py-0.5 text-[10px] font-extrabold uppercase rounded <?= $isSuperAdmin ? 'bg-amber-100 text-amber-800' : 'bg-indigo-50 text-indigo-700' ?>">
          <?= $navRoleLabel ?>
        </span>
      </div>
    </div>

    <a href="logout.php"
      class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">
      <i data-lucide="log-out" class="w-4 h-4"></i>
      <span>Logout</span>
    </a>
  </div>
</aside>

<!-- Right Drawer (Mobile) Backdrop & Panel -->
<div id="rightDrawerBackdrop" class="hidden fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-[1px]"></div>
<aside id="rightDrawer"
  class="hidden fixed top-0 right-0 z-50 h-full w-64 max-w-[80vw] bg-white border-l border-slate-200 shadow-2xl p-4 flex flex-col justify-between">
  <div class="space-y-3">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
      <span class="text-sm font-bold text-slate-900">Lead Actions</span>
      <button id="closeRightDrawerBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>

    <?php if (!empty($showAllLeadBackBtn)): ?>
      <a href="index.php"
        class="w-full inline-flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Back</span>
      </a>
    <?php else: ?>
      <button id="mobileViewAllBtn" type="button"
        class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl border text-xs font-semibold transition">
        <span>All Active</span>
        <span id="mobileAllActiveBadge" class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-indigo-100 text-indigo-800">0</span>
      </button>

      <button id="mobileViewNibeNaBtn" type="button"
        class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl border text-xs font-semibold transition">
        <span class="flex items-center gap-1.5">
          <i data-lucide="user-x" class="w-3.5 h-3.5"></i>
          <span>Nibe Na</span>
        </span>
        <span id="mobileNibeNaBadge" class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-slate-200 text-slate-700">0</span>
      </button>
    <?php endif; ?>

    <?php if (!empty($showAddLeadBtn)): ?>
      <button id="mobileOpenAddModalBtn" type="button"
        class="w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition">
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Add Lead</span>
      </button>
    <?php endif; ?>
  </div>
</aside>

<!-- Toast Container -->
<div id="toast" class="hidden fixed bottom-5 right-5 z-50 px-4 py-3 rounded-xl bg-slate-900 text-white text-xs sm:text-sm font-medium shadow-lg flex items-center gap-2 transition-all"></div>