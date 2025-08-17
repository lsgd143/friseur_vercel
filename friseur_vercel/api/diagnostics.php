<?php
    require __DIR__.'/../app/config.php'; require_admin(); header('Content-Type:text/plain; charset=utf-8');
    echo "Diagnostics (".date('Y-m-d H:i:s').")\n";
    try{
      $d=db();
      $tables=$d->query("SHOW TABLES")->fetch_all(); echo "Tables: "; foreach($tables as $t){ echo $t[0]." "; } echo "\n";
      foreach(['customers','slots','bookings'] as $t){
        $cnt=(int)$d->query("SELECT COUNT(*) FROM `$t`")->fetch_row()[0];
        echo "$t: $cnt rows\n";
      }
      $pending=(int)$d->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetch_row()[0];
      echo "pending bookings: $pending\n";
      if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
      echo "csrf: ".substr($_SESSION['csrf'],0,8)."... OK\n";
      echo "OK\n";
    }catch(Throwable $e){ echo "ERROR: ".$e->getMessage()."\n"; }
