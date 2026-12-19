<?php
class AuthController
{
    private UserModel $users;
    public function __construct(PDO $db) { $this->users = new UserModel($db); }
    public function handle(string $action): void
    {
        if ($action === 'login') { $this->login(); return; }
        if ($action === 'register') { $this->register(); return; }
        if ($action === 'logout') { $this->logout(); return; }
    }
    private function login(): void
    {
        check_csrf(); $identity=trim(post_string('username')); $password=post_string('password');
        if($identity===''||$password===''){set_flash('Enter your username or email and password.','error');redirect('index.php?page=login');}
        $user=$this->users->login($identity,$password);
        if(!$user){set_flash('Login failed. Check your details or account status.','error');redirect('index.php?page=login');}
        session_regenerate_id(true); $_SESSION['user_id']=(int)$user['id']; $_SESSION['name']=$user['name']; $_SESSION['role']=$user['role'];
        if(isset($_POST['remember'])) setcookie('remember_username',$user['username'],['expires'=>time()+2592000,'path'=>'/','secure'=>(!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off'),'httponly'=>true,'samesite'=>'Lax']);
        else setcookie('remember_username','',['expires'=>time()-3600,'path'=>'/','secure'=>(!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off'),'httponly'=>true,'samesite'=>'Lax']);
        redirect('index.php?page='.role_home($user['role']));
    }
    private function register(): void
    {
        check_csrf(); $name=trim(post_string('name')); $username=trim(post_string('username')); $email=strtolower(trim(post_string('email'))); $role=post_string('role'); $password=post_string('password'); $confirm=post_string('confirm_password');
        $_SESSION['old_input']=['name'=>$name,'username'=>$username,'email'=>$email,'role'=>$role];
        if($name===''||text_length($name)>100||!preg_match('/^[A-Za-z0-9_-]{3,30}$/',$username)||!filter_var($email,FILTER_VALIDATE_EMAIL)) {set_flash('Enter a name, valid email, and a 3–30 character username.','error');redirect('index.php?page=register');}
        if(!in_array($role,['cook','student','health'],true)){set_flash('Choose Cook, Student, or Health. Admin accounts are created from local setup.','error');redirect('index.php?page=register');}
        if(strlen($password)<8||$password!==$confirm){set_flash('Use a password of at least 8 characters and make both fields match.','error');redirect('index.php?page=register');}
        try { if(!$this->users->register($name,$username,$email,$role,$password)){set_flash('That username or email is already in use.','error');redirect('index.php?page=register');} }
        catch(PDOException $e){set_flash('That username or email is already in use.','error');redirect('index.php?page=register');}
        unset($_SESSION['old_input']); set_flash('Registration complete. You can now log in.'); redirect('index.php?page=login');
    }
    private function logout(): void
    {
        check_csrf(); $_SESSION=[];
        if(ini_get('session.use_cookies')) { $p=session_get_cookie_params(); setcookie(session_name(),'',['expires'=>time()-3600,'path'=>$p['path'],'domain'=>$p['domain'],'secure'=>$p['secure'],'httponly'=>$p['httponly'],'samesite'=>'Lax']); }
        session_destroy(); redirect('index.php?page=login');
    }
}
