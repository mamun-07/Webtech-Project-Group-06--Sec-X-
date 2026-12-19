<?php
// Main entry point and simple action router (course MVC style).
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>(!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off'),'httponly'=>true,'samesite'=>'Lax']);
session_start();
define('APP_ENTRY', true);
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

require_once __DIR__.'/Model/DBConn.php';
foreach (['Model','UserModel','AdminModel','CookModel','StudentModel','HealthModel'] as $file) require_once __DIR__.'/Model/'.$file.'.php';
foreach (['AuthController','AdminController','CookController','StudentController','HealthController'] as $file) require_once __DIR__.'/Controller/'.$file.'.php';
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function text_length(string $value): int { return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value); }
function text_prefix(string $value, int $length): string { return function_exists('mb_substr') ? mb_substr($value, 0, $length, 'UTF-8') : substr($value, 0, $length); }
function post_string(string $key): string { $value=$_POST[$key]??''; return is_string($value)?$value:''; }
function redirect(string $url) { header('Location: '.$url); exit; }
function role_home(string $role): string { return ['admin'=>'admin','cook'=>'recipes','student'=>'student','health'=>'health'][$role]??'login'; }
function set_flash(string $message,string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function get_flash(): ?array { $v=$_SESSION['flash']??null; unset($_SESSION['flash']); return $v; }
function csrf_token(): string { if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));return $_SESSION['csrf_token']; }
function csrf_field(): void { echo '<input type="hidden" name="csrf_token" value="'.h(csrf_token()).'">'; }
function check_csrf(): void { $sent=$_POST['csrf_token']??''; if(!is_string($sent)||empty($_SESSION['csrf_token'])||!hash_equals($_SESSION['csrf_token'],$sent)){set_flash('The form expired. Please try again.','error');redirect('index.php');} }
function require_role(string $role): void { if(empty($_SESSION['user_id'])||($_SESSION['role']??'')!==$role){set_flash('You do not have access to that page.','error');redirect('index.php?page='.(empty($_SESSION['user_id'])?'login':role_home((string)($_SESSION['role']??''))));} }
try { $db=(new DBConn())->connect(); }
catch(Throwable $error) { http_response_code(503); $dbErrorMessage='Could not connect to MySQL. Import database/recipe_book.sql and check database/local-config.php.'; include __DIR__.'/View/db-error.php'; exit; }

// Keep sessions aligned with the current database role and account status.
if(!empty($_SESSION['user_id'])) { $fresh=(new UserModel($db))->findById((int)$_SESSION['user_id']); if(!$fresh||!(int)$fresh['is_active']){$_SESSION=[];session_destroy();session_start();set_flash('Account is inactive or no longer exists.','error');redirect('index.php?page=login');} $_SESSION['name']=$fresh['name'];$_SESSION['role']=$fresh['role']; }

// Database-backed JSON endpoint used by the Cook recipe search (XMLHttpRequest).
if(($_GET['action']??'')==='recipe-search') {
    header('Content-Type: application/json; charset=utf-8');
    if(empty($_SESSION['user_id'])||($_SESSION['role']??'')!=='cook'){http_response_code(403);echo json_encode(['error'=>'Forbidden']);exit;}
    $query=isset($_GET['q'])&&is_string($_GET['q'])?text_prefix(trim($_GET['q']),100):'';
    $category=isset($_GET['category'])&&is_string($_GET['category'])?$_GET['category']:'All';
    if(!in_array($category,['All','Breakfast','Lunch','Dinner','Snacks'],true))$category='All';
    try {$rows=(new CookModel($db))->searchForAjax((int)$_SESSION['user_id'],$query,$category,($_GET['show']??'')==='favorites');echo json_encode(['recipes'=>$rows],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);}
    catch(Throwable $e){http_response_code(500);echo json_encode(['error'=>'Search is temporarily unavailable.']);} exit;
}

$action=isset($_POST['action'])&&is_string($_POST['action'])?$_POST['action']:'';
if($_SERVER['REQUEST_METHOD']==='POST'&&$action!==''){
    if(in_array($action,['login','register','logout'],true))(new AuthController($db))->handle($action);
    elseif(in_array($action,['admin-user-toggle','admin-user-delete','admin-recipe-delete'],true))(new AdminController($db))->handle($action);
    elseif(in_array($action,['recipe-save','recipe-delete','recipe-favorite'],true))(new CookController($db))->handle($action);
    elseif(in_array($action,['meal-add','meal-update','meal-delete','meal-template-save','meal-template-load','meal-clear-week','shopping-add','shopping-toggle','shopping-delete','shopping-clear-completed','shopping-clear-all'],true))(new StudentController($db))->handle($action);
    elseif(in_array($action,['health-save-goals','health-add-log','health-delete-log'],true))(new HealthController($db))->handle($action);
    set_flash('Unknown form action.','error');redirect('index.php');
}
$allowed=['login','register','admin','management','admin-recipe-detail','recipes','recipe-detail','student','shopping-list','health','health-goals'];
$getAction=isset($_GET['action'])&&is_string($_GET['action'])?$_GET['action']:'';
$page=isset($_GET['page'])&&is_string($_GET['page'])?$_GET['page']:(in_array($getAction,$allowed,true)?$getAction:(!empty($_SESSION['user_id'])?role_home((string)$_SESSION['role']):'login'));
$rolePages=['admin'=>['admin','management','admin-recipe-detail'],'cook'=>['recipes','recipe-detail'],'student'=>['student','shopping-list'],'health'=>['health','health-goals']];
if(in_array($page,['login','register'],true)&&!empty($_SESSION['user_id']))redirect('index.php?page='.role_home((string)$_SESSION['role']));
foreach($rolePages as $role=>$pages)if(in_array($page,$pages,true)){require_role($role);break;}
if(!in_array($page,$allowed,true)){http_response_code(404);$page='login';}
$flash=get_flash(); include __DIR__.'/View/'.$page.'.php';
