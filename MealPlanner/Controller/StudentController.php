<?php
class StudentController
{
    private PDO $db;
    public function __construct(PDO $db){$this->db=$db;}
    public function handle(string $action): void
    {
        require_role('student');check_csrf();$m=new StudentModel($this->db);$uid=(int)$_SESSION['user_id'];$days=['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];$meals=['Breakfast','Lunch','Dinner','Snack'];
        if(in_array($action,['meal-add','meal-update'],true)){$recipe=(int)filter_var(post_string('recipe_id'),FILTER_VALIDATE_INT);$day=post_string('day');$meal=post_string('meal');if(!$recipe||!(new CookModel($this->db))->getRecipe($recipe,$uid)||!in_array($day,$days,true)||!in_array($meal,$meals,true)){set_flash('Choose a recipe, day, and meal.','error');redirect('index.php?page=student');}
            if($action==='meal-update'){$id=(int)filter_var(post_string('id'),FILTER_VALIDATE_INT);if(!$m->getPlanItem($id,$uid)){set_flash('Meal not found.','error');redirect('index.php?page=student');}$ok=$m->updatePlan($id,$uid,$recipe,$day,$meal);}else $ok=$m->addPlan($uid,$recipe,$day,$meal);
            set_flash($ok?'Meal plan saved.':'Could not save the meal.',$ok?'success':'error');redirect('index.php?page=student');}
        if($action==='meal-delete'){$id=(int)filter_var(post_string('id'),FILTER_VALIDATE_INT);$ok=$id>0&&$m->deletePlan($id,$uid);set_flash($ok?'Meal removed.':'Meal not found.',$ok?'success':'error');redirect('index.php?page=student');}
        if($action==='meal-template-save'){$name=trim(post_string('template_name'));if($name===''||text_length($name)>80){set_flash('Enter a template name (up to 80 characters).','error');redirect('index.php?page=student');}$ok=$m->saveTemplate($uid,$name);set_flash($ok?'Meal plan template saved.':'Add meals to the week before saving a template.',$ok?'success':'error');redirect('index.php?page=student');}
        if($action==='meal-template-load'){$name=trim(post_string('template_name'));$ok=$name!==''&&$m->loadTemplate($uid,$name);set_flash($ok?'Template loaded into this week.':'Choose a saved template.',$ok?'success':'error');redirect('index.php?page=student');}
        if($action==='meal-clear-week'){$m->clearWeek($uid);set_flash('This week was cleared. Saved templates were kept.');redirect('index.php?page=student');}
        if($action==='shopping-add'){$name=trim(post_string('name'));$quantity=$_POST['quantity']??'';$unit=post_string('unit');if(text_length($name)<2||text_length($name)>120||!is_numeric($quantity)||(float)$quantity<=0||(float)$quantity>100000||!in_array($unit,['g','kg','ml','L','pieces','pack'],true)){set_flash('Enter an item, positive quantity, and valid unit.','error');redirect('index.php?page=shopping-list');}$m->addShoppingItem($uid,$name,(float)$quantity,$unit);set_flash('Shopping item added.');redirect('index.php?page=shopping-list');}
        if($action==='shopping-clear-completed'){$m->clearCompletedShopping($uid);set_flash('Completed items removed.');redirect('index.php?page=shopping-list');}
        if($action==='shopping-clear-all'){$m->clearShopping($uid);set_flash('Shopping list cleared.');redirect('index.php?page=shopping-list');}
        if(in_array($action,['shopping-toggle','shopping-delete'],true)){$id=(int)filter_var(post_string('id'),FILTER_VALIDATE_INT);$ok=$id>0&&($action==='shopping-toggle'?$m->toggleShoppingItem($id,$uid):$m->deleteShoppingItem($id,$uid));set_flash($ok?'Shopping list updated.':'Item not found.',$ok?'success':'error');redirect('index.php?page=shopping-list');}
    }
}
