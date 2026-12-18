<?php
// FRONT CONTROLLER: every request comes here first.
session_start();

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/models/Goal.php';
require_once __DIR__ . '/models/Meal.php';
require_once __DIR__ . '/models/Recipe.php';
require_once __DIR__ . '/controllers/HealthController.php';

$controller = new HealthController($conn);
$action = $_GET['action'] ?? 'dashboard';

switch ($action) {
    case 'goals':
        $controller->goals();
        break;
    case 'save':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->save();
        } else {
            $controller->goals();
        }
        break;
    default:
        $controller->dashboard();
}
