<?php
require __DIR__.'/../app/config.php'; require_customer(); $d=db(); $cid=(int)$_SESSION['customer_id'];
$me=$d->query("SELECT fullname, email, phone, approved FROM customers WHERE id={$cid}")->fetch_assoc();
$rows=$d->query("SELECT b.*, s.slot_date, s.start_time, s.end_time FROM bookings b JOIN slots s ON s.id=b.slot_id WHERE b.customer_id={$cid} ORDER BY s.slot_date, s.start_time")->fetch_all(MYSQLI_ASSOC);
?><!doctype html><html lang="de"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Meine Seite – Almaz 63</title>
<link rel="stylesheet" href="/friseur/public/assets/css/index.css">
<style>
.top-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap;justify-content:space-between;margin-bottom:8px}
</style>
</head><body class="calendar-body"><div class="page">
  <div class="top-actions">
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <a class="btn ghost" href="/friseur/public/index.php">← Zurück</a>
      <a class="btn ghost" href="/friseur/public/index_calendar.php">🗓️ Kalender</a>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <a class="btn ghost" href="/friseur/public/customer_logout.php">Logout</a>
    </div>
  </div>

  <h2>Mein Profil</h2>
  <div class="card">
    <strong><?= e($me['fullname']) ?></strong><br>
    <small><?= e(($me['email']??'').' · '.($me['phone']??'')) ?></small><br>
    <?php if(!$me['approved']): ?>
      <div style="color:#f59e0b;margin-top:6px">Status: Wartet auf Freigabe.</div>
    <?php else: ?>
      <div style="color:#10b981;margin-top:6px">Status: Freigeschaltet ✅</div>
    <?php endif; ?>
  </div>

  <div class="card">
    <h3>Meine Anfragen / Termine</h3>
    <?php if(!$rows): ?>
      <div class="muted">Noch keine Einträge. Schau im <a href="/friseur/public/index_calendar.php">Kalender</a> nach freien Zeiten.</div>
    <?php else: ?>
      <table><tbody>
        <?php foreach($rows as $b): ?>
          <tr>
            <td data-label="Datum"><?= e(date('d.m.Y', strtotime($b['slot_date']))) ?></td>
            <td data-label="Zeit"><?= e(substr($b['start_time'],0,5).'–'.substr($b['end_time'],0,5)) ?></td>
            <td data-label="Status"><?= e($b['status']) ?></td>
            <td data-label="Grund"><?= e($b['decline_reason'] ?? '') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody></table>
    <?php endif; ?>
  </div>
</div></body></html>
