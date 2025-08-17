<?php
    require __DIR__.'/../app/config.php'; require_admin(); $d=db();
    $csrf = $_SESSION['csrf'] ?? ($_SESSION['csrf']=bin2hex(random_bytes(32)));
    $msg=''; $detail=[];
    if($_SERVER['REQUEST_METHOD']==='POST'){
      if(empty($_POST['csrf'])||!hash_equals($_SESSION['csrf']??'', $_POST['csrf'])){ http_response_code(403); die('CSRF'); }
      $date = $_POST['date'] ?? ''; $start = $_POST['start'] ?? '09:00'; $end = $_POST['end'] ?? '17:00';
      $dur = max(5, (int)($_POST['duration'] ?? 30)); $gap = max(0, (int)($_POST['gap'] ?? 0));
      if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date) || !preg_match('/^\d{2}:\d{2}$/',$start) || !preg_match('/^\d{2}:\d{2}$/',$end)){
        $msg='Bitte Datum/Zeit korrekt ausfüllen.';
      } else {
        $added=0; $skipped=0;
        $curMin = (int)substr($start,0,2)*60 + (int)substr($start,3,2);
        $endMin = (int)substr($end,0,2)*60 + (int)substr($end,3,2);
        $stmt=$d->prepare("INSERT IGNORE INTO slots (slot_date,start_time,end_time) VALUES (?,?,?)");
        while($curMin + $dur <= $endMin){
          $s = sprintf('%02d:%02d:00', intdiv($curMin,60), $curMin%60);
          $eMin = $curMin + $dur; $e = sprintf('%02d:%02d:00', intdiv($eMin,60), $eMin%60);
          $stmt->bind_param('sss',$date,$s,$e);
          $stmt->execute();
          if($stmt->affected_rows>0){ $added++; $detail[]="✓ $s–$e"; } else { $skipped++; $detail[]="• $s–$e (bereits vorhanden)"; }
          $curMin = $eMin + $gap;
        }
        $msg = "Fertig: $added neu, $skipped übersprungen.";
      }
    }
    ?><!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Slots schnell anlegen (ohne JS)</title><link rel="stylesheet" href="/friseur/public/assets/css/index.css"></head>
    <body class="calendar-body"><div class="page">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap">
        <h2>Slots schnell anlegen</h2>
        <div class="btns"><a class="btn ghost" href="/friseur/public/admin.php">↩︎ Admin</a></div>
      </div>
      <?php if($msg): ?><div class="card" style="border-color:#10b981"><?= e($msg) ?></div><?php endif; ?>
      <form method="post" class="card">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <div class="grid">
          <div><label>Datum</label><input type="date" name="date" required value="<?= e($_POST['date'] ?? '') ?>"></div>
          <div><label>Start</label><input type="time" name="start" required value="<?= e($_POST['start'] ?? '09:00') ?>"></div>
          <div><label>Ende</label><input type="time" name="end" required value="<?= e($_POST['end'] ?? '17:00') ?>"></div>
          <div><label>Dauer (Minuten)</label><input type="number" name="duration" min="5" step="5" value="<?= e($_POST['duration'] ?? 30) ?>"></div>
          <div><label>Pause/GAP (Min)</label><input type="number" name="gap" min="0" step="5" value="<?= e($_POST['gap'] ?? 0) ?>"></div>
        </div>
        <button class="btn primary" style="margin-top:10px">Slots erstellen</button>
      </form>
      <?php if($detail): ?><div class="card"><strong>Ergebnis</strong><br><div class="muted" style="display:grid;gap:4px;margin-top:6px"><?php foreach($detail as $d){ echo e($d)."<br>"; } ?></div></div><?php endif; ?>
      <p class="muted">Hinweis: Es wird <code>INSERT IGNORE</code> benutzt. Doppelte Slots werden übersprungen.</p>
    </div></body></html>
