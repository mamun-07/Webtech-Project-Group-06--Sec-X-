<?php
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>(!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off'),'httponly'=>true,'samesite'=>'Lax']);
session_start();
require_once __DIR__.'/Model/DBConn.php';
require_once __DIR__.'/Model/Model.php';
require_once __DIR__.'/Model/UserModel.php';
function setup_length(string $value): int { return function_exists('mb_strlen') ? mb_strlen($value,'UTF-8') : strlen($value); }
function h_setup($value): string { return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function setup_text(string $key): string { $value=$_POST[$key]??'';return is_string($value)?$value:''; }
try { $db=(new DBConn())->connect(); $userModel=new UserModel($db); $adminExists=$userModel->adminExists(); }
catch(Throwable $error) { $db=null;$adminExists=false;$setupError='Database unavailable. Import database/recipe_book.sql and check database/local-config.php.'; }
if(empty($_SESSION['setup_token'])) $_SESSION['setup_token']=bin2hex(random_bytes(32));
$message='';
if($_SERVER['REQUEST_METHOD']==='POST' && $db && !$adminExists) {
    $sent=$_POST['setup_token']??'';
    if(!is_string($sent)||!hash_equals($_SESSION['setup_token'],$sent)) $message='Setup form expired. Reload and try again.';
    else {
        $name=trim(setup_text('name'));$username=trim(setup_text('username'));$email=strtolower(trim(setup_text('email')));$password=setup_text('password');$confirm=setup_text('confirm_password');
        if($name===''||setup_length($name)>100||!preg_match('/^[A-Za-z0-9_-]{3,30}$/',$username)||!filter_var($email,FILTER_VALIDATE_EMAIL)) $message='Enter a name, valid email, and valid username.';
        elseif(strlen($password)<8||$password!==$confirm) $message='Use a password of at least 8 characters and make both fields match.';
        else {
            try {
                if(!$userModel->register($name,$username,$email,'admin',$password)) $message='That username or email is already in use.';
                else { header('Location: index.php?page=login');exit; }
            } catch(Throwable $error) { $message='That username or email is already in use.'; }
        }
    }
}
include __DIR__.'/View/setup.php';
