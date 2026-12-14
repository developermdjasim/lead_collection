<?php
require_once __DIR__ . '/config.php';
require_login_page();

$currentUserId = (int)$_SESSION['user_id'];
$currentUserName = $_SESSION['user_name'] ?? 'Team';
$currentUserRole = $_SESSION['user_role'] ?? 'general_admin';
$isSuperAdmin = ($currentUserRole === 'super_admin');
$showAddLeadBtn = false;
$showAllLeadBackBtn = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>All Leads — LeadFlow BD</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>body { font-family: 'Inter', system-ui, sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">
  <?php require_once __DIR__ . '/includes/header_drawers.php'; ?>

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">
    

    <!-- Search & Stage Filter -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-3.5 sm:p-4 flex flex-col sm:flex-row gap-3">
      <div class="relative flex-1">
        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
        <input id="allSearchInput" type="text" placeholder="Search phone, district, software ID, school name, notes..."
          class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white" />
      </div>
      <select id="allStageFilter" class="text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">All Stages</option>
        <option value="call_again">Call Again (3d)</option>
        <option value="higher_prob_2days">Higher Prob. (2d)</option>
        <option value="95_sure">95% Sure (2d)</option>
        <option value="software_making">Software Making</option>
        <option value="software_training_per_day">Software Training Per Day</option>
        <option value="install_charge">Install Charge</option>
        <option value="paid">Paid (2d)</option>
        <option value="nibe_na">Nibe Na</option>
      </select>
    </section>

    <!-- All Leads Table -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
              <th class="py-3 px-4">Phone &amp; School</th>
              <th class="py-3 px-4">District &amp; Software</th>
              <th class="py-3 px-4">Stage</th>
              <th class="py-3 px-4">Call Date &amp; Status</th>
              <th class="py-3 px-4">Charges</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody id="allLeadsBody" class="divide-y divide-slate-100"></tbody>
        </table>
      </div>
    </section>
  </main>

  <!-- Edit Lead Modal -->
  <div id="editAllModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white">
        <h3 class="text-base font-bold text-slate-900">Edit Lead</h3>
        <button id="closeEditAllBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <form id="editAllForm" class="p-5 space-y-3.5">
        <input type="hidden" id="elId" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Phone Number *</label>
            <input id="elMobile" type="tel" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">District</label>
            <input id="elDistrict" type="text" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Software ID</label>
            <input id="elSoftwareId" type="text" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Stage</label>
            <select id="elCategory" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white">
              <option value="call_again">Call Again (3d)</option>
              <option value="higher_prob_2days">Higher Prob. (2d)</option>
              <option value="95_sure">95% Sure (2d)</option>
              <option value="software_making">Software Making</option>
              <option value="software_training_per_day">Software Training Per Day</option>
              <option value="install_charge">Install Charge</option>
              <option value="paid">Paid (2d)</option>
              <option value="nibe_na">Nibe Na</option>
            </select>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Installation Charge (৳) *</label>
            <input id="elInstCharge" type="number" min="0" step="any" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Monthly Charge (৳) *</label>
            <input id="elMonCharge" type="number" min="0" step="any" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Call Date</label>
            <input id="elCallDate" type="date" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Call Status</label>
            <select id="elCallStatus" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white">
              <option value="pending">Call Baki (Pending)</option>
              <option value="called">Called / Done</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Notes</label>
          <textarea id="elNotes" rows="2" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl"></textarea>
        </div>
        <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
          <button id="cancelEditAllBtn" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Cancel</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">Save Changes</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Lead History Modal -->
  <div id="allLeadHistoryModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-xl max-h-[85vh] overflow-y-auto p-5 space-y-4">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3 sticky top-0 bg-white">
        <div>
          <h3 id="allLeadHistoryTitle" class="text-base font-bold text-slate-900">Lead History</h3>
          <p id="allLeadHistorySubtitle" class="text-xs text-slate-500"></p>
        </div>
        <button id="closeAllLeadHistoryBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <div id="allLeadHistoryList" class="space-y-2.5 text-xs"></div>
    </div>
  </div>

  <script>
    (function () {
      const IS_SUPER = <?= $isSuperAdmin ? 'true' : 'false' ?>;
      let allLeads = [];
      let queryText = '';
      let stageFilterVal = '';
      const tbody = document.getElementById('allLeadsBody');

      function escapeHtml(s) {
        return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      }
      function fmtMoney(v) { return '৳' + (Number(v) || 0).toLocaleString('en-US'); }
      function showToast(m) {
        const t = document.getElementById('toast');
        if (!t) return;
        t.textContent = m; t.classList.remove('hidden');
        clearTimeout(t._timer); t._timer = setTimeout(() => t.classList.add('hidden'), 2600);
      }

      async function apiCall(payload = null) {
        const opts = payload ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) } : { method: 'GET' };
        const res = await fetch('api.php', opts);
        if (res.status === 401) { window.location.href = 'login.php'; return null; }
        const data = await res.json();
        if (!res.ok || !data.ok) throw new Error(data.error || 'Error');
        return data;
      }

      function closeActionMenus() {
        document.querySelectorAll('[data-action-menu]').forEach(menu => menu.classList.add('hidden'));
        document.querySelectorAll('.lead-actions-toggle').forEach(button => button.setAttribute('aria-expanded', 'false'));
      }

      function renderTable() {
        const terms = queryText.trim().toLowerCase().split(/\s+/).filter(Boolean);
        const rows = allLeads.filter(l => {
          if (stageFilterVal && l.category !== stageFilterVal) return false;
          if (terms.length > 0) {
            const si = l.schoolInfo || {};
            const hay = [l.mobile, l.district, l.softwareId, l.category, l.notes, si.schoolName, si.schoolAddress].join(' ').toLowerCase();
            if (!terms.every(t => hay.includes(t))) return false;
          }
          return true;
        });

        if (rows.length === 0) {
          tbody.innerHTML = '<tr><td colspan="6" class="py-10 text-center text-xs text-slate-400">No leads found.</td></tr>';
          return;
        }

        tbody.innerHTML = rows.map(l => {
          const schoolLine = l.schoolInfo?.schoolName ? `<div class="text-xs font-semibold text-indigo-700 mt-0.5">${escapeHtml(l.schoolInfo.schoolName)}</div>` : '';
          return `
            <tr class="hover:bg-slate-50">
              <td class="py-3 px-4">
                <div class="font-bold text-slate-900">${escapeHtml(l.mobile)}</div>
                ${schoolLine}
              </td>
              <td class="py-3 px-4 text-xs">
                <div>${escapeHtml(l.district || '—')}</div>
                <div class="font-mono text-indigo-700">${escapeHtml(l.softwareId || '—')}</div>
              </td>
              <td class="py-3 px-4 text-xs font-semibold">${escapeHtml(l.category)}</td>
              <td class="py-3 px-4 text-xs">
                <div>${escapeHtml(l.callDate || '—')}</div>
                <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold ${l.callStatus === 'pending' ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700'}">${escapeHtml(l.callStatus)}</span>
              </td>
              <td class="py-3 px-4 text-xs">
                <div>Inst: <strong>${fmtMoney(l.installationCharge)}</strong></div>
                <div>Mon: <strong>${fmtMoney(l.monthlyCharge)}</strong></div>
              </td>
              <td class="py-3 px-4 text-right whitespace-nowrap">
                <div class="relative inline-block text-left">
                  <button type="button" class="lead-actions-toggle p-2 rounded-lg text-slate-500 hover:bg-slate-100" aria-label="Lead actions" aria-haspopup="menu" aria-expanded="false">
                    <i data-lucide="more-vertical" class="w-4 h-4"></i>
                  </button>
                  <div data-action-menu class="hidden fixed z-[60] w-36 rounded-xl border border-slate-200 bg-white p-1 shadow-lg" role="menu">
                    <button type="button" data-lead-action="edit" data-lead-id="${escapeHtml(l.id)}" class="w-full flex items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-700" role="menuitem">
                      <i data-lucide="pencil" class="w-3.5 h-3.5"></i><span>Edit</span>
                    </button>
                    ${IS_SUPER ? `
                      <button type="button" data-lead-action="delete" data-lead-id="${escapeHtml(l.id)}" class="w-full flex items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-semibold text-rose-700 hover:bg-rose-50" role="menuitem">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i><span>Delete</span>
                      </button>
                      <button type="button" data-lead-action="history" data-lead-id="${escapeHtml(l.id)}" class="w-full flex items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-semibold text-amber-700 hover:bg-amber-50" role="menuitem">
                        <i data-lucide="history" class="w-3.5 h-3.5"></i><span>History</span>
                      </button>
                    ` : ''}
                  </div>
                </div>
              </td>
            </tr>
          `;
        }).join('');
        if (window.lucide) lucide.createIcons();
      }

      document.addEventListener('click', async (event) => {
        const target = event.target instanceof Element ? event.target : null;
        if (!target) return;

        const toggle = target.closest('.lead-actions-toggle');
        if (toggle) {
          event.stopPropagation();
          const menu = toggle.parentElement.querySelector('[data-action-menu]');
          const shouldOpen = menu.classList.contains('hidden');
          closeActionMenus();
          if (shouldOpen) {
            menu.classList.remove('hidden');
            toggle.setAttribute('aria-expanded', 'true');
            const buttonRect = toggle.getBoundingClientRect();
            const menuRect = menu.getBoundingClientRect();
            const left = Math.max(8, Math.min(buttonRect.right - menuRect.width, window.innerWidth - menuRect.width - 8));
            let top = buttonRect.bottom + 4;
            if (top + menuRect.height > window.innerHeight - 8) top = buttonRect.top - menuRect.height - 4;
            menu.style.left = `${left}px`;
            menu.style.top = `${Math.max(8, top)}px`;
          }
          return;
        }

        const actionButton = target.closest('[data-lead-action]');
        if (actionButton) {
          event.stopPropagation();
          closeActionMenus();
          const id = actionButton.getAttribute('data-lead-id');
          const lead = allLeads.find(item => item.id === id);
          if (!lead) return;

          if (actionButton.dataset.leadAction === 'edit') {
            document.getElementById('elId').value = lead.id;
            document.getElementById('elMobile').value = lead.mobile || '';
            document.getElementById('elDistrict').value = lead.district || '';
            document.getElementById('elSoftwareId').value = lead.softwareId || '';
            document.getElementById('elCategory').value = lead.category || 'call_again';
            document.getElementById('elInstCharge').value = lead.installationCharge ?? 0;
            document.getElementById('elMonCharge').value = lead.monthlyCharge ?? 0;
            document.getElementById('elCallDate').value = lead.callDate || '';
            document.getElementById('elCallStatus').value = lead.callStatus || 'pending';
            document.getElementById('elNotes').value = lead.notes || '';
            document.getElementById('editAllModal').classList.remove('hidden');
          } else if (actionButton.dataset.leadAction === 'delete' && IS_SUPER) {
            if (!confirm('Are you sure you want to permanently delete this lead?')) return;
            try {
              const data = await apiCall({ action: 'delete_lead', id });
              if (data) { allLeads = data.leads || []; renderTable(); showToast('Lead deleted!'); }
            } catch (err) { showToast('Error: ' + err.message); }
          } else if (actionButton.dataset.leadAction === 'history' && IS_SUPER) {
            try {
              const data = await apiCall({ action: 'get_lead_history', leadId: id });
              if (!data) return;
              document.getElementById('allLeadHistoryTitle').textContent = `History — ${lead.mobile || id}`;
              document.getElementById('allLeadHistorySubtitle').textContent = `Added by: ${data.lead?.created_by_name || '—'} | Created: ${data.lead?.created_at || '—'}`;
              const history = data.history || [];
              document.getElementById('allLeadHistoryList').innerHTML = history.length === 0
                ? '<p class="py-4 text-center text-slate-400">No history records found yet.</p>'
                : history.map(item => `
                  <div class="flex items-start justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <div>
                      <div class="font-bold text-slate-900">${escapeHtml(item.description)}</div>
                      <div class="mt-0.5 text-[11px] text-slate-500">By: <strong>${escapeHtml(item.actor_name)}</strong> (${escapeHtml(item.actor_role)})</div>
                    </div>
                    <span class="whitespace-nowrap text-[11px] text-slate-400">${escapeHtml(item.created_at)}</span>
                  </div>
                `).join('');
              document.getElementById('allLeadHistoryModal').classList.remove('hidden');
            } catch (err) { showToast('Error: ' + err.message); }
          }
          return;
        }

        closeActionMenus();
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeActionMenus();
      });

      document.getElementById('editAllForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('elId').value;
        const orig = allLeads.find(x => x.id === id);
        if (!orig) return;
        try {
          const data = await apiCall({
            action: 'save_lead',
            isEdit: true,
            lead: {
              ...orig,
              id,
              mobile: document.getElementById('elMobile').value.trim(),
              district: document.getElementById('elDistrict').value.trim(),
              softwareId: document.getElementById('elSoftwareId').value.trim(),
              category: document.getElementById('elCategory').value,
              installationCharge: Number(document.getElementById('elInstCharge').value),
              monthlyCharge: Number(document.getElementById('elMonCharge').value),
              callDate: document.getElementById('elCallDate').value,
              callStatus: document.getElementById('elCallStatus').value,
              notes: document.getElementById('elNotes').value.trim()
            }
          });
          if (data) {
            allLeads = data.leads || [];
            document.getElementById('editAllModal').classList.add('hidden');
            renderTable(); showToast('Lead updated!');
          }
        } catch (err) { showToast('Error: ' + err.message); }
      });

      document.getElementById('closeEditAllBtn').addEventListener('click', () => document.getElementById('editAllModal').classList.add('hidden'));
      document.getElementById('cancelEditAllBtn').addEventListener('click', () => document.getElementById('editAllModal').classList.add('hidden'));
      document.getElementById('closeAllLeadHistoryBtn').addEventListener('click', () => document.getElementById('allLeadHistoryModal').classList.add('hidden'));
      document.getElementById('allSearchInput').addEventListener('input', (e) => { queryText = e.target.value; renderTable(); });
      document.getElementById('allStageFilter').addEventListener('change', (e) => { stageFilterVal = e.target.value; renderTable(); });

      // Drawers
      const leftDrawer = document.getElementById('leftDrawer');
      const leftBackdrop = document.getElementById('leftDrawerBackdrop');
      const rightDrawer = document.getElementById('rightDrawer');
      const rightBackdrop = document.getElementById('rightDrawerBackdrop');
      document.getElementById('openLeftDrawerBtn').addEventListener('click', () => { leftDrawer.classList.remove('hidden'); leftBackdrop.classList.remove('hidden'); });
      document.getElementById('closeLeftDrawerBtn').addEventListener('click', () => { leftDrawer.classList.add('hidden'); leftBackdrop.classList.add('hidden'); });
      leftBackdrop.addEventListener('click', () => { leftDrawer.classList.add('hidden'); leftBackdrop.classList.add('hidden'); });
      const openRightBtn = document.getElementById('openRightDrawerBtn');
      if (openRightBtn) {
        openRightBtn.addEventListener('click', () => { rightDrawer.classList.remove('hidden'); rightBackdrop.classList.remove('hidden'); });
        document.getElementById('closeRightDrawerBtn').addEventListener('click', () => { rightDrawer.classList.add('hidden'); rightBackdrop.classList.add('hidden'); });
        rightBackdrop.addEventListener('click', () => { rightDrawer.classList.add('hidden'); rightBackdrop.classList.add('hidden'); });
      }

      apiCall().then(data => {
        if (!data) return;
        allLeads = data.leads || [];
        renderTable();
        if (window.lucide) lucide.createIcons();
      }).catch(err => showToast('Error: ' + err.message));
    })();
  </script>
</body>
</html>