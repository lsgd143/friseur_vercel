<?php
    require __DIR__.'/../app/config.php'; require_admin(); header('Content-Type:text/plain; charset=utf-8');
    $d=db();
    echo "Pending-Fix (".date('Y-m-d H:i:s').")\n";
    try{
      $counts = $d->query("SELECT status, COUNT(*) c FROM bookings GROUP BY status")->fetch_all(MYSQLI_ASSOC);
      echo "Vorher:\n"; foreach($counts as $r){ echo "  ".($r['status']??'NULL').": ".$r['c']."\n"; }
      $d->query("UPDATE bookings SET status='pending' WHERE status IS NULL OR TRIM(status)='' OR UPPER(status)='PENDING' OR status NOT IN ('pending','accepted','declined')");
      $d->query("ALTER TABLE bookings MODIFY status ENUM('pending','accepted','declined') NOT NULL DEFAULT 'pending'");
      $counts2 = $d->query("SELECT status, COUNT(*) c FROM bookings GROUP BY status")->fetch_all(MYSQLI_ASSOC);
      echo "Nachher:\n"; foreach($counts2 as $r){ echo "  ".($r['status']??'NULL').": ".$r['c']."\n"; }
      echo "OK\n";
    } catch(Throwable $e){ echo "ERROR: ".$e->getMessage()."\n"; }
