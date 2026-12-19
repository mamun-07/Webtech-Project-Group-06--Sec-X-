<?php
class HealthController
{
    private PDO $db;
    public function __construct(PDO $db){$this->db=$db;}
    public function handle(string $action): void
    {
        require_role('health');check_csrf();$m=new HealthModel($this->db);$uid=(int)$_SESSION['user_id'];
        if($action==='health-save-goals'){
            if(isset($_POST['reset'])){$m->saveGoals($uid,['calories'=>2000,'protein'=>100,'carbs'=>250,'fat'=>70],['Vegetarian']);set_flash('Starter values restored.');redirect('index.php?page=health-goals');}
            $g=[];foreach(['calories','protein','carbs','fat'] as $k){$v=$_POST[$k]??'';if(!is_numeric($v)||(float)$v<=0||(float)$v>100000){set_flash('Enter a positive value for each goal.','error');redirect('index.php?page=health-goals');}$g[$k]=(float)$v;}
            $allowed=['Vegetarian','Vegan','Low-Carb','Gluten-Free','Dairy-Free'];$submitted=$_POST['preferences']??[];if(!is_array($submitted))$submitted=[];$prefs=array_values(array_intersect($allowed,array_filter($submitted,'is_string')));$m->saveGoals($uid,$g,$prefs);set_flash('Health goals and preferences saved.');redirect('index.php?page=health-goals');
        }
        if($action==='health-add-log'){$date=post_string('entry_date');$meal=post_string('meal');$food=trim(post_string('food'));$check=DateTime::createFromFormat('Y-m-d',$date);$entry=['date'=>$date,'meal'=>$meal,'food'=>$food];foreach(['calories','protein','carbs','fat'] as $k){$v=$_POST[$k]??'';if(!is_numeric($v)||(float)$v<0||(float)$v>100000){set_flash('Nutrition values must be non-negative numbers.','error');redirect('index.php?page=health');}$entry[$k]=(float)$v;}if(!$check||$check->format('Y-m-d')!==$date||!in_array($meal,['Breakfast','Lunch','Dinner','Snack'],true)||$food===''||text_length($food)>150){set_flash('Enter a valid date, meal, and food name.','error');redirect('index.php?page=health');}$m->addLog($uid,$entry);set_flash('Nutrition entry saved.');redirect('index.php?page=health');}
        if($action==='health-delete-log'){$id=(int)filter_var(post_string('id'),FILTER_VALIDATE_INT);$ok=$id>0&&$m->deleteLog($id,$uid);set_flash($ok?'Entry deleted.':'Entry not found.',$ok?'success':'error');redirect('index.php?page=health');}
    }
}
