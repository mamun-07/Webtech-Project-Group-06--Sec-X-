<?php
class CookController
{
    private PDO $db;
    public function __construct(PDO $db){$this->db=$db;}
    public function handle(string $action): void
    {
        require_role('cook'); check_csrf(); $model=new CookModel($this->db); $userId=(int)$_SESSION['user_id']; $id=(int)filter_var(post_string('id'),FILTER_VALIDATE_INT);
        if($action==='recipe-favorite') { if(!$id||!$model->getRecipe($id,$userId)){set_flash('Recipe not found.','error');redirect('index.php?page=recipes');} $model->toggleFavorite($id,$userId); redirect('index.php?page=recipes&show=favorites'); }
        if($action==='recipe-delete') { $ok=$id>0&&$model->deleteOwnRecipe($id,$userId); set_flash($ok?'Your recipe was deleted.':'You can delete only your own recipes.',$ok?'success':'error'); redirect('index.php?page=recipes'); }
        if($action!=='recipe-save')return;
        $rid=(int)filter_var(post_string('recipe_id'),FILTER_VALIDATE_INT); $rid=max(0,$rid);
        if($rid&& !$model->ownsRecipe($rid,$userId)){set_flash('You can edit only recipes you created.','error');redirect('index.php?page=recipes');}
        $title=trim(post_string('title'));$time=filter_var(post_string('time'),FILTER_VALIDATE_INT);$category=post_string('category');$cuisine=trim(post_string('cuisine'));$description=trim(post_string('description'));$servings=filter_var(post_string('servings'),FILTER_VALIDATE_INT);
        $ingredients=[]; foreach(preg_split('/\r?\n/',trim(post_string('ingredients'))) as $line){$line=trim($line);if($line==='')continue;$p=array_map('trim',explode('|',$line));$name=$p[0]??'';$amount=$p[1]??'';$unit=$p[2]??'';if($name==='')continue;if($amount!==''&&(!is_numeric($amount)||(float)$amount<0||(float)$amount>100000)){set_flash('Ingredient amounts must be non-negative numbers.','error');redirect('index.php?page=recipe-detail&id='.($rid?:'new'));}$ingredients[]=['name'=>$name,'amount'=>$amount,'unit'=>$unit];}
        $steps=array_values(array_filter(array_map('trim',preg_split('/\r?\n/',trim(post_string('steps'))))));
        $dietAllowed=['Vegetarian','Vegan','Low-Carb','Gluten-Free','Dairy-Free']; $dietInput=$_POST['diet_tags']??[]; if(!is_array($dietInput))$dietInput=[]; $dietTags=array_values(array_intersect($dietAllowed,array_filter($dietInput,'is_string')));
        if($title===''||text_length($title)>150||!$time||$time>720||!$servings||$servings>50||!in_array($category,['Breakfast','Lunch','Dinner','Snacks'],true)||$description===''||!$ingredients||!$steps){set_flash('Complete all required recipe fields with valid time, servings, ingredients, and steps.','error');redirect('index.php?page=recipe-detail&id='.($rid?:'new'));}
        $ok=$model->saveRecipe(['title'=>$title,'time'=>$time,'category'=>$category,'cuisine'=>$cuisine,'description'=>$description,'servings'=>$servings,'ingredients'=>$ingredients,'steps'=>$steps,'diet_tags'=>$dietTags],$userId,$rid);
        if(!$ok){set_flash('Recipe could not be saved.','error');redirect('index.php?page=recipe-detail&id='.($rid?:'new'));}
        $newId=$rid?: (int)$this->db->lastInsertId();set_flash($rid?'Recipe updated.':'Recipe created.');redirect('index.php?page=recipe-detail&id='.$newId);
    }
}
