<?php
require_once __DIR__ . '/config.php';
require_login_api();

header('Content-Type: application/json; charset=utf-8');

function json_out(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function save_data_uri_logo(string $dataUri, string $leadId, string $existingPath = ''): string {
    if ($dataUri === '' || !str_starts_with($dataUri, 'data:image/')) {
        return $existingPath;
    }
    if (!preg_match('#^data:image/(png|jpeg|jpg|webp|gif);base64,#i', $dataUri, $m)) {
        return $existingPath;
    }
    $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
    $raw = base64_decode(substr($dataUri, strpos($dataUri, ',') + 1), true);
    if ($raw === false) {
        return $existingPath;
    }

    $dir = __DIR__ . '/uploads/logos';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $filename = preg_replace('/[^a-zA-Z0-9_-]/', '', $leadId) . '_' . time() . '.' . $ext;
    $fullPath = $dir . '/' . $filename;
    if (file_put_contents($fullPath, $raw) !== false) {
        return 'uploads/logos/' . $filename;
    }
    return $existingPath;
}

function fetch_all_leads(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT l.*,
               s.logo_path, s.school_name, s.school_address,
               s.email AS school_email, s.mobile AS school_mobile, s.user_name AS school_user_name
        FROM leads l
        LEFT JOIN school_info s ON s.lead_id = l.id
        ORDER BY l.updated_at DESC
    ");
    $rows = $stmt->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $schoolInfo = null;
        if (!empty($r['school_name'])) {
            $logoUrl = '';
            if (!empty($r['logo_path'])) {
                $full = __DIR__ . '/' . ltrim($r['logo_path'], '/');
                if (is_file($full)) {
                    $mime = mime_content_type($full) ?: 'image/png';
                    $logoUrl = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($full));
                }
            }
            $schoolInfo = [
                'logoDataUrl'   => $logoUrl,
                'logoPath'      => $r['logo_path'] ?? '',
                'schoolName'    => $r['school_name'],
                'schoolAddress' => $r['school_address'],
                'email'         => $r['school_email'],
                'mobile'        => $r['school_mobile'],
                'userName'      => $r['school_user_name'],
            ];
        }
        $out[] = [
            'id'                  => $r['id'],
            'mobile'              => $r['mobile'] ?? '',
            'district'            => $r['district'] ?? '',
            'softwareId'          => $r['software_id'] ?? '',
            'category'            => $r['category'] ?? 'call_again',
            'callDate'            => $r['call_date'] ?? '',
            'callStatus'          => $r['call_status'] ?? 'pending',
            'callCount'           => (int)($r['call_count'] ?? 0),
            'bookedBy'            => $r['booked_by'] ?? '',
            'bookedByUserId'      => $r['booked_by_user_id'] !== null ? (int)$r['booked_by_user_id'] : null,
            'lastUpdatedBy'       => $r['last_updated_by'] ?? '',
            'installationCharge'  => (float)($r['installation_charge'] ?? 0),
            'monthlyCharge'       => (float)($r['monthly_charge'] ?? 0),
            'notes'               => $r['notes'] ?? '',
            'isEmergency'         => (bool)$r['is_emergency'],
            'createdByName'       => $r['created_by_name'] ?? '',
            'createdAt'           => $r['created_at'] ?? '',
            'schoolInfo'          => $schoolInfo,
        ];
    }
    return $out;
}

function fetch_custom_stages(PDO $pdo): array {
    $stmt = $pdo->query("SELECT stage_key, label, short_desc, auto_days, icon, color FROM custom_stages ORDER BY id ASC");
    $rows = $stmt->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $out[] = [
            'id'        => $r['stage_key'],
            'label'     => $r['label'],
            'shortDesc' => $r['short_desc'] ?? 'Custom stage',
            'autoDays'  => $r['auto_days'] !== null ? (int)$r['auto_days'] : null,
            'icon'      => $r['icon'] ?: 'folder-kanban',
            'color'     => $r['color'] ?: 'indigo',
        ];
    }
    return $out;
}

function fetch_super_admin_report(PDO $pdo): array {
    $usersStmt = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY id ASC");
    $users = $usersStmt->fetchAll();

    $leadsStmt = $pdo->query("SELECT id, mobile, software_id, category, booked_by, booked_by_user_id, last_updated_by, created_by_name, installation_charge, monthly_charge FROM leads");
    $leads = $leadsStmt->fetchAll();

    $logsStmt = $pdo->query("SELECT id, user_name, user_role, action_type, details, created_at FROM user_activity_logs ORDER BY id DESC LIMIT 100");
    $logs = $logsStmt->fetchAll();

    $summaryByUser = [];
    foreach ($users as $u) {
        $summaryByUser[$u['id']] = [
            'id' => (int)$u['id'],
            'name' => $u['name'],
            'email' => $u['email'],
            'role' => $u['role'],
            'paidSchoolsCount' => 0,
            'paidAmountTotal' => 0.0,
            'nibeNaCount' => 0,
            'totalBookedCount' => 0,
            'activeBookedCount' => 0,
            'stageMovesCount' => 0,
        ];
    }

    // Count stage moves from lead_history
    $histStmt = $pdo->query("SELECT actor_name, COUNT(*) AS cnt FROM lead_history WHERE action_type = 'stage_change' GROUP BY actor_name");
    $movesByActor = [];
    foreach ($histStmt->fetchAll() as $h) {
        $movesByActor[strtolower(trim($h['actor_name']))] = (int)$h['cnt'];
    }

    foreach ($leads as $l) {
        $cat = $l['category'];
        $inst = (float)($l['installation_charge'] ?? 0);
        $mon = (float)($l['monthly_charge'] ?? 0);
        $charge = $inst + $mon;

        $updaterKey = strtolower(trim($l['last_updated_by'] ?: $l['created_by_name']));
        foreach ($summaryByUser as &$su) {
            if (strtolower(trim($su['name'])) === $updaterKey) {
                if ($cat === 'paid') {
                    $su['paidSchoolsCount'] += 1;
                    $su['paidAmountTotal'] += $charge;
                } elseif ($cat === 'nibe_na') {
                    $su['nibeNaCount'] += 1;
                }
            }
            if (!empty($l['booked_by_user_id']) && (int)$l['booked_by_user_id'] === $su['id']) {
                $su['activeBookedCount'] += 1;
            } elseif (!empty($l['booked_by']) && strtolower(trim($l['booked_by'])) === strtolower(trim($su['name']))) {
                $su['activeBookedCount'] += 1;
            }
        }
        unset($su);
    }

    // Total booked count from lead_history / activity logs
    $bookHistStmt = $pdo->query("SELECT actor_name, COUNT(*) AS cnt FROM lead_history WHERE action_type = 'book_call' GROUP BY actor_name");
    $bookedByActor = [];
    foreach ($bookHistStmt->fetchAll() as $b) {
        $bookedByActor[strtolower(trim($b['actor_name']))] = (int)$b['cnt'];
    }

    foreach ($summaryByUser as &$su) {
        $k = strtolower(trim($su['name']));
        $su['stageMovesCount'] = $movesByActor[$k] ?? 0;
        $su['totalBookedCount'] = max($su['activeBookedCount'], $bookedByActor[$k] ?? 0);
    }
    unset($su);

    return [
        'users' => array_values($summaryByUser),
        'logs'  => $logs,
    ];
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $payload = [
        'ok'           => true,
        'leads'        => fetch_all_leads($pdo),
        'customStages' => fetch_custom_stages($pdo),
        'currentUser'  => [
            'id'   => (int)$_SESSION['user_id'],
            'name' => $_SESSION['user_name'] ?? '',
            'role' => $_SESSION['user_role'] ?? 'general_admin',
        ],
    ];
    if (is_super_admin()) {
        $payload['superAdmin'] = fetch_super_admin_report($pdo);
    }
    json_out($payload);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    json_out(['ok' => false, 'error' => 'Invalid JSON payload'], 400);
}

$action = $input['action'] ?? '';
$actorName = $_SESSION['user_name'] ?? 'Team';

try {
    if ($action === 'get_user_metric_details') {
        if (!is_super_admin()) {
            json_out(['ok' => false, 'error' => 'Only Super Admin can view user metric details'], 403);
        }

        $userId = (int)($input['userId'] ?? 0);
        $metric = trim($input['metric'] ?? '');
        if ($userId <= 0) {
            json_out(['ok' => false, 'error' => 'Valid user ID required'], 400);
        }

        $userStmt = $pdo->prepare("SELECT id, name FROM users WHERE id = ? LIMIT 1");
        $userStmt->execute([$userId]);
        $user = $userStmt->fetch();
        if (!$user) {
            json_out(['ok' => false, 'error' => 'User not found'], 404);
        }

        $leadSelect = "
            SELECT l.id, l.mobile, l.district, l.software_id, l.category,
                   l.installation_charge, l.monthly_charge, l.call_date, l.updated_at,
                   s.school_name
            FROM leads l
            LEFT JOIN school_info s ON s.lead_id = l.id
        ";

        if ($metric === 'paid_schools' || $metric === 'nibe_na') {
            $category = $metric === 'paid_schools' ? 'paid' : 'nibe_na';
            $stmt = $pdo->prepare($leadSelect . "
                WHERE l.category = ?
                  AND LOWER(TRIM(COALESCE(NULLIF(NULLIF(l.last_updated_by, ''), '0'), l.created_by_name, ''))) = LOWER(TRIM(?))
                ORDER BY l.updated_at DESC
            ");
            $stmt->execute([$category, $user['name']]);
            json_out(['ok' => true, 'user' => $user, 'metric' => $metric, 'leads' => $stmt->fetchAll()]);
        }

        if ($metric === 'booked') {
            $activeStmt = $pdo->prepare($leadSelect . "
                WHERE l.booked_by_user_id = ?
                   OR LOWER(TRIM(COALESCE(l.booked_by, ''))) = LOWER(TRIM(?))
                ORDER BY l.updated_at DESC
            ");
            $activeStmt->execute([$userId, $user['name']]);

            $historyStmt = $pdo->prepare("
                SELECT h.id AS history_id, h.lead_id, h.description, h.actor_role, h.created_at,
                       l.mobile, l.district, l.software_id, s.school_name
                FROM lead_history h
                LEFT JOIN leads l ON l.id = h.lead_id
                LEFT JOIN school_info s ON s.lead_id = h.lead_id
                WHERE h.action_type = 'book_call'
                  AND LOWER(TRIM(h.actor_name)) = LOWER(TRIM(?))
                ORDER BY h.id DESC
            ");
            $historyStmt->execute([$user['name']]);

            json_out([
                'ok' => true,
                'user' => $user,
                'metric' => $metric,
                'activeBookings' => $activeStmt->fetchAll(),
                'bookingHistory' => $historyStmt->fetchAll(),
            ]);
        }

        if ($metric === 'stage_moves') {
            $stmt = $pdo->prepare("
                SELECT h.id AS history_id, h.lead_id, h.description, h.actor_role, h.created_at,
                       l.mobile, l.district, l.software_id, s.school_name
                FROM lead_history h
                LEFT JOIN leads l ON l.id = h.lead_id
                LEFT JOIN school_info s ON s.lead_id = h.lead_id
                WHERE h.action_type = 'stage_change'
                  AND LOWER(TRIM(h.actor_name)) = LOWER(TRIM(?))
                ORDER BY h.id DESC
            ");
            $stmt->execute([$user['name']]);
            json_out(['ok' => true, 'user' => $user, 'metric' => $metric, 'history' => $stmt->fetchAll()]);
        }

        json_out(['ok' => false, 'error' => 'Invalid metric'], 400);
    }

    if ($action === 'delete_lead') {
        if (!is_super_admin()) {
            json_out(['ok' => false, 'error' => 'Only Super Admin can delete leads'], 403);
        }
        $id = trim($input['id'] ?? '');
        if ($id === '') {
            json_out(['ok' => false, 'error' => 'Lead ID required'], 400);
        }
        $mobStmt = $pdo->prepare("SELECT mobile FROM leads WHERE id = ? LIMIT 1");
        $mobStmt->execute([$id]);
        $mob = $mobStmt->fetchColumn() ?: $id;

        $del = $pdo->prepare("DELETE FROM leads WHERE id = ?");
        $del->execute([$id]);
        log_user_activity($pdo, 'delete_lead', "Deleted lead {$mob} ({$id})");

        $out = ['ok' => true, 'leads' => fetch_all_leads($pdo), 'superAdmin' => fetch_super_admin_report($pdo)];
        json_out($out);
    }

    if ($action === 'get_users') {
        if (!is_super_admin()) {
            json_out(['ok' => false, 'error' => 'Only Super Admin can view users'], 403);
        }
        $stmt = $pdo->query("SELECT id, name, email, role, avatar_path, created_at FROM users ORDER BY id ASC");
        json_out(['ok' => true, 'users' => $stmt->fetchAll()]);
    }

    if ($action === 'update_user') {
        if (!is_super_admin()) {
            json_out(['ok' => false, 'error' => 'Only Super Admin can update users'], 403);
        }
        $targetId = (int)($input['id'] ?? 0);
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $role = ($input['role'] ?? 'general_admin') === 'super_admin' ? 'super_admin' : 'general_admin';
        $password = $input['password'] ?? '';

        if ($targetId <= 0 || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_out(['ok' => false, 'error' => 'Valid ID, name and email required'], 400);
        }

        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
        $chk->execute([$email, $targetId]);
        if ($chk->fetch()) {
            json_out(['ok' => false, 'error' => 'Email already used by another user'], 409);
        }

        if ($password !== '') {
            if (strlen($password) < 6) {
                json_out(['ok' => false, 'error' => 'Password must be at least 6 characters'], 400);
            }
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ?, password_hash = ? WHERE id = ?");
            $upd->execute([$name, $email, $role, $hash, $targetId]);
        } else {
            $upd = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
            $upd->execute([$name, $email, $role, $targetId]);
        }

        if ($targetId === (int)$_SESSION['user_id']) {
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = $role;
        }

        log_user_activity($pdo, 'update_user', "Updated user #{$targetId}: {$name} ({$role})");
        $uStmt = $pdo->query("SELECT id, name, email, role, avatar_path, created_at FROM users ORDER BY id ASC");
        json_out(['ok' => true, 'users' => $uStmt->fetchAll()]);
    }

    if ($action === 'delete_user') {
        if (!is_super_admin()) {
            json_out(['ok' => false, 'error' => 'Only Super Admin can delete users'], 403);
        }
        $targetId = (int)($input['id'] ?? 0);
        if ($targetId <= 0) {
            json_out(['ok' => false, 'error' => 'Invalid user ID'], 400);
        }
        if ($targetId === (int)$_SESSION['user_id']) {
            json_out(['ok' => false, 'error' => 'You cannot delete your own active account'], 400);
        }

        $nStmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ? LIMIT 1");
        $nStmt->execute([$targetId]);
        $uRow = $nStmt->fetch();

        $del = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $del->execute([$targetId]);

        log_user_activity($pdo, 'delete_user', "Deleted user #{$targetId} (" . ($uRow['name'] ?? '') . ")");
        $uStmt = $pdo->query("SELECT id, name, email, role, avatar_path, created_at FROM users ORDER BY id ASC");
        json_out(['ok' => true, 'users' => $uStmt->fetchAll()]);
    }
    
    if ($action === 'get_lead_history') {
        $leadId = trim($input['leadId'] ?? '');
        if ($leadId === '') {
            json_out(['ok' => false, 'error' => 'Lead ID required'], 400);
        }
        $leadStmt = $pdo->prepare("SELECT * FROM leads WHERE id = ? LIMIT 1");
        $leadStmt->execute([$leadId]);
        $lead = $leadStmt->fetch();

        $histStmt = $pdo->prepare("SELECT id, action_type, description, actor_name, actor_role, created_at FROM lead_history WHERE lead_id = ? ORDER BY id DESC");
        $histStmt->execute([$leadId]);
        json_out(['ok' => true, 'lead' => $lead, 'history' => $histStmt->fetchAll()]);
    }

    if ($action === 'save_lead') {
        $lead = $input['lead'] ?? [];
        $isEdit = !empty($input['isEdit']);
        $id = trim($lead['id'] ?? '');
        if ($id === '') {
            $id = 'ld_' . round(microtime(true) * 1000);
        }

        $mobile = trim($lead['mobile'] ?? '');
        $instCharge = (float)($lead['installationCharge'] ?? 0);
        $monthlyCharge = (float)($lead['monthlyCharge'] ?? 0);

        if ($mobile === '') {
            json_out(['ok' => false, 'error' => 'Phone number is required'], 400);
        }
        if ($instCharge < 0 || $monthlyCharge < 0) {
            json_out(['ok' => false, 'error' => 'Invalid charge amount'], 400);
        }

        $category = trim($lead['category'] ?? 'call_again');
        $callDate = !empty($lead['callDate']) ? $lead['callDate'] : date('Y-m-d');
        $callStatus = ($lead['callStatus'] ?? 'pending') === 'called' ? 'called' : 'pending';
        $isEmergency = !empty($lead['isEmergency']) ? 1 : 0;

        $pdo->beginTransaction();

        if ($isEdit) {
            $stmt = $pdo->prepare("
                UPDATE leads SET
                    mobile = ?, district = ?, software_id = ?, category = ?,
                    call_date = ?, call_status = ?, installation_charge = ?, monthly_charge = ?,
                    notes = ?, is_emergency = ?, last_updated_by = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $mobile,
                trim($lead['district'] ?? ''),
                trim($lead['softwareId'] ?? ''),
                $category,
                $callDate,
                $callStatus,
                $instCharge,
                $monthlyCharge,
                trim($lead['notes'] ?? ''),
                $isEmergency,
                $actorName,
                $id,
            ]);
            log_lead_history($pdo, $id, 'edit_lead', "Updated lead details ({$mobile}), Stage: {$category}, Call Date: {$callDate}");
            log_user_activity($pdo, 'edit_lead', "Edited lead {$mobile} ({$id})");
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO leads (
                    id, mobile, district, software_id, category,
                    call_date, call_status, call_count, booked_by, booked_by_user_id, last_updated_by,
                    installation_charge, monthly_charge, notes, is_emergency, created_by_name, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, 0, '', NULL, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $id,
                $mobile,
                trim($lead['district'] ?? ''),
                trim($lead['softwareId'] ?? ''),
                $category,
                $callDate,
                $callStatus,
                $actorName,
                $instCharge,
                $monthlyCharge,
                trim($lead['notes'] ?? ''),
                $isEmergency,
                $actorName,
            ]);
            log_lead_history($pdo, $id, 'create_lead', "Added new lead ({$mobile}) in stage {$category}, Call Date: {$callDate}");
            log_user_activity($pdo, 'create_lead', "Added lead {$mobile} in stage {$category}");
        }

        if ($category === 'software_making' && is_array($lead['schoolInfo'] ?? null)) {
            $si = $lead['schoolInfo'];
            $curLogo = $pdo->prepare("SELECT logo_path FROM school_info WHERE lead_id = ?");
            $curLogo->execute([$id]);
            $existingLogo = $curLogo->fetchColumn() ?: '';
            $logoPath = save_data_uri_logo($si['logoDataUrl'] ?? '', $id, $existingLogo);

            $upSchool = $pdo->prepare("
                INSERT INTO school_info (lead_id, logo_path, school_name, school_address, email, mobile, user_name)
                VALUES (?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    logo_path = VALUES(logo_path),
                    school_name = VALUES(school_name),
                    school_address = VALUES(school_address),
                    email = VALUES(email),
                    mobile = VALUES(mobile),
                    user_name = VALUES(user_name)
            ");
            $upSchool->execute([
                $id,
                $logoPath,
                trim($si['schoolName'] ?? ''),
                trim($si['schoolAddress'] ?? ''),
                trim($si['email'] ?? ''),
                trim($si['mobile'] ?? ''),
                trim($si['userName'] ?? ''),
            ]);
        }

        $pdo->commit();
        $out = ['ok' => true, 'leads' => fetch_all_leads($pdo)];
        if (is_super_admin()) $out['superAdmin'] = fetch_super_admin_report($pdo);
        json_out($out);
    }

    if ($action === 'change_stage') {
        $id = trim($input['id'] ?? '');
        $newCat = trim($input['newCategory'] ?? '');
        $changerName = trim($input['changerName'] ?? $actorName);
        $callDate = !empty($input['callDate']) ? $input['callDate'] : null;
        $callStatus = isset($input['callStatus']) ? (($input['callStatus'] === 'called') ? 'called' : 'pending') : null;

        if ($id === '' || $newCat === '' || $changerName === '') {
            json_out(['ok' => false, 'error' => 'Missing required fields'], 400);
        }

        $oldStmt = $pdo->prepare("SELECT category, mobile FROM leads WHERE id = ? LIMIT 1");
        $oldStmt->execute([$id]);
        $oldRow = $oldStmt->fetch();
        $oldCat = $oldRow['category'] ?? '';
        $mob = $oldRow['mobile'] ?? $id;

        $pdo->beginTransaction();

        if ($callDate !== null && $callStatus !== null) {
            $stmt = $pdo->prepare("UPDATE leads SET category = ?, last_updated_by = ?, call_date = ?, call_status = ? WHERE id = ?");
            $stmt->execute([$newCat, $changerName, $callDate, $callStatus, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE leads SET category = ?, last_updated_by = ? WHERE id = ?");
            $stmt->execute([$newCat, $changerName, $id]);
        }

        if ($newCat === 'software_making' && is_array($input['schoolInfo'] ?? null)) {
            $si = $input['schoolInfo'];
            $curLogo = $pdo->prepare("SELECT logo_path FROM school_info WHERE lead_id = ?");
            $curLogo->execute([$id]);
            $existingLogo = $curLogo->fetchColumn() ?: '';
            $logoPath = save_data_uri_logo($si['logoDataUrl'] ?? '', $id, $existingLogo);

            $upSchool = $pdo->prepare("
                INSERT INTO school_info (lead_id, logo_path, school_name, school_address, email, mobile, user_name)
                VALUES (?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    logo_path = VALUES(logo_path),
                    school_name = VALUES(school_name),
                    school_address = VALUES(school_address),
                    email = VALUES(email),
                    mobile = VALUES(mobile),
                    user_name = VALUES(user_name)
            ");
            $upSchool->execute([
                $id,
                $logoPath,
                trim($si['schoolName'] ?? ''),
                trim($si['schoolAddress'] ?? ''),
                trim($si['email'] ?? ''),
                trim($si['mobile'] ?? ''),
                trim($si['userName'] ?? ''),
            ]);
        }

        log_lead_history($pdo, $id, 'stage_change', "Stage moved from '{$oldCat}' to '{$newCat}' by {$changerName}");
        log_user_activity($pdo, 'stage_change', "Moved lead {$mob} from {$oldCat} to {$newCat} (noted as {$changerName})");

        $pdo->commit();
        $out = ['ok' => true, 'leads' => fetch_all_leads($pdo)];
        if (is_super_admin()) $out['superAdmin'] = fetch_super_admin_report($pdo);
        json_out($out);
    }

    if ($action === 'book_call') {
        $id = trim($input['id'] ?? '');
        $release = !empty($input['release']);

        $mobStmt = $pdo->prepare("SELECT mobile FROM leads WHERE id = ? LIMIT 1");
        $mobStmt->execute([$id]);
        $mob = $mobStmt->fetchColumn() ?: $id;

        if ($release) {
            $stmt = $pdo->prepare("UPDATE leads SET booked_by = '', booked_by_user_id = NULL WHERE id = ?");
            $stmt->execute([$id]);
            log_lead_history($pdo, $id, 'unbook_call', "Released call lock on {$mob}");
            log_user_activity($pdo, 'unbook_call', "Released call lock on lead {$mob}");
        } else {
            $uid = (int)$_SESSION['user_id'];
            $stmt = $pdo->prepare("UPDATE leads SET booked_by = ?, booked_by_user_id = ? WHERE id = ?");
            $stmt->execute([$actorName, $uid, $id]);
            log_lead_history($pdo, $id, 'book_call', "Booked number {$mob} for call");
            log_user_activity($pdo, 'book_call', "Booked lead {$mob} for call");
        }

        $out = ['ok' => true, 'leads' => fetch_all_leads($pdo)];
        if (is_super_admin()) $out['superAdmin'] = fetch_super_admin_report($pdo);
        json_out($out);
    }

    if ($action === 'toggle_emergency') {
        $id = trim($input['id'] ?? '');
        $isEmergency = !empty($input['isEmergency']) ? 1 : 0;
        $stmt = $pdo->prepare("UPDATE leads SET is_emergency = ? WHERE id = ?");
        $stmt->execute([$isEmergency, $id]);
        $stateLabel = $isEmergency ? 'ON' : 'OFF';
        log_lead_history($pdo, $id, 'emergency', "Set Emergency tag {$stateLabel}");
        log_user_activity($pdo, 'emergency', "Turned Emergency {$stateLabel} for lead {$id}");

        $out = ['ok' => true, 'leads' => fetch_all_leads($pdo)];
        if (is_super_admin()) $out['superAdmin'] = fetch_super_admin_report($pdo);
        json_out($out);
    }

    if ($action === 'toggle_status') {
        $id = trim($input['id'] ?? '');
        $callStatus = ($input['callStatus'] ?? 'pending') === 'called' ? 'called' : 'pending';
        $callCount = max(0, (int)($input['callCount'] ?? 0));
        $stmt = $pdo->prepare("UPDATE leads SET call_status = ?, call_count = ? WHERE id = ?");
        $stmt->execute([$callStatus, $callCount, $id]);

        $desc = $callStatus === 'called'
            ? "Called customer (Total calls: {$callCount})"
            : "Marked call as pending (Call Baki)";
        log_lead_history($pdo, $id, 'call_status', $desc);
        log_user_activity($pdo, 'call_status', "{$desc} on lead {$id}");

        $out = ['ok' => true, 'leads' => fetch_all_leads($pdo)];
        if (is_super_admin()) $out['superAdmin'] = fetch_super_admin_report($pdo);
        json_out($out);
    }

    if ($action === 'add_stage') {
        $stage = $input['stage'] ?? [];
        $key = trim($stage['id'] ?? ('custom_' . round(microtime(true) * 1000)));
        $label = trim($stage['label'] ?? '');
        if ($label === '') {
            json_out(['ok' => false, 'error' => 'Stage name required'], 400);
        }
        $stmt = $pdo->prepare("
            INSERT INTO custom_stages (stage_key, label, short_desc, auto_days, icon, color, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $key,
            $label,
            trim($stage['shortDesc'] ?? 'Custom stage'),
            isset($stage['autoDays']) && $stage['autoDays'] !== null ? (int)$stage['autoDays'] : null,
            trim($stage['icon'] ?? 'folder-kanban'),
            trim($stage['color'] ?? 'indigo'),
            (int)$_SESSION['user_id'],
        ]);
        log_user_activity($pdo, 'add_stage', "Added custom stage '{$label}'");
        json_out(['ok' => true, 'customStages' => fetch_custom_stages($pdo)]);
    }

    if ($action === 'create_user') {
        if (!is_super_admin()) {
            json_out(['ok' => false, 'error' => 'Only Super Admin can add users'], 403);
        }
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';
        $role = ($input['role'] ?? 'general_admin') === 'super_admin' ? 'super_admin' : 'general_admin';

        if ($name === '' || $email === '' || strlen($password) < 6) {
            json_out(['ok' => false, 'error' => 'Name, valid email, and password (min 6 chars) required'], 400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_out(['ok' => false, 'error' => 'Invalid email format'], 400);
        }

        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            json_out(['ok' => false, 'error' => 'Email already exists'], 409);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $ins->execute([$name, $email, $hash, $role]);
        log_user_activity($pdo, 'create_user', "Created {$role} account: {$name} ({$email})");

        json_out(['ok' => true, 'superAdmin' => fetch_super_admin_report($pdo)]);
    }

    if ($action === 'change_password') {
        $currentPass = $input['currentPassword'] ?? '';
        $newPass = $input['newPassword'] ?? '';
        if (strlen($newPass) < 6) {
            json_out(['ok' => false, 'error' => 'New password must be at least 6 characters'], 400);
        }

        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([(int)$_SESSION['user_id']]);
        $row = $stmt->fetch();
        if (!$row || !password_verify($currentPass, $row['password_hash'])) {
            json_out(['ok' => false, 'error' => 'Current password is incorrect'], 400);
        }

        $newHash = password_hash($newPass, PASSWORD_DEFAULT);
        $upd = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $upd->execute([$newHash, (int)$_SESSION['user_id']]);
        log_user_activity($pdo, 'change_password', 'Changed account password');

        json_out(['ok' => true]);
    }

    json_out(['ok' => false, 'error' => 'Unknown action'], 400);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_out(['ok' => false, 'error' => $e->getMessage()], 500);
}