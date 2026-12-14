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
  <title>User Controll — LeadFlow BD</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>body { font-family: 'Inter', system-ui, sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">
  <?php require_once __DIR__ . '/includes/header_drawers.php'; ?>

  <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h1 class="text-lg sm:text-xl font-bold text-slate-900">User Controll</h1>
        <p class="text-xs text-slate-500">Super Admin full control: Add, Edit, Update Role/Password, and Delete users</p>
      </div>
      <div class="flex items-center gap-2">
        <button id="openCreateUserBtn" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
          <i data-lucide="user-plus" class="w-4 h-4"></i>
          <span>Add User</span>
        </button>
        <a href="user_panel.php" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
          <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
          <span>User Panel</span>
        </a>
      </div>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
              <th class="py-3 px-4">ID</th>
              <th class="py-3 px-4">User</th>
              <th class="py-3 px-4">Email</th>
              <th class="py-3 px-4">Role</th>
              <th class="py-3 px-4 text-right">Controls</th>
            </tr>
          </thead>
          <tbody id="usersCtrlBody" class="divide-y divide-slate-100"></tbody>
        </table>
      </div>
    </section>
  </main>

  <!-- Create / Edit User Modal -->
  <div id="userFormModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-5 space-y-4">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 id="userFormTitle" class="text-base font-bold text-slate-900">Add User</h3>
        <button id="closeUserFormBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <form id="userCtrlForm" class="space-y-3.5">
        <input type="hidden" id="ucId" />
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name *</label>
          <input id="ucName" type="text" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
          <input id="ucEmail" type="email" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl" />
        </div>
        <div>
          <label id="ucPassLabel" class="block text-xs font-semibold text-slate-700 mb-1">Password (min 6 chars) *</label>
          <input id="ucPass" type="password" minlength="6" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Role</label>
          <select id="ucRole" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl bg-white">
            <option value="general_admin">General Admin</option>
            <option value="super_admin">Super Admin</option>
          </select>
        </div>
        <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
          <button id="cancelUserFormBtn" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Cancel</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">Save User</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    (function () {
      const SELF_ID = <?= $currentUserId ?>;
      let usersList = [];

      function escapeHtml(s) {
        return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      }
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

      function renderUsers() {
        const tbody = document.getElementById('usersCtrlBody');
        tbody.innerHTML = usersList.map(u => `
          <tr class="hover:bg-slate-50">
            <td class="py-3 px-4 text-xs font-mono text-slate-500">#${u.id}</td>
            <td class="py-3 px-4 font-bold text-slate-900">
              <div class="flex items-center gap-2">
                ${u.avatar_path ? `<img src="${escapeHtml(u.avatar_path)}" class="w-7 h-7 rounded-lg object-cover border" />` : `<span class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 text-xs font-bold flex items-center justify-center">${escapeHtml((u.name || 'U')[0].toUpperCase())}</span>`}
                <span>${escapeHtml(u.name)}</span>
              </div>
            </td>
            <td class="py-3 px-4 text-xs text-slate-600">${escapeHtml(u.email)}</td>
            <td class="py-3 px-4">
              <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase ${u.role === 'super_admin' ? 'bg-amber-100 text-amber-800' : 'bg-indigo-50 text-indigo-700'}">
                ${escapeHtml(u.role === 'super_admin' ? 'Super Admin' : 'General Admin')}
              </span>
            </td>
            <td class="py-3 px-4 text-right whitespace-nowrap">
              <button type="button" data-uid="${u.id}" class="edit-u-btn px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold mr-1">Edit / Update</button>
              ${Number(u.id) !== SELF_ID ? `<button type="button" data-deluid="${u.id}" class="del-u-btn px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">Delete</button>` : '<span class="text-[11px] text-slate-400">Current User</span>'}
            </td>
          </tr>
        `).join('');

        tbody.querySelectorAll('.edit-u-btn').forEach(btn => {
          btn.addEventListener('click', () => {
            const u = usersList.find(x => Number(x.id) === Number(btn.getAttribute('data-uid')));
            if (!u) return;
            document.getElementById('userFormTitle').textContent = 'Edit / Update User';
            document.getElementById('ucId').value = u.id;
            document.getElementById('ucName').value = u.name || '';
            document.getElementById('ucEmail').value = u.email || '';
            document.getElementById('ucPass').value = '';
            document.getElementById('ucPass').required = false;
            document.getElementById('ucPassLabel').textContent = 'New Password (leave blank to keep unchanged)';
            document.getElementById('ucRole').value = u.role || 'general_admin';
            document.getElementById('userFormModal').classList.remove('hidden');
          });
        });

        tbody.querySelectorAll('.del-u-btn').forEach(btn => {
          btn.addEventListener('click', async () => {
            const id = Number(btn.getAttribute('data-deluid'));
            if (!confirm('Delete this user account?')) return;
            try {
              const data = await apiCall({ action: 'delete_user', id });
              if (data) { usersList = data.users || []; renderUsers(); showToast('User deleted!'); }
            } catch (err) { showToast('Error: ' + err.message); }
          });
        });
      }

      document.getElementById('openCreateUserBtn').addEventListener('click', () => {
        document.getElementById('userFormTitle').textContent = 'Add New User';
        document.getElementById('userCtrlForm').reset();
        document.getElementById('ucId').value = '';
        document.getElementById('ucPass').required = true;
        document.getElementById('ucPassLabel').innerHTML = 'Password (min 6 chars) <span class="text-rose-500">*</span>';
        document.getElementById('userFormModal').classList.remove('hidden');
      });

      document.getElementById('closeUserFormBtn').addEventListener('click', () => document.getElementById('userFormModal').classList.add('hidden'));
      document.getElementById('cancelUserFormBtn').addEventListener('click', () => document.getElementById('userFormModal').classList.add('hidden'));

      document.getElementById('userCtrlForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('ucId').value;
        const name = document.getElementById('ucName').value.trim();
        const email = document.getElementById('ucEmail').value.trim();
        const password = document.getElementById('ucPass').value;
        const role = document.getElementById('ucRole').value;

        try {
          const data = id
            ? await apiCall({ action: 'update_user', id: Number(id), name, email, password, role })
            : await apiCall({ action: 'create_user', name, email, password, role });
          if (data && data.users) {
            usersList = data.users;
            document.getElementById('userFormModal').classList.add('hidden');
            renderUsers();
            showToast(id ? 'User updated!' : 'User created!');
          }
        } catch (err) {
          showToast('Error: ' + err.message);
        }
      });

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
      ['viewAllBtn', 'mobileViewAllBtn'].forEach(id => { const el = document.getElementById(id); if (el) el.addEventListener('click', () => { window.location.href = 'index.php?view=all'; }); });
      ['viewNibeNaBtn', 'mobileViewNibeNaBtn'].forEach(id => { const el = document.getElementById(id); if (el) el.addEventListener('click', () => { window.location.href = 'index.php?stage=nibe_na'; }); });

      // Load users + counts
      Promise.all([apiCall({ action: 'get_users' }), apiCall()])
        .then(([uData, mainData]) => {
          if (uData && uData.users) { usersList = uData.users; renderUsers(); }
          if (mainData && mainData.leads) {
            const active = mainData.leads.filter(l => l.category !== 'nibe_na').length;
            const nibeNa = mainData.leads.filter(l => l.category === 'nibe_na').length;
            ['allActiveBadge', 'mobileAllActiveBadge'].forEach(id => { const el = document.getElementById(id); if (el) el.textContent = active; });
            ['nibeNaBadge', 'mobileNibeNaBadge'].forEach(id => { const el = document.getElementById(id); if (el) el.textContent = nibeNa; });
          }
          if (window.lucide) lucide.createIcons();
        })
        .catch(err => showToast('Error: ' + err.message));
    })();
  </script>
</body>
</html>