<?php
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') == 443);
    if (session_status() !== PHP_SESSION_ACTIVE) {
      session_set_cookie_params(['lifetime'=>0,'path'=>'/','domain'=>'','secure'=>$https,'httponly'=>true,'samesite'=>'Lax']);
      session_start();
    }
    $DB_HOST='localhost'; $DB_USER='root'; $DB_PASS=''; $DB_NAME='friseur';
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    function db(): mysqli { static $m=null; if($m===null){ $m=new mysqli($GLOBALS['DB_HOST'],$GLOBALS['DB_USER'],$GLOBALS['DB_PASS'],$GLOBALS['DB_NAME']); $m->set_charset('utf8mb4'); } return $m; }
    function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
    function is_admin(): bool { return !empty($_SESSION['admin']); }
    function require_admin() { if (!is_admin()) { header('Location: /friseur/public/login.php'); exit; } }
    function is_customer(): bool { return !empty($_SESSION['customer_id']); }
    function require_customer() { if (!is_customer()) { header('Location: /friseur/public/customer_login.php'); exit; } }
    const ADMIN_PASSWORD = '12345'; // Bitte ändern!
