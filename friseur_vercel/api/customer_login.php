<?php
    require __DIR__.'/../app/config.php'; $d=db(); $err='';
    if($_SERVER['REQUEST_METHOD']==='POST'){
      if(empty($_POST['csrf'])||!hash_equals($_SESSION['csrf']??'', $_POST['csrf'])){ http_response_code(403); die('CSRF'); }
      $email=trim($_POST['email']??''); $pw=$_POST['password']??''; $stmt=$d->prepare("SELECT id, pass_hash FROM customers WHERE email=?"); $stmt->bind_param('s',$email); $stmt->execute(); $res=$stmt->get_result()->fetch_assoc();
      if($res && password_verify($pw,$res['pass_hash'])){ session_regenerate_id(true); $_SESSION['customer_id']=(int)$res['id']; header('Location:/friseur/public/customer.php'); exit; }
      else { $err='Falsche Daten'; }
    } ?>
    <!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kunden-Login – Almaz 63</title><link rel="stylesheet" href="/friseur/public/assets/css/index.css"></head><body class="calendar-body"><div class="page">
    <h2>Kunden-Login</h2><?php if($err) echo '<div class="card" style="border-color:#ef4444">'.e($err).'</div>'; ?>
    <form method="post" class="card"><input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']= $_SESSION['csrf'] ?? bin2hex(random_bytes(32)), ENT_QUOTES, 'UTF-8') ?>">
      <div class="grid"><div><label>E-Mail</label><input type="email" name="email" required></div><div><label>Passwort</label><input type="password" name="password" required></div></div>
      <button class="btn primary" style="margin-top:8px">Login</button></form>
    <p>Noch kein Konto? <a href="/friseur/public/register.php">Registrieren</a></p></div></body></html>
