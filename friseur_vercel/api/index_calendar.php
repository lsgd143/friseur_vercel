<?php
require __DIR__ . '/../app/config.php'; $d = db();
$days = (int)($_GET['days'] ?? 14); if($days < 1 || $days > 60) $days = 14;
$today = new DateTime('today');

// Check customer/approval (for button states)
$approved_only_msg='';
if (!is_customer()) {
  $approved_only_msg='Bitte <a href="/friseur/public/customer_login.php">einloggen</a> oder <a href="/friseur/public/register.php">registrieren</a>.';
} else {
  $cid=(int)$_SESSION['customer_id'];
  $stmt=$d->prepare("SELECT approved, fullname FROM customers WHERE id=?");
  $stmt->bind_param('i',$cid); $stmt->execute();
  [$approved, $cname] = $stmt->get_result()->fetch_row() ?: [0, ''];
  if(!$approved) $approved_only_msg='Dein Konto wartet auf Freigabe durch den Friseur.';
}

function free_slots_for_date(mysqli $d, string $date): array {
  $sql="SELECT s.id, s.start_time, s.end_time
        FROM slots s
        LEFT JOIN bookings b ON b.slot_id=s.id AND b.status IN ('pending','accepted')
        WHERE s.slot_date=? AND b.id IS NULL
        ORDER BY s.start_time";
  $stmt=$d->prepare($sql); $stmt->bind_param('s',$date); $stmt->execute();
  return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!doctype html><html lang="de"><head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kalender – Freie Termine</title>
  <link rel="stylesheet" href="/friseur/public/assets/css/index.css">
  <style>
    .subbar{position:sticky; top:0; z-index:40; background:rgba(10,13,18,.75); backdrop-filter: blur(10px); border-bottom:1px solid rgba(255,255,255,.06)}
    .subbar-inner{max-width:1000px; margin:0 auto; padding:10px 12px; display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap}
    .hint{color:var(--muted); font-size:14px}
    .day-card{background:var(--card); border:1px solid var(--border); border-radius:16px; box-shadow:var(--shadow); padding:14px; margin:12px 0}
    .day-head{display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:8px}
    .slots{display:flex; flex-wrap:wrap; gap:8px}
    .slot{display:inline-flex; align-items:center; gap:8px; padding:8px 12px; border-radius:12px; border:1px solid var(--border); background:var(--bg-1)}
    .slot .btn{padding:8px 10px}
    .filter{display:flex; gap:8px; align-items:center; flex-wrap:wrap}
    .chip{border-radius:999px; border:1px solid var(--border); padding:6px 10px; background:var(--card); color:var(--muted); font-size:13px}
    @media (max-width:760px){ .slot{width:100%; justify-content:space-between} }
  </style>
</head><body class="calendar-body">

<div class="subbar">
  <div class="subbar-inner">
    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap">
      <a class="btn ghost" href="/friseur/public/index.php">← Zurück</a>
      <strong>Kalender · Freie Termine</strong>
    </div>
    <div class="filter">
      <form method="get" style="display:flex; gap:6px; align-items:center">
        <label style="color:var(--muted); font-size:13px">Zeitraum</label>
        <select name="days" onchange="this.form.submit()">
          <?php foreach([7,14,21,28] as $opt): ?>
            <option value="<?= $opt ?>" <?= $opt==$days?'selected':'' ?>><?= $opt ?> Tage</option>
          <?php endforeach; ?>
        </select>
      </form>
      <?php if(is_customer()): ?>
        <a class="btn ghost" href="/friseur/public/customer.php">Meine Seite</a>
        <a class="btn primary" href="/friseur/public/customer_logout.php">Logout</a>
      <?php else: ?>
        <a class="btn ghost" href="/friseur/public/customer_login.php">Login</a>
        <a class="btn primary" href="/friseur/public/register.php">Registrieren</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="page">
  <?php if($approved_only_msg): ?>
    <div class="card" style="border-color:#f59e0b"><?= $approved_only_msg ?></div>
  <?php else: ?>
    <div class="hint">Wähle einen freien Slot. Dein Friseur bestätigt anschließend die Buchung.</div>
  <?php endif; ?>

  <?php for($i=0;$i<$days;$i++):
    $date=(clone $today)->modify("+$i day"); $dstr=$date->format('Y-m-d'); $view=$date->format('D, d.m.Y');
    $slots = free_slots_for_date($d, $dstr); ?>
    <div class="day-card">
      <div class="day-head">
        <div><strong><?= e($view) ?></strong></div>
        <div class="chip"><?= count($slots) ?> freie Zeit<?= count($slots)==1?'':'en' ?></div>
      </div>

      <?php if(!$slots): ?>
        <div class="muted">Keine freien Zeiten.</div>
      <?php else: ?>
        <div class="slots">
          <?php foreach($slots as $s):
            $time = substr($s['start_time'],0,5).'–'.substr($s['end_time'],0,5); ?>
            <span class="slot">
              <span><?= e($time) ?></span>
              <form method="post" action="/friseur/public/book.php" style="display:inline">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']= $_SESSION['csrf'] ?? bin2hex(random_bytes(32)), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="slot_id" value="<?= (int)$s['id'] ?>">
                <button class="btn primary" <?= $approved_only_msg ? 'disabled' : '' ?>>Buchen</button>
              </form>
            </span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endfor; ?>
</div>
</body></html>
