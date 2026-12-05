<?php
require __DIR__ . '/lib.php';
$b     = $config['business'];
$days  = [1 => 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$fmt   = fn($t) => date('g:i A', strtotime($t));
$today = date('Y-m-d');
$last  = date('Y-m-d', strtotime("+{$config['days_ahead']} days"));
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($b['name']) ?> — Book online</title>
  <meta name="description" content="<?= h($b['tagline']) ?> Book your slot online at <?= h($b['name']) ?>, <?= h($b['address']) ?>.">
  <link rel="stylesheet" href="style.css">
  <style>:root { --brand: <?= h($b['color']) ?>; }</style>
</head>
<body>
  <header class="hero">
    <div class="wrap">
      <p class="eyebrow"><?= h($b['address']) ?></p>
      <h1><?= h($b['name']) ?></h1>
      <p class="lead"><?= h($b['tagline']) ?></p>
      <a class="btn" href="#book">Book a slot</a>
    </div>
  </header>

  <main class="wrap grid">
    <section>
      <h2>Services</h2>
      <ul class="menu">
        <?php foreach ($config['services'] as $s): ?>
          <li><span><?= h($s['name']) ?></span><span>₱<?= number_format($s['price']) ?></span></li>
        <?php endforeach ?>
      </ul>

      <h2>Hours</h2>
      <ul class="menu">
        <?php foreach ($days as $n => $day): $hrs = $config['hours'][$n] ?? null ?>
          <li><span><?= $day ?></span><span><?= $hrs ? $fmt($hrs[0]) . ' – ' . $fmt($hrs[1]) : 'Closed' ?></span></li>
        <?php endforeach ?>
      </ul>
    </section>

    <section id="book" class="card">
      <h2>Book online</h2>
      <form id="booking" novalidate>
        <label>Name <input name="name" autocomplete="name" required maxlength="80"></label>
        <label>Mobile number <input name="phone" type="tel" autocomplete="tel" placeholder="0917 123 4567" required></label>
        <label>Service
          <select name="service" required>
            <option value="">Pick a service</option>
            <?php foreach ($config['services'] as $key => $s): ?>
              <option value="<?= h($key) ?>"><?= h($s['name']) ?> — ₱<?= number_format($s['price']) ?></option>
            <?php endforeach ?>
          </select>
        </label>
        <label>Date <input name="date" type="date" min="<?= $today ?>" max="<?= $last ?>" required></label>
        <label>Time
          <select name="time" required><option value="">Pick a date first</option></select>
        </label>
        <!-- Honeypot: hidden from people, bots fill it in. -->
        <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button class="btn" type="submit">Book</button>
        <p id="msg" role="status" aria-live="polite"></p>
      </form>
    </section>
  </main>

  <footer class="wrap">
    <p>
      <?= h($b['name']) ?> · <?= h($b['phone']) ?> ·
      <a href="<?= h($b['messenger']) ?>">Message us</a> ·
      <a href="https://maps.google.com/?q=<?= urlencode($b['address']) ?>">Directions</a>
    </p>
  </footer>
  <script src="app.js"></script>
</body>
</html>
