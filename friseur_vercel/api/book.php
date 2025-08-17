<?php
    require __DIR__.'/../app/config.php';
    if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location:/friseur/public/index_calendar.php'); exit; }
    $d=db();
    if(empty($_POST['csrf'])||!hash_equals($_SESSION['csrf']??'', $_POST['csrf'])){ http_response_code(403); die('CSRF'); }
    if(!is_customer()){ header('Location:/friseur/public/customer_login.php'); exit; }
    $cid=(int)$_SESSION['customer_id'];
    $stmt=$d->prepare("SELECT approved, fullname, email, phone FROM customers WHERE id=?");
    $stmt->bind_param('i',$cid); $stmt->execute();
    $stmt->bind_result($approved,$cname,$cemail,$cphone); $stmt->fetch(); $stmt->close();
    if(!$approved){ die('Nicht freigeschaltet.'); }
    $slot_id=(int)($_POST['slot_id']??0); if(!$slot_id){ die('Ungültig.'); }
    $sql="SELECT s.id FROM slots s LEFT JOIN bookings b ON b.slot_id=s.id AND b.status IN ('pending','accepted')
          WHERE s.id=? AND b.id IS NULL";
    $stmt=$d->prepare($sql); $stmt->bind_param('i',$slot_id); $stmt->execute();
    if($stmt->get_result()->num_rows===0){ die('Slot nicht verfügbar.'); }
    $stmt=$d->prepare("INSERT INTO bookings (slot_id, customer_id, customer_name, phone, email, note, status)
                       VALUES (?,?,?,?,?,?, 'pending')");
    $note=trim($_POST['note'] ?? '');
    $stmt->bind_param('iissss',$slot_id,$cid,$cname,$cphone,$cemail,$note);
    $stmt->execute();
    header('Location:/friseur/public/customer.php'); exit;
