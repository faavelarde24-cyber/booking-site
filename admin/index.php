<?php
require __DIR__ . '/../lib.php';
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

$error = '';
$post  = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($post && isset($_POST['password'])) {
    // shortcut: no lockout after failed logins; add one if a client's site gets attacked.
    if (password_verify($_POST['password'], $config['admin_password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        $_SESSION['csrf']  = bin2hex(random_bytes(16));
        header('Location: ./');
        exit;
    }
    $error = 'Wrong password.';
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ./');
    exit;
}

$loggedIn = !empty($_SESSION['admin']);
$date     = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'] ?? '') ? $_GET['date'] : date('Y-m-d');

if ($loggedIn && $post && isset($_POST['cancel'])) {
    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Bad request. Reload the page and try again.');
    }
    // Deleting frees the slot again (the unique key would block it otherwise).
    db()->prepare('DELETE FROM bookings WHERE id = ?')->execute([(int) $_POST['cancel']]);
    header('Location: ?date=' . urlencode($date));
    exit;
}

$rows = [];
if ($loggedIn) {
    $st = db()->prepare('SELECT * FROM bookings WHERE appt_date = ? ORDER BY appt_time');
    $st->execute([$date]);
    $rows = $st->fetchAll();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Bookings — <?= h($config['business']['name']) ?></title>
  <link rel="stylesheet" href="../style.css">
  <style>:root { --brand: <?= h($config['business']['color']) ?>; }</style>
</head>
<body>
<main class="wrap" style="padding-top:40px;padding-bottom:40px">
<?php if (!$loggedIn): ?>
  <form method="post" class="card" style="max-width:360px">
    <h2>Owner login</h2>
    <label>Password <input type="password" name="password" autocomplete="current-password" required autofocus></label>
    <button class="btn">Log in</button>
    <p id="msg" class="err"><?= h($error) ?></p>
  </form>
<?php else: ?>
  <p style="float:right"><a href="?logout=1">Log out</a></p>
  <h2>Bookings</h2>
  <form method="get" style="max-width:240px">
    <label>Date <input type="date" name="date" value="<?= h($date) ?>" onchange="this.form.submit()"></label>
  </form>

  <?php if (!$rows): ?>
    <p>No bookings on <?= h(date('l, M j', strtotime($date))) ?>.</p>
  <?php else: ?>
    <table>
      <tr><th>Time</th><th>Name</th><th>Phone</th><th>Service</th><th></th></tr>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= h(date('g:i A', strtotime($r['appt_time']))) ?></td>
          <td><?= h($r['name']) ?></td>
          <td><a href="tel:<?= h($r['phone']) ?>"><?= h($r['phone']) ?></a></td>
          <td><?= h($config['services'][$r['service']]['name'] ?? $r['service']) ?></td>
          <td>
            <form method="post" action="?date=<?= h(urlencode($date)) ?>" onsubmit="return confirm('Cancel this booking?')">
              <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
              <button name="cancel" value="<?= (int) $r['id'] ?>">Cancel</button>
            </form>
          </td>
        </tr>
      <?php endforeach ?>
    </table>
  <?php endif ?>
<?php endif ?>
</main>
</body>
</html>
