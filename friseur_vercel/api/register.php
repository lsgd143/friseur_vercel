<?php
    require __DIR__.'/../app/config.php'; if($_SERVER['REQUEST_METHOD']==='POST'){
      if(empty($_POST['csrf'])||!hash_equals($_SESSION['csrf']??'', $_POST['csrf'])){ http_response_code(403); die('CSRF'); }
    }
    $d=db(); $err=''; $ok=''; if($_SERVER['REQUEST_METHOD']==='POST'){
      $name=trim($_POST['fullname']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??''); $pw=$_POST['password']??'';
      if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pw)<6){ $err='Bitte korrekt ausfüllen (Passwort min. 6 Zeichen).'; }
      else { $hash=password_hash($pw,PASSWORD_DEFAULT); try{ $stmt=$d->prepare("INSERT INTO customers(fullname,email,phone,pass_hash) VALUES (?,?,?,?)"); $stmt->bind_param('ssss',$name,$email,$phone,$hash); $stmt->execute(); $ok='Registrierung erfolgreich! Warte auf Freigabe.'; } catch(mysqli_sql_exception $e){ $err='E-Mail bereits vergeben?'; } }
    } ?>
    <!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrieren – Almaz 63</title><link rel="stylesheet" href="/friseur/public/assets/css/index.css"></head><body class="calendar-body"><div class="page">
    <h2>Registrieren</h2><?php if($err) echo '<div class="card" style="border-color:#ef4444">'.e($err).'</div>'; ?><?php if($ok) echo '<div class="card" style="border-color:#10b981">'.e($ok).'</div>'; ?>
    <form method="post" class="card"><input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']= $_SESSION['csrf'] ?? bin2hex(random_bytes(32)), ENT_QUOTES, 'UTF-8') ?>">
      <div class="grid"><div><label>Name</label><input name="fullname" required></div><div><label>E-Mail</label><input type="email" name="email" required></div></div>
      <div class="grid"><div><label>Telefon</label><input name="phone"></div><div><label>Passwort (min. 6)</label><input type="password" name="password" required></div></div>
      <button class="btn primary" style="margin-top:8px">Registrieren</button></form>
    <p>Schon ein Konto? <a href="/friseur/public/customer_login.php">Login</a></p></div></body></html>
