<?php
// CONTROLLER: reads the request, asks the models, loads a view.

class HealthController
{
    private $goal;
    private $meal;
    private $recipe;
    private $username;
    private $dietList = ['Vegetarian', 'Vegan', 'Low-Carb', 'Gluten-Free', 'Dairy-Free'];

    public function __construct($conn)
    {
        $this->goal     = new Goal($conn);
        $this->meal     = new Meal($conn);
        $this->recipe   = new Recipe($conn);
        // The login part should set $_SESSION['username']. Until then we use "health".
        $this->username = $_SESSION['username'] ?? 'health';
    }

    public function dashboard()
    {
        $username = $this->username;
        $goals    = $this->goal->get($username);
        $meals    = $this->meal->all();

        $diet = $_GET['diet'] ?? 'All';
        if (!is_string($diet)) {
            $diet = 'All';
        }
        $recipes = $this->recipe->get($diet);

        // Add up everything eaten today
        $total = ['calories' => 0, 'protein' => 0, 'carbs' => 0, 'fat' => 0];
        foreach ($meals as $m) {
            $total['calories'] = $total['calories'] + $m['calories'];
            $total['protein']  = $total['protein']  + $m['protein'];
            $total['carbs']    = $total['carbs']    + $m['carbs'];
            $total['fat']      = $total['fat']      + $m['fat'];
        }

        require __DIR__ . '/../views/dashboard.php';
    }

    public function goals()
    {
        $username = $this->username;
        $dietList = $this->dietList;

        if (isset($_GET['reset'])) {
            $goals = $this->goal->defaults();
        } else {
            $goals = $this->goal->get($username);
        }
        $checked = explode(',', $goals['diets']);

        // A message is shown only once
        $error   = $_SESSION['error'] ?? null;
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['error'], $_SESSION['success']);

        require __DIR__ . '/../views/goals.php';
    }

    public function save()
    {
        $calories = $_POST['calories'] ?? '';
        $protein  = $_POST['protein'] ?? '';
        $carbs    = $_POST['carbs'] ?? '';
        $fat      = $_POST['fat'] ?? '';

        $error = $this->goal->validate($calories, $protein, $carbs, $fat);

        if ($error === null) {
            // Keep only the checkboxes that are really in our list
            $selected = [];
            $sent = $_POST['diets'] ?? [];
            foreach ($this->dietList as $d) {
                if (is_array($sent) && in_array($d, $sent)) {
                    $selected[] = $d;
                }
            }
            $diets = implode(',', $selected);

            $this->goal->save($this->username, (int)$calories, (int)$protein, (int)$carbs, (int)$fat, $diets);
            $_SESSION['success'] = "Goals saved successfully.";
        } else {
            $_SESSION['error'] = $error;
        }

        header('Location: index.php?action=goals');
        exit;
    }
}
