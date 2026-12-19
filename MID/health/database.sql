CREATE DATABASE IF NOT EXISTS recipe_book;
USE recipe_book;

CREATE TABLE IF NOT EXISTS health_goals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    calories INT NOT NULL,
    protein INT NOT NULL,
    carbs INT NOT NULL,
    fat INT NOT NULL,
    diets VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS health_meals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    meal VARCHAR(50) NOT NULL,
    recipe VARCHAR(100) NOT NULL,
    calories INT NOT NULL,
    protein INT NOT NULL,
    carbs INT NOT NULL,
    fat INT NOT NULL
);

CREATE TABLE IF NOT EXISTS health_recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    calories INT NOT NULL,
    protein INT NOT NULL,
    minutes INT NOT NULL,
    diet VARCHAR(50) NOT NULL
);

REPLACE INTO health_meals VALUES
    (1, 'Breakfast', 'Oatmeal Breakfast', 380, 12, 60, 10),
    (2, 'Lunch', 'Grilled Chicken Salad', 650, 38, 40, 22),
    (3, 'Dinner', 'Vegetable Soup', 420, 15, 80, 13);

REPLACE INTO health_recipes VALUES
    (1, 'Grilled Chicken Salad', 650, 38, 20, 'Low-Carb'),
    (2, 'Vegetable Soup', 420, 15, 30, 'Vegan'),
    (3, 'Oatmeal Breakfast', 380, 12, 10, 'Vegetarian');
