<?php
require_once __DIR__ . '/config.php';
require_login_page();

$userId = (int)$_SESSION['user_id'];
$isSuperAdmin = is_super_admin();
$showAddLeadBtn = false;

$stmt = $pdo->prepare("SELECT id, name, email, role, avatar_path, created_at FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$userId]);
$user = $stmt->fetch();
if (!$user) {
    header('Location: logout.php');
    exit;
}

$_SESSION['user_avatar'] = $user['avatar_path'] ?? '';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formAction = $_POST['form_action'] ?? '';

    if ($formAction === 'upload_avatar') {
        if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['avatar']['tmp_name'];
            $mime = mime_content_type($tmp) ?: '';
            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
                'image/gif'  => 'gif',
            ];
            if (!isset($allowed[$mime])) {
                $error = 'শুধুমাত্র JPG, PNG, WEBP বা GIF ছবি আপলোড করা যাবে।';
            } elseif ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
                $error = 'ছবির সাইজ ২ MB-এর কম হতে হবে।';
            } else {
                $dir = __DIR__ . '/uploads/avatars';
                if (!is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                $filename = 'user_' . $userId . '_' . time() . '.' . $allowed[$mime];
                $dest = $dir . '/' . $filename;
                if (move_uploaded_file($tmp, $dest)) {
                    $relPath = 'uploads/avatars/' . $filename;
                    $upd = $pdo->prepare("UPDATE users SET avatar_path = ? WHERE id = ?");
                    $upd->execute([$relPath, $userId]);
                    $user['avatar_path'] = $relPath;
                    $_SESSION['user_avatar'] = $relPath;
                    log_user_activity($pdo, 'update_avatar', 'Updated header profile picture');
                    $message = 'Header profile picture সফলভাবে সেট হয়েছে।';
                } else {
                    $error = 'ছবি সেভ করা যায়নি। ফোল্ডার পারমিশন চেক করুন।';
                }
            }
        } else {
            $error = 'অনুগ্রহ করে একটি ছবি সিলেক্ট করুন।';
        }
    } elseif ($formAction === 'change_password') {
        $currentPass = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        $pStmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ? LIMIT 1");
        $pStmt->execute([$userId]);
        $hashRow = $pStmt->fetch();

        if (!$hashRow || !password_verify($currentPass, $hashRow['password_hash'])) {
            $error = 'বর্তমান পাসওয়ার্ড সঠিক নয়।';
        } elseif (strlen($newPass) < 6) {
            $error = 'নতুন পাসওয়ার্ড অন্তত ৬ অক্ষরের হতে হবে।';
        } elseif ($newPass !== $confirmPass) {
            $error = 'New Password এবং Confirm Password মেলেনি।';
        } else {
            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $upd->execute([$newHash, $userId]);
            log_user_activity($pdo, 'change_password', 'Changed password from Profile page');
            $message = 'পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে।';
        }
    }
}

$avatarSrc = !empty($user['avatar_path']) ? htmlspecialchars($user['avatar_path']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profile — LeadFlow BD</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>body { font-family: 'Inter', system-ui, sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">
  <?php require_once __DIR__ . '/includes/header_drawers.php'; ?>

  <main class="max-w-3xl mx-auto px-4 sm:px-6 py-6 space-y-5">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Account Profile</h2>
        <p class="text-xs text-slate-500">Header profile picture ও password এখান থেকে ম্যানেজ করুন</p>
      </div>
      <a href="index.php" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
        <span>Back to Dashboard</span>
      </a>
    </div>

    <?php if ($message !== ''): ?>
      <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
      <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <!-- Profile Info & Header Picture -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
      <div class="flex flex-col sm:flex-row sm:items-center gap-4 border-b border-slate-100 pb-5">
        <?php if ($avatarSrc !== ''): ?>
          <img id="profilePreviewImg" src="<?= $avatarSrc ?>" alt="Profile Picture"
            class="w-20 h-20 rounded-2xl object-cover border border-slate-200 shrink-0" />
        <?php else: ?>
          <div class="w-20 h-20 rounded-2xl bg-indigo-600 text-white text-2xl font-extrabold flex items-center justify-center shrink-0">
            <?= strtoupper(substr($user['name'], 0, 1)) ?>
          </div>
        <?php endif; ?>

        <div class="space-y-1">
          <h3 class="text-base font-bold text-slate-900"><?= htmlspecialchars($user['name']) ?></h3>
          <p class="text-xs text-slate-500"><?= htmlspecialchars($user['email']) ?></p>
          <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $isSuperAdmin ? 'bg-amber-100 text-amber-800' : 'bg-indigo-50 text-indigo-700' ?>">
            <?= $isSuperAdmin ? 'Super Admin' : 'General Admin' ?>
          </span>
        </div>
      </div>

      <form method="POST" enctype="multipart/form-data" class="space-y-3">
        <input type="hidden" name="form_action" value="upload_avatar" />
        <label class="block text-xs font-bold text-slate-700">Set / Change Header Profile Picture</label>
        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
          <input type="file" name="avatar" accept="image/*" required
            class="text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer" />
          <button type="submit"
            class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition shrink-0">
            Save Header Picture
          </button>
        </div>
      </form>
    </section>

    <!-- Change Password -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-4">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="text-sm font-bold text-slate-900">Change Password</h3>
          <p class="text-xs text-slate-500">আপনার অ্যাকাউন্টের পাসওয়ার্ড আপডেট করুন</p>
        </div>
        <button id="togglePassFormBtn" type="button"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition">
          <i data-lucide="key-round" class="w-3.5 h-3.5"></i>
          <span>Change Password</span>
        </button>
      </div>

      <form id="profilePassForm" method="POST" class="space-y-3.5 pt-2 border-t border-slate-100">
        <input type="hidden" name="form_action" value="change_password" />
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Current Password</label>
          <input type="password" name="current_password" required
            class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">New Password (min 6 chars)</label>
            <input type="password" name="new_password" required minlength="6"
              class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Confirm New Password</label>
            <input type="password" name="confirm_password" required minlength="6"
              class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500" />
          </div>
        </div>
        <div class="flex justify-end">
          <button type="submit"
            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition">
            Update Password
          </button>
        </div>
      </form>
    </section>
  </main>

  <script>
    (function () {
      const leftDrawer = document.getElementById('leftDrawer');
      const leftBackdrop = document.getElementById('leftDrawerBackdrop');
      const rightDrawer = document.getElementById('rightDrawer');
      const rightBackdrop = document.getElementById('rightDrawerBackdrop');

      function openLeft() { leftDrawer.classList.remove('hidden'); leftBackdrop.classList.remove('hidden'); }
      function closeLeft() { leftDrawer.classList.add('hidden'); leftBackdrop.classList.add('hidden'); }
      function openRight() { rightDrawer.classList.remove('hidden'); rightBackdrop.classList.remove('hidden'); }
      function closeRight() { rightDrawer.classList.add('hidden'); rightBackdrop.classList.add('hidden'); }

      document.getElementById('openLeftDrawerBtn').addEventListener('click', openLeft);
      document.getElementById('closeLeftDrawerBtn').addEventListener('click', closeLeft);
      leftBackdrop.addEventListener('click', closeLeft);

      const openRightBtn = document.getElementById('openRightDrawerBtn');
      if (openRightBtn) {
        openRightBtn.addEventListener('click', openRight);
        document.getElementById('closeRightDrawerBtn').addEventListener('click', closeRight);
        rightBackdrop.addEventListener('click', closeRight);
      }

      const drawerSuperBtn = document.getElementById('drawerSuperPanelBtn');
      if (drawerSuperBtn) {
        drawerSuperBtn.addEventListener('click', () => {
          window.location.href = 'index.php?super_panel=1';
        });
      }

      document.getElementById('togglePassFormBtn').addEventListener('click', () => {
        document.getElementById('profilePassForm').classList.toggle('hidden');
      });

      if (window.lucide) lucide.createIcons();
    })();
  </script>
</body>
</html>