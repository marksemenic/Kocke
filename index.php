<?php
session_start();
?>
<!DOCTYPE html>
<html lang="sl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kocke</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
      background: url('bg.jpg') center center / cover no-repeat fixed;
    }

    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.68);
      z-index: 0;
    }

    header {
      position: relative;
      z-index: 1;
      text-align: center;
      margin-bottom: 2.5rem;
    }

    header h1 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(3rem, 10vw, 5.5rem);
      letter-spacing: 0.06em;
      color: #e8b44e;
      line-height: 1;
      text-shadow: 0 0 60px rgba(232,180,78,0.35);
    }

    header p {
      color: rgba(255,255,255,0.45);
      font-size: 1rem;
      margin-top: 0.4rem;
      letter-spacing: 0.05em;
    }

    form {
      position: relative;
      z-index: 1;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.12);
      padding: 2rem;
      width: 100%;
      max-width: 560px;
    }

    .players-grid {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .player-card {
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.1);
      padding: 1.2rem 1.4rem;
    }

    .player-label {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.1rem;
      letter-spacing: 0.1em;
      color: #e8b44e;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .player-num {
      background: #e8b44e;
      color: #0f0e17;
      width: 22px;
      height: 22px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.85rem;
      font-family: 'DM Sans', sans-serif;
      font-weight: 700;
    }

    .fields {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.7rem;
    }

    .fields .full { grid-column: 1 / -1; }

    label {
      font-size: 0.72rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.4);
      display: block;
      margin-bottom: 0.3rem;
    }

    input {
      width: 100%;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.15);
      color: #fff;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.92rem;
      padding: 0.55rem 0.8rem;
      outline: none;
      border-radius: 0;
      transition: border-color 0.2s;
    }

    input:focus { border-color: #e8b44e; }
    input::placeholder { color: rgba(255,255,255,0.2); }

    .submit-btn {
      width: 100%;
      margin-top: 1.8rem;
      padding: 0.9rem;
      background: #e8b44e;
      color: #0f0e17;
      border: none;
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.4rem;
      letter-spacing: 0.12em;
      cursor: pointer;
      transition: background 0.15s;
      border-radius: 0;
    }

    .submit-btn:hover { background: #d4a040; }
  </style>
</head>
<body>
<div class="overlay"></div>

<header>
  <h1>KOCKE</h1>
  <p>Vnesite igralce in začnite igro</p>
</header>

<form action="igra.php" method="POST">
  <div class="players-grid">
    <?php for ($i = 1; $i <= 3; $i++): ?>
    <div class="player-card">
      <div class="player-label">
        <span class="player-num"><?= $i ?></span>
        Igralec <?= $i ?>
      </div>
      <div class="fields">
        <div>
          <label>Ime</label>
          <input type="text" name="ime<?= $i ?>" placeholder="npr. Ana"
                 value="<?= htmlspecialchars($_SESSION['igralci'][$i-1]['ime'] ?? '') ?>" required>
        </div>
        <div>
          <label>Priimek</label>
          <input type="text" name="priimek<?= $i ?>" placeholder="npr. Novak"
                 value="<?= htmlspecialchars($_SESSION['igralci'][$i-1]['priimek'] ?? '') ?>" required>
        </div>
        <div class="full">
          <label>Naslov</label>
          <input type="text" name="naslov<?= $i ?>" placeholder="npr. Dunajska 1, Ljubljana"
                 value="<?= htmlspecialchars($_SESSION['igralci'][$i-1]['naslov'] ?? '') ?>" required>
        </div>
      </div>
    </div>
    <?php endfor; ?>
  </div>
  <button type="submit" class="submit-btn">Vrzi kocke!</button>
</form>

</body>
</html>
