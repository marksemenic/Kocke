<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 2D tabela igralcev
    $igralci = [];
    for ($i = 1; $i <= 3; $i++) {
        $igralci[] = [
            'ime'     => htmlspecialchars(trim($_POST["ime$i"] ?? "Igralec $i")),
            'priimek' => htmlspecialchars(trim($_POST["priimek$i"] ?? '')),
            'naslov'  => htmlspecialchars(trim($_POST["naslov$i"] ?? '')),
        ];
    }
    $_SESSION['igralci'] = $igralci;
} else {
    if (empty($_SESSION['igralci'])) {
        header('Location: index.php');
        exit;
    }
}

// 2D tabela igralcev
$igralci = $_SESSION['igralci'];

// Kocke za vsakega igralca
$kocke_vsi = [];
for ($i = 0; $i < 3; $i++) {
    $kocke_vsi[$i] = [rand(1,6), rand(1,6), rand(1,6)];
}

// 1D tabela vsot
$vsote = [];
for ($i = 0; $i < 3; $i++) {
    $vsote[$i] = array_sum($kocke_vsi[$i]);
}

$max_vsota = max($vsote);
?>
<!DOCTYPE html>
<html lang="sl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kocke - Rezultati</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 2rem 1rem 3rem;
      background: url('bg.jpg') center center / cover no-repeat fixed;
    }
    .overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.68); z-index: 0; }
    header { position: relative; z-index: 1; text-align: center; margin-bottom: 2rem; }
    header h1 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(2.5rem, 8vw, 4.5rem);
      letter-spacing: 0.08em;
      color: #e8b44e;
      text-shadow: 0 0 50px rgba(232,180,78,0.4);
    }
    .countdown-wrap {
      position: relative; z-index: 1; width: 100%; max-width: 600px;
      margin-bottom: 1.5rem; background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.12); padding: 0.8rem 1.2rem;
      display: flex; align-items: center; gap: 1rem;
    }
    .countdown-wrap span { font-size: 0.85rem; color: rgba(255,255,255,0.5); white-space: nowrap; }
    #countdown-num { color: #e8b44e; font-weight: 700; }
    .bar-outer { flex: 1; background: rgba(255,255,255,0.1); height: 6px; overflow: hidden; }
    .bar-inner { height: 100%; background: #e8b44e; width: 100%; transition: width 1s linear; }
    .players-grid {
      position: relative; z-index: 1;
      display: grid; grid-template-columns: repeat(3, 1fr);
      gap: 1.2rem; width: 100%; max-width: 600px; margin-bottom: 2rem;
    }
    .player-card {
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.12);
      padding: 1.4rem 1rem; text-align: center;
    }
    .player-card.winner { border-color: #e8b44e; border-width: 2px; background: rgba(232,180,78,0.08); }
    .winner-badge {
      display: inline-block; background: #e8b44e; color: #0f0e17;
      font-family: 'Bebas Neue', sans-serif; font-size: 0.75rem;
      letter-spacing: 0.1em; padding: 2px 10px; margin-bottom: 8px;
    }
    .player-name { font-family: 'Bebas Neue', sans-serif; font-size: 1.25rem; letter-spacing: 0.06em; color: #fff; margin-bottom: 0.2rem; }
    .player-address { font-size: 0.75rem; color: rgba(255,255,255,0.4); margin-bottom: 1.1rem; }
    .dice-row { display: flex; justify-content: center; gap: 0.4rem; margin-bottom: 1rem; }
    .dice-row img { width: 58px; height: 58px; }
    .score { font-family: 'Bebas Neue', sans-serif; font-size: 2rem; color: #e8b44e; letter-spacing: 0.05em; }
    .score-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(255,255,255,0.35); }
    .winner-section {
      position: relative; z-index: 1; width: 100%; max-width: 600px;
      background: rgba(232,180,78,0.08); border: 1px solid rgba(232,180,78,0.35);
      padding: 1.5rem; text-align: center;
    }
    .winner-section h2 { font-family: 'Bebas Neue', sans-serif; font-size: 2rem; letter-spacing: 0.1em; color: #e8b44e; margin-bottom: 0.6rem; }
    .winner-names { font-size: 1.15rem; font-weight: 600; color: #fff; }
    .winner-score-line { margin-top: 0.4rem; font-size: 0.9rem; color: rgba(255,255,255,0.45); }
  </style>
</head>
<body>
<div class="overlay"></div>
<header><h1>REZULTATI</h1></header>

<div class="countdown-wrap">
  <span>Preusmeritev cez <span id="countdown-num">10</span>s</span>
  <div class="bar-outer"><div class="bar-inner" id="bar"></div></div>
</div>

<div class="players-grid">
  <?php for ($i = 0; $i < 3; $i++): ?>
  <?php $isWinner = ($vsote[$i] === $max_vsota); ?>
  <div class="player-card <?= $isWinner ? 'winner' : '' ?>">
    <?php if ($isWinner): ?><div class="winner-badge">Zmagovalec</div><?php endif; ?>
    <div class="player-name"><?= $igralci[$i]['ime'] ?> <?= $igralci[$i]['priimek'] ?></div>
    <div class="player-address"><?= $igralci[$i]['naslov'] ?></div>
    <div class="dice-row">
      <?php foreach ($kocke_vsi[$i] as $k): ?>
        <img src="dice<?= $k ?>.gif" alt="<?= $k ?>">
      <?php endforeach; ?>
    </div>
    <div class="score"><?= $vsote[$i] ?></div>
    <div class="score-label">skupaj tock</div>
  </div>
  <?php endfor; ?>
</div>

<div class="winner-section">
  <h2><?= count(array_filter($vsote, fn($v) => $v === $max_vsota)) > 1 ? 'ZMAGOVALCI' : 'ZMAGOVALEC' ?></h2>
  <div class="winner-names">
    <?php
    $imena = [];
    for ($i = 0; $i < 3; $i++) {
        if ($vsote[$i] === $max_vsota) $imena[] = $igralci[$i]['ime'] . ' ' . $igralci[$i]['priimek'];
    }
    echo implode(' &amp; ', $imena);
    ?>
  </div>
  <div class="winner-score-line">z vsoto <?= $max_vsota ?> tock</div>
</div>

<script>
  let seconds = 10;
  const numEl = document.getElementById('countdown-num');
  const bar   = document.getElementById('bar');
  requestAnimationFrame(() => { bar.style.width = '0%'; });
  setInterval(() => {
    seconds--;
    numEl.textContent = seconds;
    if (seconds <= 0) window.location.href = 'index.php';
  }, 1000);
</script>
</body>
</html>
