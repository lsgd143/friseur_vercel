<?php
    require __DIR__.'/../app/config.php'; require_admin(); $d=db();
    $csrf = $_SESSION['csrf'] ?? ($_SESSION['csrf']=bin2hex(random_bytes(32)));
    $msg = $_SESSION['flash_ok'] ?? ($_SESSION['flash_error'] ?? ''); unset($_SESSION['flash_ok'], $_SESSION['flash_error']);
    $pending_cnt = (int)$d->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetch_row()[0];
    $pending = $d->query("SELECT b.*, s.slot_date, s.start_time, s.end_time FROM bookings b JOIN slots s ON s.id=b.slot_id WHERE b.status='pending' ORDER BY s.slot_date, s.start_time LIMIT 5")->fetch_all(MYSQLI_ASSOC);
    $wait_customers = $d->query("SELECT id, fullname, email, phone, created_at FROM customers WHERE approved=0 ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
    $today = date('Y-m-d'); $today_rows = $d->query("SELECT b.status, b.customer_name, s.start_time, s.end_time FROM bookings b JOIN slots s ON s.id=b.slot_id WHERE s.slot_date='{$today}' ORDER BY s.start_time")->fetch_all(MYSQLI_ASSOC);
    ?><!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin – Schnellübersicht</title><link rel="stylesheet" href="/friseur/public/assets/css/index.css"><style>
    .grid2{display:grid; grid-template-columns:1fr 1fr; gap:12px} .kpis{display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:10px}
    .kpi{background:var(--card); border:1px solid var(--border); border-radius:16px; padding:12px; box-shadow:var(--shadow)}
    .kpi h4{margin:0; font-size:14px; color:var(--muted)} .kpi .num{font-size:28px; font-weight:800; margin-top:6px}
    .list{display:grid; gap:8px} .row{display:grid; grid-template-columns:1fr auto; gap:10px; align-items:center; border:1px solid var(--border); border-radius:12px; padding:10px; background:var(--card)}
    .row .meta{display:flex; gap:8px; flex-wrap:wrap; color:var(--muted)} .row strong{color:var(--text)} .top{display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap}
    @media (max-width:900px){ .grid2{grid-template-columns:1fr} }
    </style></head><body class="calendar-body"><div class="page">
      <div class="top"><h2>Admin – Schnellübersicht</h2><div class="btns">
        <a class="btn ghost" href="/friseur/public/admin_week.php">📅 Wochenplan</a>
        <a class="btn ghost" href="/friseur/public/admin_slots_quick.php">⚡ Slots schnell</a>
        <a class="btn ghost" href="/friseur/public/admin_approvals.php">✅ Freigaben</a>
        <a class="btn ghost" href="/friseur/public/login.php?logout=1">Logout</a></div></div>
      <?php if($msg): ?><div class="card" style="border-color:#10b981"><?= e($msg) ?></div><?php endif; ?>
      <div class="kpis"><div class="kpi"><h4>Offene Anfragen</h4><div class="num"><?= (int)$pending_cnt ?></div></div>
      <div class="kpi"><h4>Heute (<?= e(date('d.m.')) ?>)</h4><div class="num"><?= count($today_rows) ?> Termine</div></div>
      <div class="kpi"><h4>Wartende Kunden</h4><div class="num"><?= count($wait_customers) ?></div></div></div>
      <div class="grid2">
        <div class="card"><div class="top"><h3>⏳ Offene Anfragen</h3><a class="btn ghost" href="/friseur/public/admin_approvals.php">Alle ansehen</a></div>
          <?php if(!$pending): ?><div class="muted">Keine offenen Anfragen.</div><?php else: ?><div class="list">
          <?php foreach($pending as $b): ?><div class="row"><div><strong><?= e($b['customer_name']) ?></strong>
            <div class="meta"><?= e(date('D, d.m.Y', strtotime($b['slot_date'])) .' · '. substr($b['start_time'],0,5).'–'.substr($b['end_time'],0,5)) ?><?php if(!empty($b['note'])): ?> · „<?= e($b['note']) ?>“<?php endif; ?></div></div>
            <form method="post" action="/friseur/public/approvals_action.php" style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
              <input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
              <button class="btn primary" name="action" value="accept">Akzeptieren</button>
              <input name="reason" placeholder="Grund" list="reasons" style="max-width:180px">
              <datalist id="reasons"><option>Geschlossen</option><option>Urlaub</option><option>Schon vergeben</option><option>Bitte später</option></datalist>
              <button class="btn ghost" name="action" value="decline">Ablehnen</button></form></div><?php endforeach; ?></div><?php endif; ?>
        </div>
        <div class="card"><div class="top"><h3>👤 Kunden-Freigaben</h3><a class="btn ghost" href="/friseur/public/admin.php#kunden">Alle ansehen</a></div>
          <?php if(!$wait_customers): ?><div class="muted">Keine wartenden Kunden.</div><?php else: ?><div class="list">
            <?php foreach($wait_customers as $c): ?><div class="row"><div><strong><?= e($c['fullname']) ?></strong>
              <div class="meta"><?= e(($c['email']??'').' · '.($c['phone']??'')) ?> · registriert am <?= e(date('d.m.Y', strtotime($c['created_at']))) ?></div></div>
              <form method="post" action="/friseur/public/admin.php" style="display:flex;gap:6px;align-items:center">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="approve_customer" value="1">
                <input type="hidden" name="customer_id" value="<?= (int)$c['id'] ?>"><input type="hidden" name="val" value="1">
                <button class="btn primary">Freischalten</button></form></div><?php endforeach; ?></div><?php endif; ?>
        </div>
      </div>
      <div class="card" id="kunden"><h3>Alle Kunden</h3>
        <?php $all = $d->query("SELECT id, fullname, email, phone, approved, created_at FROM customers ORDER BY created_at DESC LIMIT 50")->fetch_all(MYSQLI_ASSOC); ?>
        <?php if(!$all): ?><div class="muted">Noch keine Kunden.</div>
        <?php else: ?><table><tbody>
          <?php foreach($all as $c): ?><tr><td data-label="Name"><?= e($c['fullname']) ?></td>
            <td data-label="Kontakt"><?= e(($c['email']??'').' · '.($c['phone']??'')) ?></td>
            <td data-label="Status"><?= $c['approved']?'Freigeschaltet':'Wartet' ?></td>
            <td data-label="Aktion"><form method="post" action="/friseur/public/admin.php" style="display:inline-flex; gap:6px; align-items:center">
              <input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="approve_customer" value="1">
              <input type="hidden" name="customer_id" value="<?= (int)$c['id'] ?>">
              <?php if(!$c['approved']): ?><input type="hidden" name="val" value="1"><button class="btn primary">Freischalten</button>
              <?php else: ?><input type="hidden" name="val" value="0"><button class="btn ghost">Sperren</button><?php endif; ?></form></td></tr><?php endforeach; ?>
        </tbody></table><?php endif; ?>
      </div>
    </div></body></html>
