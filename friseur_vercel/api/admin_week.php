<?php
require __DIR__.'/../app/config.php'; require_admin(); $d=db();

// Week param (ISO week like 2025-W32)
$week = $_GET['week'] ?? (new DateTime())->format('o-\\WW');
$year=(int)substr($week,0,4); $wn=(int)substr($week,6,2);
$start=new DateTime(); $start->setISODate($year,$wn); $days=[]; for($i=0;$i<7;$i++){ $days[]=(clone $start)->modify("+$i day"); }
$from=$days[0]->format('Y-m-d'); $to=end($days)->format('Y-m-d');

// Fetch slots + bookings
$sql="SELECT s.id sid, s.slot_date d, s.start_time st, s.end_time et,
             b.id bid, b.status, b.customer_name, b.note, b.decline_reason
      FROM slots s
      LEFT JOIN bookings b ON b.slot_id=s.id AND b.status IN ('pending','accepted','declined')
      WHERE s.slot_date BETWEEN ? AND ?
      ORDER BY s.slot_date, s.start_time";
$stmt=$d->prepare($sql); $stmt->bind_param('ss',$from,$to); $stmt->execute();
$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Build grid map date->time->row
$grid=[]; $times=[];
foreach($rows as $r){ $t=substr($r['st'],0,5); $grid[$r['d']][$t]=$r; $times[$t]=true; }
if(!$times){ for($h=9;$h<=18;$h++){ foreach([0,30] as $m){ $times[sprintf('%02d:%02d',$h,$m)]=true; } } }
$timeList=array_keys($times); sort($timeList);

// CSRF
$csrf=$_SESSION['csrf'] ?? ($_SESSION['csrf']=bin2hex(random_bytes(32)));

function dlabel(DateTime $d){
  static $m=['Mon'=>'Mo','Tue'=>'Di','Wed'=>'Mi','Thu'=>'Do','Fri'=>'Fr','Sat'=>'Sa','Sun'=>'So'];
  return ($m[$d->format('D')] ?? $d->format('D')).' '.$d->format('d.m');
}
?><!doctype html><html lang="de"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Wochenplan – Almaz 63</title>
<link rel="stylesheet" href="/friseur/public/assets/css/index.css">
<style>
.toolbar{display:flex;align-items:center;gap:8px;justify-content:space-between;flex-wrap:wrap;margin-bottom:8px}
.controls{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.legend{display:flex;gap:8px;flex-wrap:wrap;font-size:12px;color:var(--muted)}
.legend i{display:inline-block;width:14px;height:10px;border-radius:6px}
.grid{display:grid;grid-template-columns:88px repeat(7,1fr);border:1px solid var(--border);border-radius:14px;overflow:auto;background:var(--card);box-shadow:var(--shadow)}
.head{display:contents} .body{display:contents}
.cell,.time{border-bottom:1px solid var(--border);border-right:1px solid var(--border)}
.time{padding:8px;color:var(--muted);font-variant-numeric:tabular-nums}
.slot{display:flex;align-items:center;gap:6px;margin:4px;padding:6px 8px;border-radius:10px;border:1px solid var(--border);font-size:13px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis}
.free{background:rgba(0,208,132,.14);border-color:rgba(0,208,132,.45)} .pending{background:rgba(245,158,11,.18);border-color:rgba(245,158,11,.45)}
.accepted{background:rgba(16,185,129,.18);border-color:rgba(16,185,129,.45)} .declined{background:rgba(148,163,184,.22);border-color:rgba(148,163,184,.45);color:#94a3b8}
.name{font-weight:700;max-width:180px;overflow:hidden;text-overflow:ellipsis}
.actions{margin-left:auto;display:flex;gap:6px}
.actions .btn{padding:6px 10px}
@media (max-width:960px){
  .grid{display:none}
  .mwrap{display:block}
  .day{background:var(--card);border:1px solid var(--border);border-radius:14px;margin:10px 0;padding:10px}
  .row{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 0;border-bottom:1px dashed var(--border)}
  .row:last-child{border-bottom:0}
}
</style>
</head><body class="calendar-body"><div class="page">
  <div class="toolbar">
    <div class="controls">
      <h2>Wochenplan</h2>
      <form method="get"><input type="week" name="week" value="<?= e($week) ?>" onchange="this.form.submit()"></form>
      <a class="btn ghost" href="/friseur/public/admin.php">↩︎ Admin</a>
      <a class="btn ghost" href="/friseur/public/admin_slots_quick.php">⚡ Slots schnell</a>
    </div>
    <div class="legend">
      <span><i style="background:rgba(0,208,132,.30)"></i> frei</span>
      <span><i style="background:rgba(245,158,11,.40)"></i> pending</span>
      <span><i style="background:rgba(16,185,129,.40)"></i> bestätigt</span>
      <span><i style="background:rgba(148,163,184,.40)"></i> abgelehnt</span>
    </div>
  </div>

  <!-- Desktop -->
  <div class="grid">
    <div class="head">
      <div></div>
      <?php foreach($days as $d): ?><div style="padding:8px 10px;font-weight:700"><?= e(dlabel($d)) ?></div><?php endforeach; ?>
    </div>
    <div class="body">
      <?php foreach($timeList as $t): ?>
        <div class="time"><?= e($t) ?></div>
        <?php foreach($days as $d):
          $ds=$d->format('Y-m-d'); $cell=$grid[$ds][$t]??null; ?>
          <div class="cell" style="padding:2px">
            <?php if($cell):
              $st=substr($cell['st'],0,5); $et=substr($cell['et'],0,5);
              $state=$cell['bid'] ? $cell['status'] : 'free'; $name=$cell['bid']?($cell['customer_name']?:'–'):''; ?>
              <div class="slot <?= e($state) ?>">
                <span><?= e($st.'–'.$et) ?></span>
                <?php if($name): ?><span class="name">· <?= e($name) ?></span><?php endif; ?>
                <?php if($cell['bid'] && $state==='pending'): ?>
                  <span class="actions">
                    <form method="post" action="/friseur/public/approvals_action.php">
                      <input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="booking_id" value="<?= (int)$cell['bid'] ?>">
                      <button class="btn primary" name="action" value="accept">✔</button>
                    </form>
                    <form method="post" action="/friseur/public/approvals_action.php">
                      <input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="booking_id" value="<?= (int)$cell['bid'] ?>">
                      <input type="hidden" name="reason" value="Bitte später"><button class="btn ghost" name="action" value="decline">✖</button>
                    </form>
                  </span>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Mobile -->
  <div class="mwrap" style="display:none">
    <?php foreach($days as $d): $ds=$d->format('Y-m-d'); ?>
      <div class="day">
        <strong><?= e(dlabel($d)) ?></strong>
        <?php $any=false; foreach($timeList as $t): $cell=$grid[$ds][$t]??null; if(!$cell) continue; $any=true; $st=substr($cell['st'],0,5); $et=substr($cell['et'],0,5); $state=$cell['bid'] ? $cell['status'] : 'free'; $name=$cell['bid']?($cell['customer_name']?:'–'):''; ?>
          <div class="row">
            <div><?= e($st.'–'.$et) ?><?php if($name): ?> · <b><?= e($name) ?></b><?php endif; ?></div>
            <?php if($cell['bid'] && $state==='pending'): ?>
              <div class="actions">
                <form method="post" action="/friseur/public/approvals_action.php">
                  <input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="booking_id" value="<?= (int)$cell['bid'] ?>">
                  <button class="btn primary" name="action" value="accept">✔</button>
                </form>
                <form method="post" action="/friseur/public/approvals_action.php">
                  <input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="booking_id" value="<?= (int)$cell['bid'] ?>">
                  <input type="hidden" name="reason" value="Bitte später"><button class="btn ghost" name="action" value="decline">✖</button>
                </form>
              </div>
            <?php else: ?><span class="<?= e($state) ?>" style="padding:4px 8px;border-radius:999px;border:1px solid var(--border);font-size:12px"><?= e($state) ?></span><?php endif; ?>
          </div>
        <?php endforeach; if(!$any): ?><div class="muted" style="margin-top:6px">Keine Slots</div><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

</div></body></html>
