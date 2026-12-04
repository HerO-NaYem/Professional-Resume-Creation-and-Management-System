<?php
// actions/save_resume.php
// Saves all resume data sent as JSON from app.js

require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

if (!isLoggedIn()) {
    jsonResponse(['error' => 'You must be logged in to save.'], 401);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    jsonResponse(['error' => 'Invalid data.'], 400);
}

$conn   = getDB();
$uid    = (int)$_SESSION['user_id'];
$rid    = (int)($_SESSION['resume_id'] ?? 0);

// ── Personal Info ────────────────────────────────────────────
$p = $input['personal'] ?? [];

$full_name    = clean($p['full_name']  ?? '');
$job_title    = clean($p['job_title']  ?? '');
$phone        = clean($p['phone']      ?? '');
$email        = clean($p['email']      ?? '');
$address      = clean($p['address']    ?? '');
$linkedin     = clean($p['linkedin']   ?? '');
$github       = clean($p['github']     ?? '');
$website      = clean($p['website']    ?? '');
$objective    = clean($p['objective']  ?? '');
$profileImage = $p['profile_image'] ?? '';  // base64

if ($rid > 0) {
    $stmt = $conn->prepare("UPDATE resumes SET full_name=?, job_title=?, phone=?, email=?, address=?, linkedin=?, github=?, website=?, objective=?, profile_image=? WHERE id=? AND user_id=?");
    $stmt->bind_param('ssssssssssii', $full_name, $job_title, $phone, $email, $address, $linkedin, $github, $website, $objective, $profileImage, $rid, $uid);
    $stmt->execute();
    $stmt->close();
} else {
    $stmt = $conn->prepare("INSERT INTO resumes (user_id,full_name,job_title,phone,email,address,linkedin,github,website,objective,profile_image) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param('issssssssss', $uid, $full_name, $job_title, $phone, $email, $address, $linkedin, $github, $website, $objective, $profileImage);
    $stmt->execute();
    $rid = $conn->insert_id;
    $_SESSION['resume_id'] = $rid;
    $stmt->close();
}

// ── Helper: replace related table rows ─────────────────────
function replaceRows($conn, $table, $rid, $rows, $fields, $types) {
    $conn->query("DELETE FROM `$table` WHERE resume_id = $rid");
    if (empty($rows)) return;
    $placeholders = implode(', ', array_map(fn($f) => "?", $fields));
    $allFields = 'resume_id, sort_order, ' . implode(', ', $fields);
    $allTypes  = 'ii' . $types;
    $stmt = $conn->prepare("INSERT INTO `$table` ($allFields) VALUES (?, ?, $placeholders)");
    foreach ($rows as $i => $row) {
        $values = [$rid, $i];
        foreach ($fields as $f) {
            $values[] = isset($row[$f]) ? strip_tags(trim($row[$f])) : '';
        }
        $stmt->bind_param($allTypes, ...$values);
        $stmt->execute();
    }
    $stmt->close();
}

// ── Education ────────────────────────────────────────────────
replaceRows($conn, 'education', $rid,
    $input['education'] ?? [],
    ['degree', 'institution', 'board', 'passing_year', 'result'],
    'sssss'
);

// ── Skills ───────────────────────────────────────────────────
replaceRows($conn, 'skills', $rid,
    $input['skills'] ?? [],
    ['skill_name', 'category', 'skill_level'],
    'ssi'
);

// ── Experience ───────────────────────────────────────────────
replaceRows($conn, 'experience', $rid,
    $input['experience'] ?? [],
    ['job_title', 'company_name', 'duration', 'description'],
    'ssss'
);

// ── Projects ─────────────────────────────────────────────────
replaceRows($conn, 'projects', $rid,
    $input['projects'] ?? [],
    ['project_title', 'technology', 'description'],
    'sss'
);

// ── Achievements ─────────────────────────────────────────────
replaceRows($conn, 'achievements', $rid,
    $input['achievements'] ?? [],
    ['title', 'description'],
    'ss'
);

$conn->close();

jsonResponse(['success' => true, 'message' => 'Resume saved successfully!', 'resume_id' => $rid]);
?>
