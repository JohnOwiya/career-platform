<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function require_login(){
  if (empty($_SESSION['user_id'])) { header("Location:/career_platform/login.php"); exit(); }
}
function is_role($r){ return (!empty($_SESSION['role']) && $_SESSION['role']===$r); }
