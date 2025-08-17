<?php
    require __DIR__.'/../app/config.php'; require_admin(); $d=db();
    if($_SERVER['REQUEST_METHOD']!=='POST'){ $_SESSION['flash_error']='Nur POST erlaubt.'; header('Location:/friseur/public/admin_approvals.php'); exit; }
    if(empty($_POST['csrf'])||!hash_equals($_SESSION['csrf']??'', $_POST['csrf'])){ $_SESSION['flash_error']='Sicherheitsfehler (CSRF). Bitte neu laden.'; header('Location:/friseur/public/admin_approvals.php'); exit; }
    $id=(int)($_POST['booking_id']??0); $action=$_POST['action']??''; $reason=trim($_POST['reason']??'');
    if(!$id){ $_SESSION['flash_error']='Fehlende Buchungs-ID.'; header('Location:/friseur/public/admin_approvals.php'); exit; }
    if(!in_array($action,['accept','decline'],true)){ $_SESSION['flash_error']='Ungültige Aktion.'; header('Location:/friseur/public/admin_approvals.php'); exit; }
    try{
      if($action==='accept'){
        $stmt=$d->prepare("UPDATE bookings SET status='accepted', decided_at=NOW(), decline_reason=NULL WHERE id=?");
        $stmt->bind_param('i',$id); $stmt->execute(); $_SESSION['flash_ok']='Termin #'.$id.' bestätigt.';
      } else {
        $stmt=$d->prepare("UPDATE bookings SET status='declined', decided_at=NOW(), decline_reason=? WHERE id=?");
        $stmt->bind_param('si',$reason,$id); $stmt->execute(); $_SESSION['flash_ok']='Termin #'.$id.' abgelehnt.';
      }
    } catch(Throwable $e){ $_SESSION['flash_error']='Fehler: '.$e->getMessage(); }
    header('Location:/friseur/public/admin_approvals.php'); exit;
