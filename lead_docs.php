<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LeadFlow BD - সম্পূর্ণ Documentation</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    html { scroll-behavior: smooth; }
    body { font-family: 'Hind Siliguri', 'Inter', sans-serif; }
    .doc-section { scroll-margin-top: 90px; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
  <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
      <div class="flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-sm font-bold text-white">LF</div>
        <div>
          <h1 class="text-base font-bold text-slate-950 sm:text-lg">LeadFlow BD Documentation</h1>
          <p class="text-xs text-slate-500">Lead, Call এবং Team Management Software</p>
        </div>
      </div>
      <button type="button" onclick="window.print()" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-100">
        Print / PDF
      </button>
    </div>
  </header>

  <main class="mx-auto grid max-w-7xl gap-6 px-4 py-6 sm:px-6 lg:grid-cols-[240px_minmax(0,1fr)]">
    <aside class="hidden lg:block">
      <nav class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-4 text-sm shadow-sm">
        <h2 class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">বিষয়সূচি</h2>
        <div class="space-y-1">
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#overview">১. সফটওয়্যারের পরিচিতি</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#tech">২. প্রযুক্তি ও ফাইল কাঠামো</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#setup">৩. ইনস্টল ও চালু করা</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#database">৪. Database ও Table</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#roles">৫. ইউজার ও Permission</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#pages">৬. পেজ ও ফিচার</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#lead-workflow">৭. Lead-এর কাজের ধাপ</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#stages">৮. Stage / Category</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#api">৯. API Documentation</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#uploads">১০. ছবি ও Upload</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#logs">১১. History ও Activity</a>
          <a class="block rounded-lg px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700" href="#troubleshooting">১২. সমস্যা সমাধান</a>
        </div>
      </nav>
    </aside>

    <article class="space-y-5">
      <section id="overview" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">১. সফটওয়্যারের পরিচিতি</h2>
        <p class="mt-3 leading-7 text-slate-600">
          LeadFlow BD একটি team-based customer lead এবং call management application। এটি ব্যবহার করে নতুন lead রাখা,
          lead-কে sales pipeline-এর stage-এ সরানো, পরবর্তী call date নির্ধারণ, একাধিক team member-এর মধ্যে call booking lock,
          school/software development তথ্য রাখা, installment/payment charge দেখা এবং team activity audit করা যায়।
        </p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
          <div class="rounded-xl border border-indigo-100 bg-indigo-50 p-4"><b>Lead Management</b><p class="mt-1 text-xs text-slate-600">Create, edit, delete ও search</p></div>
          <div class="rounded-xl border border-amber-100 bg-amber-50 p-4"><b>Call Tracking</b><p class="mt-1 text-xs text-slate-600">Date, status ও call count</p></div>
          <div class="rounded-xl border border-teal-100 bg-teal-50 p-4"><b>Booking Lock</b><p class="mt-1 text-xs text-slate-600">কারও হাতে কোন lead আছে</p></div>
          <div class="rounded-xl border border-rose-100 bg-rose-50 p-4"><b>Admin Report</b><p class="mt-1 text-xs text-slate-600">Performance ও activity log</p></div>
        </div>
      </section>

      <section id="tech" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">২. প্রযুক্তি ও ফাইল কাঠামো</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
          <div>
            <h3 class="font-bold text-slate-900">ব্যবহৃত প্রযুক্তি</h3>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm leading-6 text-slate-600">
              <li><b>Backend:</b> Native PHP, PDO এবং PHP Sessions</li>
              <li><b>Database:</b> MySQL / MariaDB</li>
              <li><b>Frontend:</b> HTML, CSS, JavaScript এবং Tailwind CDN</li>
              <li><b>Icon:</b> Lucide Icon CDN</li>
              <li><b>Recommended server:</b> XAMPP / Apache + MySQL</li>
            </ul>
          </div>
          <div>
            <h3 class="font-bold text-slate-900">গুরুত্বপূর্ণ ফাইল</h3>
            <ul class="mt-2 space-y-1 text-sm text-slate-600">
              <li><code>config.php</code> - database এবং session helpers</li>
              <li><code>api.php</code> - lead/user/stage/action API</li>
              <li><code>index.php</code> - মূল dashboard</li>
              <li><code>assets/leadflow.js</code> - dashboard UI ও API calls</li>
              <li><code>includes/</code> - navbar, drawer এবং modal HTML</li>
            </ul>
          </div>
        </div>
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
          <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">ফাইল</th><th class="px-4 py-3">কাজ</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
              <tr><td class="px-4 py-3 font-mono text-xs">login.php</td><td class="px-4 py-3">Email/password দিয়ে login এবং session তৈরি</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">register.php</td><td class="px-4 py-3">নতুন account তৈরি করার পুরনো/self-registration screen</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">all_leads.php</td><td class="px-4 py-3">সব stage-এর lead-এর আলাদা তালিকা ও edit/delete</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">profile.php</td><td class="px-4 py-3">Avatar এবং password পরিবর্তন</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">user_panel.php</td><td class="px-4 py-3">Super Admin performance এবং lead history panel</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">user_controll.php</td><td class="px-4 py-3">Super Admin user create/update/delete control</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">logout.php</td><td class="px-4 py-3">Session clear করে login page-এ পাঠায়</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <section id="setup" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">৩. ইনস্টল ও চালু করার নিয়ম</h2>
        <ol class="mt-4 list-decimal space-y-3 pl-5 leading-7 text-sm text-slate-600">
          <li>XAMPP চালু করে <b>Apache</b> এবং <b>MySQL</b> Start করুন।</li>
          <li>Project folderটি <code>C:\xampp\htdocs\Lead</code>-এ রাখুন অথবা Apache থেকে এই folder serve করুন।</li>
          <li>phpMyAdmin দিয়ে <code>leadflow_bd</code> নামে MySQL database তৈরি করুন। প্রয়োজনীয় table SQL দিয়ে তৈরি/ইমপোর্ট করুন।</li>
          <li><code>config.php</code>-এর database host, name, username ও password পরিবেশ অনুযায়ী পরিবর্তন করুন। ডিফল্ট host <code>127.0.0.1</code>, database <code>leadflow_bd</code>, user <code>root</code>, password খালি।</li>
          <li>Browser থেকে <code>http://localhost/Lead/login.php</code> খুলুন। প্রথম লগইন <code>register.php</code> বা Super Admin-এর user create screen দিয়ে account বানিয়ে নেওয়া যেতে পারে।</li>
        </ol>
        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
          <b>গুরুত্বপূর্ণ:</b> এই project ফাইলটির CDN ব্যবহার করে Tailwind, Lucide এবং Google Font load করে। Device Internet ছাড়া হলে layout/icons/fonts পুরোপুরি নাও দেখা যেতে পারে।
        </div>
      </section>

      <section id="database" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">৪. Database ও Table</h2>
        <p class="mt-2 text-sm text-slate-600">Database name: <code>leadflow_bd</code>। application-এর কোডে নিচের tableগুলো ব্যবহার হয়েছে।</p>
        <div class="mt-4 grid gap-3 md:grid-cols-2">
          <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="font-bold">users</h3>
            <p class="mt-1 text-xs leading-6 text-slate-600">id, name, email, password_hash, role, avatar_path, created_at</p>
          </div>
          <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="font-bold">leads</h3>
            <p class="mt-1 text-xs leading-6 text-slate-600">id, mobile, district, software_id, category, call_date, call_status, call_count, booked_by, booked_by_user_id, last_updated_by, installation_charge, monthly_charge, notes, is_emergency, created_by_name, created_at, updated_at</p>
          </div>
          <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="font-bold">school_info</h3>
            <p class="mt-1 text-xs leading-6 text-slate-600">lead_id, logo_path, school_name, school_address, email, mobile, user_name</p>
          </div>
          <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="font-bold">custom_stages</h3>
            <p class="mt-1 text-xs leading-6 text-slate-600">id, stage_key, label, short_desc, auto_days, icon, color, created_by</p>
          </div>
          <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="font-bold">lead_history</h3>
            <p class="mt-1 text-xs leading-6 text-slate-600">id, lead_id, action_type, description, actor_name, actor_role, created_at</p>
          </div>
          <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="font-bold">user_activity_logs</h3>
            <p class="mt-1 text-xs leading-6 text-slate-600">id, user_id, user_name, user_role, action_type, details, created_at</p>
          </div>
        </div>
      </section>

      <section id="roles" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">৫. ইউজার ও Permission</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
          <div class="rounded-xl border border-indigo-200 bg-indigo-50/60 p-5">
            <h3 class="font-bold text-indigo-950">General Admin</h3>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-slate-700">
              <li>Lead দেখবে, create/edit করতে পারবে।</li>
              <li>Stage change, emergency এবং call status পরিবর্তন করবে।</li>
              <li>Lead call lock করতে ও release করতে পারবে।</li>
              <li>নিজের profile picture ও password পরিবর্তন করবে।</li>
              <li>Lead delete এবং অন্য ইউজার ম্যানেজ করতে পারবে না।</li>
            </ul>
          </div>
          <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-5">
            <h3 class="font-bold text-amber-950">Super Admin</h3>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-slate-700">
              <li>General Admin-এর সব permission পাবে।</li>
              <li>Lead delete করতে পারবে।</li>
              <li>User create, edit, role/password update ও delete করতে পারবে।</li>
              <li>Custom stage যোগ করতে পারবে।</li>
              <li>User performance, paid amount, booking এবং activity log দেখতে পারবে।</li>
            </ul>
          </div>
        </div>
      </section>

      <section id="pages" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">৬. পেজ ও ফিচারের ব্যবহার</h2>
        <div class="mt-4 space-y-4 text-sm text-slate-700">
          <div><b>Dashboard (index.php):</b> Stage-এর lead card/table, KPI, emergency/time-over banner, district/software/status filter এবং per-day call panel দেখায়।</div>
          <div><b>All Leads (all_leads.php):</b> সব lead একসাথে দেখে text ও stage filter করা যায়। এখানে lead edit এবং Super Admin হলে delete করা যায়।</div>
          <div><b>User Panel:</b> Paid school count, paid amount, Nibe Na count, active/total booking এবং stage move count summary দেয়। Recent logs ও lead history lookupও এখানে আছে।</div>
          <div><b>User Control:</b> Super Admin user-এর name, email, password ও role add/edit/delete করে। নিজের active account delete করতে পারে না।</div>
          <div><b>Profile:</b> Header profile picture upload এবং বর্তমান password যাচাই করে নতুন password সেট করা যায়। Picture সর্বোচ্চ 2 MB এবং JPG/PNG/WEBP/GIF গ্রহণযোগ্য।</div>
        </div>
      </section>

      <section id="lead-workflow" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">৭. Lead-এর কাজের ধাপ</h2>
        <ol class="mt-4 space-y-3 text-sm text-slate-700">
          <li class="rounded-xl border border-slate-200 p-4"><b>১. Lead তৈরি:</b> Dashboard-এর Add Lead বা stage-এর “Add to this stage” থেকে mobile number, district, software ID, stage, charge, call date, call status, notes ও emergency দেওয়া হয়। Mobile number ছাড়া lead save হবে না।</li>
          <li class="rounded-xl border border-slate-200 p-4"><b>২. Lead দেখুন:</b> Search global বা stage-specific হতে পারে। District, Software ID এবং Call Status filter আলাদাভাবে ব্যবহার করা যায়।</li>
          <li class="rounded-xl border border-slate-200 p-4"><b>৩. Call booking:</b> “Book Number” click করলে lead-টি বর্তমান user-এর নামে lock হবে। অন্য user সেই lead দেখে booked by current user-এর নাম দেখতে পাবে। Release করলে lock খুলে যায়।</li>
          <li class="rounded-xl border border-slate-200 p-4"><b>৪. Call status:</b> Pending বা Called/Done পরিবর্তন করা যায়। Called হলে call_count বাড়ে এবং history/activity log তৈরি হয়।</li>
          <li class="rounded-xl border border-slate-200 p-4"><b>৫. Stage change:</b> Select থেকে নতুন stage বেছে নিতে হবে। Confirmation modal-এ stage change করা user-এর name দেওয়ার পর history-তে save হবে।</li>
          <li class="rounded-xl border border-slate-200 p-4"><b>৬. Emergency:</b> Emergency tag on করলে Emergency Call banner/section-এ lead priority হিসেবে দেখা যেতে পারে।</li>
          <li class="rounded-xl border border-slate-200 p-4"><b>৭. Edit ও delete:</b> Edit সাধারণত সব authenticated user করতে পারে। Delete শুধু Super Admin-এর জন্য সীমাবদ্ধ।</li>
        </ol>
      </section>

      <section id="stages" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">৮. Stage / Category</h2>
        <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200">
          <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Stage ID</th><th class="px-4 py-3">Display Name</th><th class="px-4 py-3">স্বয়ংক্রিয় call interval</th></tr></thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
              <tr><td class="px-4 py-3 font-mono text-xs">call_again</td><td class="px-4 py-3">Call Again</td><td class="px-4 py-3">৩ দিন</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">higher_prob_2days</td><td class="px-4 py-3">Higher Probability</td><td class="px-4 py-3">২ দিন</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">95_sure</td><td class="px-4 py-3">95% Sure</td><td class="px-4 py-3">২ দিন</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">software_making</td><td class="px-4 py-3">Software Making</td><td class="px-4 py-3">Manual; school info required</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">software_training_per_day</td><td class="px-4 py-3">Software Training Per Day</td><td class="px-4 py-3">০ দিন / daily</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">install_charge</td><td class="px-4 py-3">Install Charge</td><td class="px-4 py-3">Manual</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">paid</td><td class="px-4 py-3">Paid</td><td class="px-4 py-3">২ দিন</td></tr>
              <tr><td class="px-4 py-3 font-mono text-xs">nibe_na</td><td class="px-4 py-3">Nibe Na</td><td class="px-4 py-3">Inactive / no active category</td></tr>
            </tbody>
          </table>
        </div>
        <p class="mt-4 text-sm leading-6 text-slate-600">Super Admin নতুন custom stage যোগ করতে পারে। Custom stage-এর জন্য নাম, auto call দিন, icon ও color theme দেওয়া যায়।</p>
      </section>

      <section id="api" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">৯. API Documentation</h2>
        <p class="mt-2 text-sm text-slate-600"><code>api.php</code> session authenticated JSON API। সব POST request-এর <code>Content-Type: application/json</code> এবং JSON body-তে <code>action</code> থাকতে হবে।</p>
        <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200">
          <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Method</th><th class="px-4 py-3">Action</th><th class="px-4 py-3">কাজ / Permission</th></tr></thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
              <tr><td class="px-4 py-3">GET</td><td class="px-4 py-3 font-mono text-xs">-</td><td class="px-4 py-3">Leads, custom stages এবং current user load; Super Admin হলে reportও</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">save_lead</td><td class="px-4 py-3">Lead create/edit</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">delete_lead</td><td class="px-4 py-3">Lead delete; Super Admin only</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">change_stage</td><td class="px-4 py-3">Lead-এর stage move ও history save</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">book_call</td><td class="px-4 py-3">Call lock/book অথবা release</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">toggle_emergency</td><td class="px-4 py-3">Emergency tag on/off</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">toggle_status</td><td class="px-4 py-3">Call status ও call count update</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">get_lead_history</td><td class="px-4 py-3">Lead এবং chronological history</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">add_stage</td><td class="px-4 py-3">Custom stage তৈরি</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">get_users</td><td class="px-4 py-3">User list; Super Admin only</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">create_user</td><td class="px-4 py-3">নতুন user; Super Admin only</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">update_user</td><td class="px-4 py-3">User name/email/role/password update; Super Admin only</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">delete_user</td><td class="px-4 py-3">User delete; Super Admin only; নিজের account নয়</td></tr>
              <tr><td class="px-4 py-3">POST</td><td class="px-4 py-3 font-mono text-xs">change_password</td><td class="px-4 py-3">Current password যাচাই করে নতুন password set</td></tr>
            </tbody>
          </table>
        </div>
        <div class="mt-4 grid gap-3 md:grid-cols-3">
          <div class="rounded-xl bg-slate-100 p-4 text-xs"><b>401 Unauthorized</b><p class="mt-1">Session/login নেই</p></div>
          <div class="rounded-xl bg-slate-100 p-4 text-xs"><b>400 Bad Request</b><p class="mt-1">Payload বা required field ভুল</p></div>
          <div class="rounded-xl bg-slate-100 p-4 text-xs"><b>403 Forbidden</b><p class="mt-1">Super Admin-required action</p></div>
        </div>
      </section>

      <section id="uploads" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">১০. ছবি ও Upload</h2>
        <div class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
          <p><b>School logo:</b> Lead software_making stage হলে logo সহ school name, address, email, mobile ও username save করা যায়। Logo base64 data থেকে server-side PNG/JPG/WEBP/GIF file হিসেবে <code>uploads/logos/</code>-তে save হয়।</p>
          <p><b>Profile picture:</b> <code>profile.php</code> মাধ্যমে <code>uploads/avatars/</code>-তে save হয়। অনুমোদিত format JPG, PNG, WEBP, GIF এবং সর্বোচ্চ 2 MB।</p>
          <p><b>Storage permission:</b> XAMPP-এ এই folders-এর write permission না থাকলে logo/avatar সেভ হবে না। Upload folder না থাকলে PHP code directory create করার চেষ্টা করে।</p>
        </div>
      </section>

      <section id="logs" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">১১. History ও Activity Log</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
          <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="font-bold">Lead History</h3>
            <p class="mt-2 text-sm leading-6 text-slate-600">প্রতি lead-এর create/edit/stage change/book/unbook/emergency/call status action সংরক্ষিত হয়। এতে action, description, actor name ও role থাকে। Lead history Lead ID দিয়ে পাওয়া যায়।</p>
          </div>
          <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="font-bold">User Activity Log</h3>
            <p class="mt-2 text-sm leading-6 text-slate-600">Login, create/edit/delete lead, stage move, booking, emergency, call status, user management এবং password/avatar change-এর event সংরক্ষিত হয়। Super Admin recent 100 log দেখতে পারে।</p>
          </div>
        </div>
      </section>

      <section id="troubleshooting" class="doc-section rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold text-slate-950">১২. সমস্যা সমাধান</h2>
        <div class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
          <div><b>Database connection failed:</b> XAMPP MySQL চালু আছে কি না, database name ও <code>config.php</code>-এর credentials ঠিক আছে কি না পরীক্ষা করুন।</div>
          <div><b>401 Unauthorized:</b> Session expire হয়েছে। আবার <code>login.php</code> দিয়ে login করুন।</div>
          <div><b>403 on delete/user control:</b> বর্তমান account Super Admin role-এ আছে কি না পরীক্ষা করুন।</div>
          <div><b>Lead save হচ্ছে না:</b> Mobile number, required charges এবং software_making-এর school fields সব পূরণ আছে কি না দেখুন। Browser Network tab-এর API response পড়ুন।</div>
          <div><b>Image save হচ্ছে না:</b> <code>uploads/logos</code>, <code>uploads/avatars</code> এবং parent folder writable কি না দেখে নিন। Profile image 2 MB-এর বেশি হলে সেলেক্ট নয়।</div>
          <div><b>Icon/layout নাও থাকতে পারে:</b> Internet আছে কি না এবং Tailwind/Lucide CDN load হচ্ছে কি না চেক করুন।</div>
          <div><b>Register redirect:</b> <code>register.php</code>-এর পুরনো redirect হয়ত <code>lead.php</code>-এর দিকে নির্দেশ করে, যা repository-তে নেই। মূল application entry point <code>index.php</code>। নতুন account সাধারণত Super Admin-এর User Control থেকে তৈরি করাই নিরাপদ।</div>
        </div>
      </section>

      <footer class="pb-8 pt-2 text-center text-xs text-slate-400">
        LeadFlow BD | Application Documentation
      </footer>
    </article>
  </main>
</body>
</html>
