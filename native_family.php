<?php
/**
 * StreamTalk Family / Child accounts API
 * Drop into same folder as native_auth.php
 * Requires PDO $pdo and session auth same as other native_* endpoints.
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');

function jexit($arr, $code=200){ http_response_code($code); echo json_encode($arr, JSON_UNESCAPED_UNICODE); exit; }

// Bootstrap — adapt to your project includes
$bootstrap = __DIR__ . '/bootstrap.php';
if (file_exists($bootstrap)) require $bootstrap;
elseif (file_exists(__DIR__.'/db.php')) require __DIR__.'/db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$body = $_POST;
if (empty($body)) {
  $raw = file_get_contents('php://input');
  $json = json_decode($raw, true);
  if (is_array($json)) $body = $json;
  $action = $action ?: ($body['action'] ?? '');
}

try {
  if (!isset($pdo) || !($pdo instanceof PDO)) {
    jexit(['ok'=>false,'error'=>'PDO not configured — connect native_family.php to your DB bootstrap'], 500);
  }

  // Ensure tables
  $pdo->exec("CREATE TABLE IF NOT EXISTS st_family_links (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    parent_id INTEGER NOT NULL,
    child_id INTEGER NOT NULL,
    dob DATE NULL,
    mirror VARCHAR(255) NULL,
    messaging_enabled TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_child (child_id),
    KEY idx_parent (parent_id)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $pdo->exec("CREATE TABLE IF NOT EXISTS st_content_ratings (
    content_type VARCHAR(32) NOT NULL,
    content_id VARCHAR(64) NOT NULL,
    age_rating VARCHAR(8) NOT NULL,
    confidence DECIMAL(4,3) DEFAULT 0.5,
    source VARCHAR(32) DEFAULT 'manual',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (content_type, content_id)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  if ($action === 'child_register') {
    $username = trim($body['username'] ?? '');
    $password = $body['password'] ?? '';
    $dob = $body['dob'] ?? null;
    $parent_id = (int)($body['parent_id'] ?? 0);
    if ($username === '' || $password === '' || !$parent_id) jexit(['ok'=>false,'error'=>'username/password/parent_id required'], 400);
    // Age check
    if ($dob) {
      $age = (int)date_diff(date_create($dob), date_create('today'))->y;
      if ($age >= 18) jexit(['ok'=>false,'error'=>'Use adult registration for 18+'], 400);
    }
    // Insert user — adapt column names to your users table
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, created_at) VALUES (?, ?, ?, NOW())");
    try {
      $stmt->execute([$username, $hash, $username.'@child.local']);
    } catch (Exception $e) {
      jexit(['ok'=>false,'error'=>'User create failed: '.$e->getMessage()], 400);
    }
    $child_id = (int)$pdo->lastInsertId();
    $pdo->prepare("INSERT INTO st_family_links (parent_id, child_id, dob, messaging_enabled) VALUES (?,?,?,0)")
        ->execute([$parent_id, $child_id, $dob]);
    jexit(['ok'=>true,'user'=>['id'=>$child_id,'username'=>$username,'date_of_birth'=>$dob,'avatar_url'=>''],'api_key'=>'','session_id'=>'']);
  }

  if ($action === 'child_link' || $action === 'child_link_confirm' || $action === 'parent_attach') {
    $parent_id = (int)($body['parent_id'] ?? 0);
    $child_id = (int)($body['child_id'] ?? 0);
    $dob = $body['dob'] ?? null;
    if ($action === 'child_link') {
      jexit(['ok'=>false,'error'=>'Authenticate via native_auth login first, then child_link_confirm'], 400);
    }
    if (!$parent_id || !$child_id) jexit(['ok'=>false,'error'=>'parent_id and child_id required'], 400);
    $pdo->prepare("INSERT INTO st_family_links (parent_id, child_id, dob, messaging_enabled) VALUES (?,?,?,0)
      ON DUPLICATE KEY UPDATE parent_id=VALUES(parent_id), dob=VALUES(dob)")
      ->execute([$parent_id, $child_id, $dob]);
    jexit(['ok'=>true,'linked'=>true]);
  }

  if ($action === 'list_children') {
    $parent_id = (int)($body['parent_id'] ?? $_GET['parent_id'] ?? 0);
    $stmt = $pdo->prepare("SELECT * FROM st_family_links WHERE parent_id=?");
    $stmt->execute([$parent_id]);
    jexit(['ok'=>true,'items'=>$stmt->fetchAll(PDO::FETCH_ASSOC)]);
  }

  if ($action === 'rate_content') {
    $type = $body['content_type'] ?? 'video';
    $id = $body['content_id'] ?? '';
    $rating = $body['age_rating'] ?? 'unknown';
    if ($id==='') jexit(['ok'=>false,'error'=>'content_id required'], 400);
    $pdo->prepare("INSERT INTO st_content_ratings (content_type, content_id, age_rating, confidence, source)
      VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE age_rating=VALUES(age_rating), confidence=VALUES(confidence)")
      ->execute([$type, $id, $rating, $body['confidence'] ?? 0.5, $body['source'] ?? 'manual']);
    jexit(['ok'=>true]);
  }

  if ($action === 'get_rating') {
    $type = $_GET['content_type'] ?? 'video';
    $id = $_GET['content_id'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM st_content_ratings WHERE content_type=? AND content_id=?");
    $stmt->execute([$type, $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    jexit(['ok'=>true,'rating'=>$row]);
  }

  // Messaging guard helper
  if ($action === 'can_message') {
    $user_id = (int)($body['user_id'] ?? 0);
    $stmt = $pdo->prepare("SELECT dob, messaging_enabled FROM st_family_links WHERE child_id=?");
    $stmt->execute([$user_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) jexit(['ok'=>true,'allowed'=>true]); // not a linked child
    $age = $row['dob'] ? (int)date_diff(date_create($row['dob']), date_create('today'))->y : 0;
    $allowed = ($age >= 18) || ((int)$row['messaging_enabled'] === 1);
    jexit(['ok'=>true,'allowed'=>$allowed,'age_band'=>$age]);
  }

  jexit(['ok'=>false,'error'=>'Unknown action'], 400);
} catch (Throwable $e) {
  jexit(['ok'=>false,'error'=>$e->getMessage()], 500);
}
