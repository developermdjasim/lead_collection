<?php
require_once __DIR__ . '/config.php';
require_login_page();

if (!is_super_admin()) {
    header('Location: index.php');
    exit;
}

$currentUserId = (int)$_SESSION['user_id'];
$currentUserName = $_SESSION['user_name'] ?? 'Super Admin';
$currentUserRole = $_SESSION['user_role'] ?? 'super_admin';
$isSuperAdmin = true;
$showAddLeadBtn = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Super Panel — LeadFlow BD</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>body { font-family: 'Inter', system-ui, sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">
  <?php require_once __DIR__ . '/includes/header_drawers.php'; ?>

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <!-- Page Heading -->
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center">
          <i data-lucide="shield-check" class="w-5 h-5"></i>
        </div>
        <div>
          <h1 class="text-lg sm:text-xl font-bold text-slate-900">Super Admin Panel</h1>
          <p class="text-xs text-slate-500">Team performance, paid/nibe-na stats, bookings, new user creation &amp; activity logs</p>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <button id="openAddUserPageBtn" type="button"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
          <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
          <span>Add User</span>
        </button>

        <a href="index.php"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
          <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
          <span>Back to Leads</span>
        </a>
      </div>
    </div>

    <!-- User Performance Table -->
    <section class="bg-white rounded-2xl border border-amber-200 shadow-sm p-4 sm:p-5 space-y-4">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-sm sm:text-base font-bold text-slate-900">User Performance &amp; Summary</h2>
          <p class="text-xs text-slate-500">Kar kar theke kotogula school Paid-e geche, ke koto ta Nibe Na bolse, o booking summary</p>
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
          <tbody id="spUsersTableBody" class="divide-y divide-slate-100"></tbody>
        </table>
      </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Recent Activity Logs -->
      <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 space-y-3">
        <h2 class="text-sm sm:text-base font-bold text-slate-900">Recent User Activity Logs</h2>
        <div id="spActivityLogs" class="divide-y divide-slate-100 max-h-[420px] overflow-y-auto text-xs"></div>
      </section>

      <!-- Lead History Lookup by Lead ID -->
      <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 space-y-3">
        <h2 class="text-sm sm:text-base font-bold text-slate-900">Inspect Lead History by ID</h2>
        <form id="spLeadHistoryForm" class="flex items-center gap-2">
          <input id="spLeadIdInput" type="text" required placeholder="e.g. ld_demo_01"
            class="flex-1 px-3.5 py-2 text-xs sm:text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          <button type="submit"
            class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition shrink-0">
            Load History
          </button>
        </form>
        <div id="spLeadHistoryResult" class="space-y-2 max-h-[360px] overflow-y-auto text-xs pt-1">
          <p class="text-slate-400">Enter a Lead ID to view who added, booked, called, or moved its stage.</p>
        </div>
      </section>
    </div>
  </main>

  <!-- User Metric Details Modal -->
  <div id="spMetricDetailsModal" role="dialog" aria-modal="true" aria-labelledby="spMetricDetailsTitle" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-3xl max-h-[90vh] flex flex-col">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between shrink-0">
        <div>
          <h3 id="spMetricDetailsTitle" class="text-base font-bold text-slate-900">Metric Details</h3>
          <p id="spMetricDetailsSubtitle" class="text-xs text-slate-500"></p>
        </div>
        <button id="spCloseMetricDetailsBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100" aria-label="Close metric details">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <div id="spMetricDetailsSummary" class="hidden px-5 pt-4"></div>
      <div id="spMetricDetailsContent" class="min-h-0 flex-1 p-5 space-y-4 overflow-y-auto text-xs"></div>
    </div>
  </div>

  <!-- Add User Modal -->
  <div id="spAddUserModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-5 space-y-4">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="text-base font-bold text-slate-900">Add New Team User</h3>
        <button id="spCloseAddUserBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <form id="spAddUserForm" class="space-y-3.5">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name <span class="text-rose-500">*</span></label>
          <input id="spUserName" type="text" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
          <input id="spUserEmail" type="email" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Password (min 6 chars) <span class="text-rose-500">*</span></label>
          <input id="spUserPass" type="password" required minlength="6" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Role</label>
          <select id="spUserRole" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="general_admin">General Admin</option>
            <option value="super_admin">Super Admin</option>
          </select>
        </div>
        <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
          <button id="spCancelAddUserBtn" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">Create User</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    (function () {
      const API_URL = 'api.php';
      let leadsCache = [];
      let metricRequestId = 0;

      function escapeHtml(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      }

      function formatCurrency(val) {
        return '৳' + (Number(val) || 0).toLocaleString('en-US');
      }

      const metricLabels = {
        paid_schools: 'Paid Schools',
        nibe_na: 'Nibe Na',
        booked: 'Booked (Active / Total)',
        stage_moves: 'Stage Moves'
      };

      function showToast(msg) {
        const t = document.getElementById('toast');
        if (!t) return;
        t.textContent = msg;
        t.classList.remove('hidden');
        clearTimeout(t._timer);
        t._timer = setTimeout(() => t.classList.add('hidden'), 2600);
      }

      async function apiCall(payload = null) {
        const opts = payload
          ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) }
          : { method: 'GET' };
        const res = await fetch(API_URL, opts);
        if (res.status === 401) { window.location.href = 'login.php'; return null; }
        const data = await res.json();
        if (!res.ok || !data.ok) throw new Error(data.error || 'Request failed');
        return data;
      }

      function renderCounts() {
        const active = leadsCache.filter(l => l.category !== 'nibe_na').length;
        const nibeNa = leadsCache.filter(l => l.category === 'nibe_na').length;
        ['allActiveBadge', 'mobileAllActiveBadge'].forEach(id => {
          const el = document.getElementById(id);
          if (el) el.textContent = active;
        });
        ['nibeNaBadge', 'mobileNibeNaBadge'].forEach(id => {
          const el = document.getElementById(id);
          if (el) el.textContent = nibeNa;
        });
      }

      function renderSuperData(report) {
        const tbody = document.getElementById('spUsersTableBody');
        const logsEl = document.getElementById('spActivityLogs');
        if (!report) return;

        tbody.innerHTML = (report.users || []).map(u => `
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
            <td class="py-2.5 px-3">
              <button type="button" data-user-metric="paid_schools" data-user-id="${u.id}" class="sp-metric-detail-btn rounded px-1 font-bold text-teal-700 underline decoration-dotted underline-offset-2 hover:text-teal-900 focus:outline-none focus:ring-2 focus:ring-teal-500" aria-label="View Paid Schools details for ${escapeHtml(u.name)}">${u.paidSchoolsCount}</button>
            </td>
            <td class="py-2.5 px-3 font-bold text-slate-900">${formatCurrency(u.paidAmountTotal)}</td>
            <td class="py-2.5 px-3">
              <button type="button" data-user-metric="nibe_na" data-user-id="${u.id}" class="sp-metric-detail-btn rounded px-1 font-bold text-rose-600 underline decoration-dotted underline-offset-2 hover:text-rose-800 focus:outline-none focus:ring-2 focus:ring-rose-500" aria-label="View Nibe Na details for ${escapeHtml(u.name)}">${u.nibeNaCount}</button>
            </td>
            <td class="py-2.5 px-3">
              <button type="button" data-user-metric="booked" data-user-id="${u.id}" class="sp-metric-detail-btn rounded px-1 font-semibold text-amber-800 underline decoration-dotted underline-offset-2 hover:text-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-500" aria-label="View booking details for ${escapeHtml(u.name)}">${u.activeBookedCount} / ${u.totalBookedCount}</button>
            </td>
            <td class="py-2.5 px-3">
              <button type="button" data-user-metric="stage_moves" data-user-id="${u.id}" class="sp-metric-detail-btn rounded px-1 font-semibold text-indigo-700 underline decoration-dotted underline-offset-2 hover:text-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500" aria-label="View Stage Moves details for ${escapeHtml(u.name)}">${u.stageMovesCount}</button>
            </td>
          </tr>
        `).join('');

        const logs = report.logs || [];
        logsEl.innerHTML = logs.length === 0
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
      }

      function renderLeadDetails(leads) {
        if (leads.length === 0) return '<p class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-center text-slate-400">No matching leads found.</p>';
        return `<div class="space-y-2">${leads.map(lead => `
          <article class="rounded-xl border border-slate-200 bg-white p-3">
            <div class="flex flex-wrap items-start justify-between gap-2">
              <div>
                <div class="font-bold text-slate-900">${escapeHtml(lead.school_name || lead.mobile || 'Lead')}</div>
                <div class="mt-0.5 text-slate-500">${escapeHtml(lead.mobile || '—')} · ${escapeHtml(lead.district || '—')} · ${escapeHtml(lead.software_id || '—')}</div>
              </div>
              <span class="rounded-full bg-slate-100 px-2 py-1 text-[10px] font-semibold text-slate-600">${escapeHtml(lead.category || 'Booked')}</span>
            </div>
            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-slate-600">
              ${lead.category === 'paid' ? `<span>Install: <strong>${formatCurrency(lead.installation_charge)}</strong></span><span>Monthly: <strong>${formatCurrency(lead.monthly_charge)}</strong></span>` : ''}
              <span>Call date: ${escapeHtml(lead.call_date || '—')}</span>
              ${lead.updated_at ? `<span>Updated: ${escapeHtml(lead.updated_at)}</span>` : ''}
            </div>
          </article>
        `).join('')}</div>`;
      }

      function renderHistoryDetails(history, emptyMessage) {
        if (history.length === 0) return `<p class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-center text-slate-400">${escapeHtml(emptyMessage)}</p>`;
        return `<div class="space-y-2">${history.map(item => `
          <article class="rounded-xl border border-slate-200 bg-white p-3">
            <div class="flex flex-wrap items-start justify-between gap-2">
              <div class="font-bold text-slate-900">${escapeHtml(item.school_name || item.mobile || item.lead_id || 'Lead')}</div>
              <span class="text-[11px] text-slate-400">${escapeHtml(item.created_at)}</span>
            </div>
            <div class="mt-1 text-slate-600">${escapeHtml(item.description)}</div>
            <div class="mt-1 text-[11px] text-slate-500">Lead: ${escapeHtml(item.mobile || item.lead_id || '—')} · ${escapeHtml(item.district || '—')} · ${escapeHtml(item.software_id || '—')}</div>
          </article>
        `).join('')}</div>`;
      }

      function showMetricDetails(metric, data) {
        const summary = document.getElementById('spMetricDetailsSummary');
        const content = document.getElementById('spMetricDetailsContent');
        document.getElementById('spMetricDetailsTitle').textContent = `${metricLabels[metric]} — ${data.user.name}`;
        summary.classList.add('hidden');
        summary.innerHTML = '';

        if (metric === 'paid_schools' || metric === 'nibe_na') {
          const leads = data.leads || [];
          if (metric === 'paid_schools') {
            const amount = leads.reduce((total, lead) => total + Number(lead.installation_charge || 0) + Number(lead.monthly_charge || 0), 0);
            summary.innerHTML = `<div class="rounded-xl bg-teal-50 p-3 font-semibold text-teal-800">${leads.length} schools · Total charges: ${formatCurrency(amount)}</div>`;
            summary.classList.remove('hidden');
          }
          content.innerHTML = renderLeadDetails(leads);
        } else if (metric === 'booked') {
          const activeBookings = data.activeBookings || [];
          const bookingHistory = data.bookingHistory || [];
          const total = Math.max(activeBookings.length, bookingHistory.length);
          summary.innerHTML = `<div class="rounded-xl bg-amber-50 p-3 text-amber-900"><strong>Active:</strong> ${activeBookings.length} · <strong>Recorded bookings:</strong> ${bookingHistory.length} · <strong>Total counted:</strong> ${total}</div>`;
          summary.classList.remove('hidden');
          content.innerHTML = `
            <section class="space-y-2">
              <h4 class="font-bold text-slate-800">Active bookings (${activeBookings.length})</h4>
              ${renderLeadDetails(activeBookings)}
            </section>
            <section class="space-y-2 border-t border-slate-200 pt-4">
              <h4 class="font-bold text-slate-800">Booking history (${bookingHistory.length})</h4>
              ${renderHistoryDetails(bookingHistory, 'No booking history records found.')}
            </section>
          `;
        } else {
          const history = data.history || [];
          content.innerHTML = renderHistoryDetails(history, 'No stage move records found.');
        }
      }

      async function loadPanel() {
        try {
          const data = await apiCall();
          if (!data) return;
          leadsCache = data.leads || [];
          renderCounts();
          renderSuperData(data.superAdmin);
          if (window.lucide) lucide.createIcons();
        } catch (err) {
          showToast('Error: ' + err.message);
        }
      }

      const metricDetailsModal = document.getElementById('spMetricDetailsModal');
      document.getElementById('spUsersTableBody').addEventListener('click', async (event) => {
        const target = event.target instanceof Element ? event.target : null;
        const button = target ? target.closest('.sp-metric-detail-btn') : null;
        if (!button) return;

        const metric = button.dataset.userMetric;
        const requestId = ++metricRequestId;
        const content = document.getElementById('spMetricDetailsContent');
        document.getElementById('spMetricDetailsTitle').textContent = `${metricLabels[metric]} Details`;
        document.getElementById('spMetricDetailsSubtitle').textContent = 'Loading details...';
        document.getElementById('spMetricDetailsSummary').classList.add('hidden');
        content.innerHTML = '<p class="py-6 text-center text-slate-400">Loading...</p>';
        metricDetailsModal.classList.remove('hidden');

        try {
          const data = await apiCall({
            action: 'get_user_metric_details',
            userId: button.dataset.userId,
            metric
          });
          if (!data || requestId !== metricRequestId) return;
          document.getElementById('spMetricDetailsSubtitle').textContent = `Details for ${data.user.name}`;
          showMetricDetails(metric, data);
        } catch (err) {
          if (requestId !== metricRequestId) return;
          document.getElementById('spMetricDetailsSubtitle').textContent = 'Could not load details';
          content.innerHTML = `<p class="rounded-xl bg-rose-50 p-4 text-rose-700">${escapeHtml(err.message)}</p>`;
        }
      });

      document.getElementById('spCloseMetricDetailsBtn').addEventListener('click', () => metricDetailsModal.classList.add('hidden'));
      metricDetailsModal.addEventListener('click', (event) => {
        if (event.target === metricDetailsModal) metricDetailsModal.classList.add('hidden');
      });
      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') metricDetailsModal.classList.add('hidden');
      });

      // Drawers & Header navigation
      const leftDrawer = document.getElementById('leftDrawer');
      const leftBackdrop = document.getElementById('leftDrawerBackdrop');
      const rightDrawer = document.getElementById('rightDrawer');
      const rightBackdrop = document.getElementById('rightDrawerBackdrop');

      document.getElementById('openLeftDrawerBtn').addEventListener('click', () => {
        leftDrawer.classList.remove('hidden'); leftBackdrop.classList.remove('hidden');
      });
      document.getElementById('closeLeftDrawerBtn').addEventListener('click', () => {
        leftDrawer.classList.add('hidden'); leftBackdrop.classList.add('hidden');
      });
      leftBackdrop.addEventListener('click', () => {
        leftDrawer.classList.add('hidden'); leftBackdrop.classList.add('hidden');
      });

      const openRightBtn = document.getElementById('openRightDrawerBtn');
      if (openRightBtn) {
        openRightBtn.addEventListener('click', () => { rightDrawer.classList.remove('hidden'); rightBackdrop.classList.remove('hidden'); });
        document.getElementById('closeRightDrawerBtn').addEventListener('click', () => { rightDrawer.classList.add('hidden'); rightBackdrop.classList.add('hidden'); });
        rightBackdrop.addEventListener('click', () => { rightDrawer.classList.add('hidden'); rightBackdrop.classList.add('hidden'); });
      }

      const drawerSuperBtn = document.getElementById('drawerSuperPanelBtn');
      if (drawerSuperBtn) drawerSuperBtn.addEventListener('click', () => { window.location.href = 'super_panel.php'; });

      ['viewAllBtn', 'mobileViewAllBtn'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('click', () => { window.location.href = 'index.php?view=all'; });
      });
      ['viewNibeNaBtn', 'mobileViewNibeNaBtn'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('click', () => { window.location.href = 'index.php?stage=nibe_na'; });
      });

      // Add User Modal
      const addUserModal = document.getElementById('spAddUserModal');
      document.getElementById('openAddUserPageBtn').addEventListener('click', () => {
        document.getElementById('spAddUserForm').reset();
        addUserModal.classList.remove('hidden');
      });
      document.getElementById('spCloseAddUserBtn').addEventListener('click', () => addUserModal.classList.add('hidden'));
      document.getElementById('spCancelAddUserBtn').addEventListener('click', () => addUserModal.classList.add('hidden'));
      addUserModal.addEventListener('click', (e) => { if (e.target.id === 'spAddUserModal') addUserModal.classList.add('hidden'); });

      document.getElementById('spAddUserForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
          const data = await apiCall({
            action: 'create_user',
            name: document.getElementById('spUserName').value.trim(),
            email: document.getElementById('spUserEmail').value.trim(),
            password: document.getElementById('spUserPass').value,
            role: document.getElementById('spUserRole').value
          });
          if (data) {
            renderSuperData(data.superAdmin);
            addUserModal.classList.add('hidden');
            showToast('New user created!');
          }
        } catch (err) {
          showToast('Error: ' + err.message);
        }
      });

      // Lead History Lookup
      document.getElementById('spLeadHistoryForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const leadId = document.getElementById('spLeadIdInput').value.trim();
        if (!leadId) return;
        const outEl = document.getElementById('spLeadHistoryResult');
        outEl.innerHTML = '<p class="text-slate-400">Loading...</p>';
        try {
          const data = await apiCall({ action: 'get_lead_history', leadId });
          if (!data) return;
          if (!data.history || data.history.length === 0) {
            outEl.innerHTML = `<p class="text-slate-400">No history found for Lead ID "${escapeHtml(leadId)}".</p>`;
            return;
          }
          outEl.innerHTML = data.history.map(h => `
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-start justify-between gap-3">
              <div>
                <div class="font-bold text-slate-900">${escapeHtml(h.description)}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">By: <strong>${escapeHtml(h.actor_name)}</strong> (${escapeHtml(h.actor_role)})</div>
              </div>
              <span class="text-[11px] text-slate-400 whitespace-nowrap">${escapeHtml(h.created_at)}</span>
            </div>
          `).join('');
        } catch (err) {
          outEl.innerHTML = `<p class="text-rose-600">${escapeHtml(err.message)}</p>`;
        }
      });

      loadPanel();
    })();
  </script>
</body>
</html>