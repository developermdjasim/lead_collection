<!-- Add / Edit Lead Modal -->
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
          <label for="mobileInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Phone Number <span class="text-rose-500">*</span></label>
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

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="installationChargeInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Installation Charge (৳) <span class="text-rose-500">*</span></label>
          <input id="installationChargeInput" type="number" min="0" step="any" required placeholder="e.g. 5000" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div>
          <label for="monthlyChargeInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Monthly Charge (৳) <span class="text-rose-500">*</span></label>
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
        <label for="changerNameInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Apnar Nam (Ke Stage Change Korchen?) <span class="text-rose-500">*</span></label>
        <input id="changerNameInput" type="text" required class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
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
            <input id="stSchoolNameInput" type="text" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div>
            <label for="stSchoolAddressInput" class="block text-xs font-semibold text-slate-700 mb-1">School Address <span class="text-rose-500">*</span></label>
            <input id="stSchoolAddressInput" type="text" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div>
            <label for="stSchoolEmailInput" class="block text-xs font-semibold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
            <input id="stSchoolEmailInput" type="email" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div>
            <label for="stSchoolMobileInput" class="block text-xs font-semibold text-slate-700 mb-1">School Mobile <span class="text-rose-500">*</span></label>
            <input id="stSchoolMobileInput" type="tel" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div class="sm:col-span-2">
            <label for="stSchoolUserNameInput" class="block text-xs font-semibold text-slate-700 mb-1">User Name <span class="text-rose-500">*</span></label>
            <input id="stSchoolUserNameInput" type="text" class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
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

<!-- Book Call Modal ("Are you sure?" + Book Now / Cancel) -->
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

<?php if ($isSuperAdmin): ?>
  <!-- Add Stage Modal (Super Admin Only) -->
  <div id="addStageModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-sm p-5 space-y-4">
      <div class="flex items-center justify-between">
        <h3 class="text-base font-bold text-slate-900">Add Navbar Stage</h3>
        <button id="closeAddStageBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <form id="addStageForm" class="space-y-3.5">
        <div>
          <label for="newStageNameInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Stage / Category Name <span class="text-rose-500">*</span></label>
          <input id="newStageNameInput" type="text" required placeholder="e.g. 7 Days Por Call" class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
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

  <!-- Add User Modal (Super Admin Only) -->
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
          <input id="newUserNameInput" type="text" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
          <input id="newUserEmailInput" type="email" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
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

  <!-- Per-Lead History Modal (Super Admin Three-Dot) -->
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