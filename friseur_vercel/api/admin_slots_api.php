<?php
    require __DIR__.'/../app/config.php'; require_admin(); header('Content-Type: application/json; charset=utf-8');
    $d=db(); $method=$_SERVER['REQUEST_METHOD']; $act=$_GET['act'] ?? $_POST['act'] ?? '';
    $debug = isset($_GET['DEBUG']) || isset($_POST['DEBUG']);
    try{
      if($method!=='GET'){ $t=$_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''; if(!hash_equals($_SESSION['csrf']??'', $t)){ http_response_code(403); echo json_encode(['ok'=>false,'error'=>'CSRF ungültig']); exit; } }
      if($act==='list'){
        $from=$_GET['from'] ?? date('Y-m-d'); $to=$_GET['to'] ?? date('Y-m-d');
        $stmt=$d->prepare("SELECT s.id, s.slot_date, s.start_time, s.end_time, IF(b.id IS NULL,'free',b.status) AS state, b.customer_name
                           FROM slots s LEFT JOIN bookings b ON b.slot_id=s.id AND b.status IN ('pending','accepted','declined')
                           WHERE s.slot_date BETWEEN ? AND ? ORDER BY s.slot_date, s.start_time");
        $stmt->bind_param('ss',$from,$to); $stmt->execute(); $rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['ok'=>true,'rows'=>$rows]); exit;
      }
      if($act==='create'){
        $date=$_POST['date']??''; $start=$_POST['start']??''; $end=$_POST['end']??'';
        if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date) || !preg_match('/^\d{2}:\d{2}$/',$start) || !preg_match('/^\d{2}:\d{2}$/',$end)){
          http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Bad params']); exit;
        }
        $start.=':00'; $end.=':00';
        $stmt=$d->prepare("INSERT IGNORE INTO slots(slot_date,start_time,end_time) VALUES (?,?,?)");
        $stmt->bind_param('sss',$date,$start,$end); $stmt->execute();
        echo json_encode(['ok'=>true,'added'=>$stmt->affected_rows>0]); exit;
      }
      if($act==='delete'){
        $id=(int)($_POST['id']??0); if(!$id){ http_response_code(400); echo json_encode(['ok'=>false,'error'=>'id fehlt']); exit; }
        $stmt=$d->prepare("SELECT 1 FROM bookings WHERE slot_id=? AND status IN ('pending','accepted') LIMIT 1");
        $stmt->bind_param('i',$id); $stmt->execute(); if($stmt->get_result()->fetch_row()){ http_response_code(409); echo json_encode(['ok'=>false,'error':'Slot hat Buchung']); exit; }
        $stmt=$d->prepare("DELETE FROM slots WHERE id=?"); $stmt->bind_param('i',$id); $stmt->execute(); echo json_encode(['ok'=>true,'deleted'=>$stmt->affected_rows>0]); exit;
      }
      echo json_encode(['ok'=>false,'error'=>'Unknown act']);
    } catch(Throwable $e){
      http_response_code(500);
      echo json_encode(['ok'=>false,'error'=>'Serverfehler: '.$e->getMessage(), 'trace'=>$debug ? $e->getTraceAsString() : null]);
    }
