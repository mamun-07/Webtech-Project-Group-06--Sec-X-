<?php
class AdminController
{
    private PDO $db;
    public function __construct(PDO $db){$this->db=$db;}
    public function handle(string $action): void
    {
        require_role('admin'); check_csrf(); $id=filter_var(post_string('id'),FILTER_VALIDATE_INT);
        if(!$id||$id<1){set_flash('Choose a valid record.','error');redirect('index.php?page=management');}
        $ok=false; $msg='';
        if($action==='admin-user-toggle'){$active=(int)post_string('active');$ok=(new AdminModel($this->db))->changeStatus($id,$active,(int)$_SESSION['user_id']);$msg=$ok?'User status updated.':'Cannot change your own status or disable the last active admin.';}
        elseif($action==='admin-user-delete'){$ok=(new AdminModel($this->db))->deleteUser($id,(int)$_SESSION['user_id']);$msg=$ok?'User deleted.':'Cannot delete your own account or the last active admin.';}
        elseif($action==='admin-recipe-delete'){$ok=(new CookModel($this->db))->deleteAnyRecipe($id);$msg=$ok?'Recipe deleted.':'Recipe was not found.';}
        set_flash($msg,$ok?'success':'error'); redirect('index.php?page=management'.($action==='admin-recipe-delete'?'#recipes':''));
    }
}
