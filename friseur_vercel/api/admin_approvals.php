<?php
    require __DIR__.'/../app/config.php'; require_admin(); $d=db();
    $tab=$_GET['tab'] ?? 'pending'; $valid=['pending','accepted','declined']; if(!in_array($tab,$valid,true)) $tab='pending';
    if($tab==='pending'){
      $stmt=$d->prepare("SELECT b.*, s.slot_date, s.start_time, s.end_time FROM bookings b JOIN slots s ON s.id=b.slot_id WHERE b.status='pending' ORDER BY s.slot_date, s.start_time");
    } else {
      $stmt=$d->prepare("SELECT b.*, s.slot_date, s.start_time, s.end_time FROM bookings b JOIN slots s ON s.id=b.slot_id WHERE b.status IN ('accepted','declined') ORDER BY s.slot_date, s.start_time");
    }
    $stmt->execute(); $rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $csrf = $_SESSION['csrf'] ?? ($_SESSION['csrf']=bin2hex(random_bytes(32)));
    $flash_ok = $_SESSION['flash_ok'] ?? ''; $flash_err = $_SESSION['flash_error'] ?? ''; unset($_SESSION['flash_ok'], $_SESSION['flash_error']);
    function statusBadge($s){ if($s==='pending') return 'style="background:rgba(245,158,11,.18);border:1px solid rgba(245,158,11,.45)"'; if($s==='accepted') return 'style="background:rgba(16,185,129,.18);border:1px solid rgba(16,185,129,.45)"'; return 'style="background:rgba(239,68,68,.18);border:1px solid rgba(239,68,68,.45)"'; }
    ?><!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Termine freigeben – Almaz 63</title><link rel="stylesheet" href="/friseur/public/assets/css/index.css"><style>
    .tabs{display:flex; gap:8px; margin-bottom:10px; flex-wrap:wrap}
    .tab{padding:8px 12px; border-radius:999px; border:1px solid var(--border); background:var(--card); text-decoration:none; color:inherit}
    .tab.active{border-color:var(--accent); box-shadow:0 0 0 2px rgba(97,168,255,.25) inset}
    .list{display:grid; gap:10px}
    .item{display:grid; grid-template-columns: 1fr auto; gap:10px; align-items:center; border:1px solid var(--border); border-radius:12px; background:var(--card); padding:12px; box-shadow:var(--shadow)}
    .meta{display:flex; gap:10px; flex-wrap:wrap; align-items:center}
    .meta .badge{border-radius:999px; padding:4px 8px; font-size:12px; border:1px solid var(--border)}
    .acts{display:flex; gap:8px; align-items:center; flex-wrap:wrap}
    .acts input[type="text"]{max-width:220px}
    @media (max-width:760px){ .item{grid-template-columns:1fr} }
    </style></head><body class="calendar-body"><div class="page">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap">
        <h2>Termine freigeben</h2>
        <div><a class="btn ghost" href="/friseur/public/admin.php">↩︎ Admin</a></div>
      </div>
      <?php if($flash_ok): ?><div class="card" style="border-color:#10b981"><?= e($flash_ok) ?></div><?php endif; ?>
      <?php if($flash_err): ?><div class="card" style="border-color:#ef4444"><?= e($flash_err) ?></div><?php endif; ?>
      <div class="tabs">
        <a class="tab <?= $tab==='pending'?'active':'' ?>" href="?tab=pending">⏳ Offen</a>
        <a class="tab <?= $tab==='accepted'?'active':'' ?>" href="?tab=accepted">✅ Bestätigt</a>
        <a class="tab <?= $tab==='declined'?'active':'' ?>" href="?tab=declined">❌ Abgelehnt</a>
      </div>
      <div class="list">
        <?php foreach($rows as $b): ?>
          <div class="item">
            <div class="meta">
              <div><strong><?= e($b['customer_name']) ?></strong> <span class="muted">· <?= e(trim(($b['phone'] ?? '').' '.($b['email'] ?? ''))) ?></span></div>
              <div class="badge" <?= statusBadge($b['status']) ?>><?= e(date('D, d.m.Y', strtotime($b['slot_date'])) .' · '. substr($b['start_time'],0,5).'–'.substr($b['end_time'],0,5)) ?></div>
              <?php if($b['note']): ?><div class="muted">„<?= nl2br(e($b['note'])) ?>“</div><?php endif; ?>
              <?php if($b['decline_reason']): ?><div class="muted">Grund: <?= e($b['decline_reason']) ?></div><?php endif; ?>
            </div>
            <div class="acts">
              <?php if($b['status']==='pending'): ?>
                <form method="post" action="/friseur/public/approvals_action.php" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
                  <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                  <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                  <button class="btn primary" name="action" value="accept">Akzeptieren</button>
                  <input name="reason" placeholder="Grund (bei Ablehnung)" list="reasons">
                  <datalist id="reasons">
                    <option>Geschlossen</option><option>Urlaub</option><option>Schon vergeben</option><option>Bitte später</option>
                  </datalist>
                  <button class="btn ghost" name="action" value="decline">Ablehnen</button>
                </form>
              <?php else: ?>
                <a class="btn ghost" href="?tab=pending">Zu offenen wechseln</a>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; if(!$rows): ?><div class="card">Keine Einträge.</div><?php endif; ?>
      </div>
    </div></body></html>
