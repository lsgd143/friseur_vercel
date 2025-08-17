<?php
    require __DIR__.'/../app/config.php'; $error='';
    if(isset($_GET['logout'])){ session_unset(); session_destroy(); header('Location:/friseur/public/login.php'); exit; }
    if($_SERVER['REQUEST_METHOD']==='POST'){
      if(empty($_POST['csrf'])||!hash_equals($_SESSION['csrf']??'', $_POST['csrf'])){ http_response_code(403); die('CSRF'); }
      $pw=$_POST['password']??''; if($pw===ADMIN_PASSWORD){ session_regenerate_id(true); $_SESSION['admin']=true; header('Location:/friseur/public/admin.php'); exit; } else $error='Falsches Passwort';
    } ?>
    <!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login – Almaz 63</title><link rel="stylesheet" href="/friseur/public/assets/css/index.css"></head><body class="calendar-body"><div class="page">
    <h2>Admin Login</h2><?php if($error) echo '<div class="card" style="border-color:#ef4444">'.e($error).'</div>'; ?>
    <form method="post" class="card"><input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']= $_SESSION['csrf'] ?? bin2hex(random_bytes(32)), ENT_QUOTES, 'UTF-8') ?>">
      <div class="grid"><div><label>Passwort</label><input type="password" name="password" required></div></div>
      <button class="btn primary" style="margin-top:8px">Einloggen</button></form>
    <p><a href="/friseur/public/index.php">← Zur Startseite</a></p></div></body></html>
